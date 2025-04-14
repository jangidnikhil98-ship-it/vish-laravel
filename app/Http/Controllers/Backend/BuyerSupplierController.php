<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BuyerSupplierController extends Controller
{
    //
    public function buyerSupplierView($id){
        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.user.buyerSupplierList')->with('error', 'Buyer supplier details not found.');
        }
        $countryName = DB::table('countries')->where('id', $user->country)->value('name');

        $cityName = DB::table('cities')->where('id', $user->city)->where('country_id',$user->country)->value('name');
        if(empty($cityName)){
            $cityName=  $countryName;
        }
        return view('backend.buyer-supplier.view',compact('user','countryName','cityName'));

    }

    public function buyerSupplierEdit($id){

        $user = User::find($id);

        if (!$user) {
            return redirect()->route('admin.user.buyerSupplierList')->with('error', 'Buyer supplier details not found.');
        }

        $countryList = DB::table('countries')->pluck('name', 'id')->toArray();
        $cityName = DB::table('cities')->where('id', $user->city)->value('name');

        $countryID=$user->country;
        $cityID =$user->city;

        $cityList = $this->getCitiesByCountry($countryID);

        return view('backend.buyer-supplier.edit',compact('user','countryList','countryID','cityList','cityID'));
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
            return redirect()->route('admin.buyer-supplier-list')->with('error', 'Buyer Supplier details not found.');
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

        $dataUpdate=[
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

        return redirect()->route('admin.buyer-supplier-list')->with('success', 'Buyer supplier updated successfully!');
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

        $users = User::where('role', $role) // Filter by role
        ->where(function ($query) use ($searchQuery) {
            $query->where('first_name', 'like', "%{$searchQuery}%")
                    ->orWhere('last_name', 'like', "%{$searchQuery}%")
                    ->orWhere('email', 'like', "%{$searchQuery}%");
        })
        ->get();


        return response()->json($users);
    }
}
