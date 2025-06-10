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

    public function index()
    {
        return view('backend.user.index')
            ->withuserList($this->userRepository->getActivePaginated(config('constant.BackendPageLimit.Limit'), 'DESC', request('keyword')));
    }

    public function view($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'user details not found.');
        }
        $countryName = DB::table('countries')->where('id', $user->country)->value('name');

        $cityName = DB::table('cities')->where('id', $user->city)->where('country_id', $user->country)->value('name');
        if (empty($cityName)) {
            $cityName =  $countryName;
        }
        return view('backend.user.view', compact('user', 'countryName', 'cityName'));
    }

    public function edit($id)
    {

        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'user details not found.');
        }

        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        $cityName = DB::table('cities')->where('id', $user->city)->value('name');

        $countryID = $user->country;
        $cityID = $user->city;

        $cityList = $this->getCitiesByCountry($countryID);

        return view('backend.user.edit', compact('user', 'countryList', 'countryID', 'cityList', 'cityID'));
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
            return redirect()->route('admin.buyers-list')->with('error', 'Buyer details not found.');
        }

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^\S*$/u',
            'last_name' => 'required|regex:/^\S*$/u',
            'phone' => 'required|regex:/^\S*$/u|min:8',
            'city' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $dataUpdate = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'city' => $request->city,
        ];

        $user->update($dataUpdate);

        return redirect()->route('admin.user.index')->with('success', 'User updated successfully!');
    }

    public function delete($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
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
}
