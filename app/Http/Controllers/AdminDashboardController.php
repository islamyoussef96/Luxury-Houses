<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Housepremium;
use App\Models\HouseData;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = User::all();
        return view('AdminDashboard.Users', compact('users'));
    }

    /**
     * Deactivate a user.
     */
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        $user->active = 0;
        $user->save();

        return redirect()->back()->with('success', 'User deactivated successfully!');
    }

    /**
     * Reactivate a user.
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->active = 1;
        $user->save();

        return redirect()->back()->with('success', 'User activated successfully!');
    }

    /**
     * Delete a user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully!');
    }



    public function ShowAllHouses()
    {
        $houses = \App\Models\HouseData::all();
        return view('AdminDashboard.Houses', compact('houses'));
    }
    public function AdmindestroyHouse($id)
    {
        $house = \App\Models\HouseData::findOrFail($id);
        $house->delete();

        return redirect()->back()->with('success', 'House deleted successfully!');
    }

    public function postAdminPremiumSettings($housepremiumId)
{
    Housepremium::where('housedata_id', $housepremiumId)->updateorcreate(
        ['housedata_id' => $housepremiumId],
    [  
        'Top_Position_Admin_Approval' => request()->has('Top_Position') ? 1 : 0,
        'Last_Minutes_Admin_Approval' => request()->has('Last_Minutes') ? 1 : 0,
    ]
    );

    return redirect()->back()->with('success', 'Premium settings updated successfully!');
}

    public function PremiumRequests()

{
    $premiumRequests = HouseData::with('user')->with('housepremium')
    ->whereHas('housepremium', function($query) {
        $query->where(function($q) {
            $q->where('Top_Position_Admin_Approval', 0)
              ->orWhere('Last_Minutes_Admin_Approval', 0)
               ;
             
        })->where('Mark_As_Read', 0);
    })->get();


    return view('AdminDashboard.PremiumRequests', compact('premiumRequests'));
            
}

    public function markAsReadPremiumRequests($housepremiumId)
{

    $housepremium = Housepremium::findOrFail($housepremiumId);
    $housepremium->Mark_As_Read = 1;
    $housepremium->save();

    return redirect()->back()->with('success', 'Premium request marked as read successfully!');         
}
}