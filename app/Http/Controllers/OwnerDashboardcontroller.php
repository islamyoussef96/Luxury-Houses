<?php

namespace App\Http\Controllers;

use App\Models\HouseData;
use App\Models\Housepremium;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OwnerDashboardcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showhouses()
    {
        $houses = HouseData::where('Owner', Auth::user()->id)->with('housepremium')->get();
        return view('OwnerDashboard.ShowHousesOfOwner', compact('houses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function showReservations($houseId)
    {
        //
        $house = HouseData::with('reservations')->findOrFail($houseId);

         return view('OwnerDashboard.ShowReservationsForOwner', compact('house'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function approveReservation(Request $request)
    {
        $reservationId = $request->route('reservationId');
        $house = HouseData::where('Owner', Auth::user()->id)
            ->whereHas('reservations', function ($query) use ($reservationId) {
                $query->where('id', $reservationId);
            })->first();

        if (!$house) {
            return redirect()->back()->with('error', 'Reservation not found or you do not have permission to approve it.');
        }

        $reservation = $house->reservations()->where('id', $reservationId)->first();
        $reservation->OwnerApproval = 'approved';
        $reservation->save();

        return redirect()->back()->with('success', 'Reservation approved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function postPremiumSettings(HouseData $houseData , $housepremiumId)
    {
        $housepremium = HouseData::findOrFail($housepremiumId);
        Housepremium::where('housedata_id', $housepremiumId)->updateorcreate(
            ['housedata_id' => $housepremiumId],
        [  
            'Top_Position' => request()->has('Top_Position') ? 1 : 0,
            'Last_Minutes' => request()->has('Last_Minutes') ? 1 : 0,
            'Mark_As_Read' => 0,
        ]);
        // Logic to handle premium settings can be added here

        return redirect()->back()->with('success', 'Premium request updated successfully & The admin will review it soon .');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HouseData $houseData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HouseData $houseData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HouseData $houseData)
    {
        //
    }
}
