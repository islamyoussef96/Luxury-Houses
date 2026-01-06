<?php

namespace App\Http\Controllers;

use App\Models\HouseData;
use Illuminate\Http\Request;

class LastMinuteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showLastMinuteHouses()
    {
              $houses = HouseData::with('photos')->with('Housepremium')
            ->whereHas('Housepremium', function($query) {
                $query->where('Last_Minutes_Admin_Approval', 1);
            })->get();
        return view('LastMinuteHouses', compact('houses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(HouseData $houseData)
    {
        //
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
