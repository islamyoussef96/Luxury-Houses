<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Housereservation;
use App\Models\HouseData;

class HouseReservationController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'housedata_id' => 'required|exists:housedata,id',
            'First_Name' => 'required|string|max:255',
            'Last_Name' => 'required|string|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'number_of_guests' => 'required|integer|min:1',
            'PhoneNumber' => 'required|string|max:20',
            'Email' => 'required|email|max:255',
            'Comments' => 'nullable|string|max:1000',
        ]);

        Housereservation::create($validatedData);

        return redirect()->back()->with('success', 'Reservation submitted successfully! We will contact you soon.');
    }
}
