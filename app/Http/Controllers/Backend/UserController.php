<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Repositories\Backend\UserRepository;

class UserController extends Controller
{
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function setting()
    {
        return view('backend.admin.setting');
    }

    public function updateSetting(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email',
            'first_name' => 'required|string|regex:/^[a-zA-Z]+$/|max:255',
            'last_name' => 'required|string|regex:/^[a-zA-Z]+$/|max:255',
        ]);

        $user = auth()->user();
        $user->update([
            'company_name' => $request->company_name,
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
        ]);

        return redirect()->route('admin.setting')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!\Hash::check($request->old_password, $user->password)) {
            return redirect()->back()->withErrors(['old_password' => 'The old password is incorrect.']);
        }

        $user->update([
            'password' => bcrypt($request->password),
        ]);
        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    public function suppliersList()
    {
        $userType = "supplier";
        return view('backend.user.supplier')
            ->withuserList($this->userRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'desc', request('keyword'), $userType));
    }

    public function buyersList()
    {
        $userType = "buyer";
        return view('backend.user.buyer')
            ->withuserList($this->userRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'desc', request('keyword'), $userType));
    }

    public function buyerSupplierList()
    {
        $userType = "both";
        return view('backend.user.buyer_supplier')
            ->withuserList($this->userRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'desc', request('keyword'), $userType));
    }


    public function userStatusUpdate(Request $request)
    {
        $userID = $request->userID;

        $data = [
            'is_active' => $request->statusValue,
        ];

        $affectedUser = User::where('id', $userID)->update($data);
        if ($affectedUser > 0) {
            return response()->json([
                'status' => true,
                'message' => 'User status updated successfully.',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User status not updated.',
            ]);
        }
    }

    public function userEmailVerificationUpdate(Request $request)
    {
        $userID = $request->userID;

        $data = [
            'is_email_verify' => $request->statusValue,
        ];

        $affectedUser = User::where('id', $userID)->update($data);
        if ($affectedUser > 0) {
            return response()->json([
                'status' => true,
                'message' => 'User verification status updated successfully.',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'User verification status not updated.',
            ]);
        }
    }


    public function suppliersView($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.suppliers-list')->with('error', 'Supplier details not found.');
        }
        $countryName = DB::table('countries')->where('id', $user->country)->value('name');
        $cityName = DB::table('cities')->where('id', $user->city)->where('country_id', $user->country)->value('name');
        if (empty($cityName)) {
            $cityName =  $countryName;
        }

        return view('backend.supplier.view', compact('user', 'countryName', 'cityName'));
    }

    public function suppliersEdit($id)
    {

        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.suppliers-list')->with('error', 'Supplier details not found.');
        }

        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        $cityName = DB::table('cities')->where('id', $user->city)->value('name');

        $countryID = $user->country;
        $cityID = $user->city;

        $cityList = $this->getCitiesByCountry($countryID);

        return view('backend.supplier.edit', compact('user', 'countryList', 'countryID', 'cityList', 'cityID'));
    }


    public function getCitiesByCountry($countryId)
    {
        $mappedCities = DB::table('cities')
            ->where('country_id', $countryId)
            ->select('id', 'name')
            ->get();

        if ($mappedCities->isNotEmpty()) {

            $cities = $mappedCities->pluck('name', 'id')->toArray();

            $uniqueCities = [];
            foreach ($cities as $id => $name) {
                if (!in_array($name, $uniqueCities)) {
                    $uniqueCities[$id] = $name;
                }
            }
            asort($uniqueCities);
        } else {

            $countryName = DB::table('countries')->where('id', $countryId)->value('name');
            if ($countryName) {
                $uniqueCities = [$countryId => $countryName];
            } else {
                $uniqueCities = [];
            }
        }

        return $uniqueCities;
    }


    public function updateDetails(Request $request, $id)
    {

        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.suppliers-list')->with('error', 'Supplier details not found.');
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^\S*$/u',
            'last_name' => 'required|regex:/^\S*$/u',
            'job_title' => 'required|regex:/^[a-zA-Z0-9]+(?: [a-zA-Z0-9]+)*$/u',
            'company_name' => 'required|regex:/^[a-zA-Z0-9]+(?: [a-zA-Z0-9]+)*$/u',
            'phone' => 'required|regex:/^\S*$/u|min:8',
            "countryCode" => 'required',
            'country' => 'required',
            'city' => 'required|string|max:191',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $dataUpdate = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'job_title' => $request->job_title,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            "country_code" => $request->countryCode,
            'country' => $request->country,
            'city' => $request->city,
        ];

        $user->update($dataUpdate);

        return redirect()->route('admin.suppliers-list')->with('success', 'Suppliers updated successfully!');
    }

    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function searchUser(Request $request)
    {
        $searchQuery = $request->input('query');
        $role = $request->input('role');

        $users = User::where('role', $role)
            ->where(function ($query) use ($searchQuery) {
                $query->where('first_name', 'like', "%{$searchQuery}%")
                    ->orWhere('last_name', 'like', "%{$searchQuery}%")
                    ->orWhere('email', 'like', "%{$searchQuery}%");
            })
            ->get();


        return response()->json($users);
    }
}
