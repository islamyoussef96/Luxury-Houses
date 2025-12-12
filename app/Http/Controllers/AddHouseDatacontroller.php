<?php

namespace App\Http\Controllers;

use App\Models\HouseData;
use Illuminate\Http\Request;
use App\Models\Housesphoto;
use App\Models\Dateprice;

class AddHouseDatacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $houses = HouseData::with('photos')->get();
        return view('HouseReservation.ViewHouseData', compact('houses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function HomePage()
    {
        //

        $houses = HouseData::with('photos')->get();
        return view('welcome', compact('houses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'Title' => 'required|string|max:255',
            'SubTitle' => 'required|string|max:255',
            'Description' => 'required|string',
            'NoOfGuests' => 'required|integer|min:0',
            'NoOfBedrooms' => 'required|integer|min:0',
            'NoOfBathrooms' => 'required|integer|min:0',
            'BedType' => 'sometimes|string|max:100|default:Standard',
            'WifiAvailable' => 'required',
            'AirConditioning' => 'required',
            'HeatedPrivatePool' => 'required',
            'PrivatePool' => 'required',
            'SoakingTub' => 'required',
            'main_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'photos' => 'sometimes|array',
            'photos.*.Photo' => 'required_with:photos|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);


        $slug = preg_replace('/\s+/', '-', $request->Title);
      $houseDataid  = HouseData::create([
        'Title' => $request->Title,
        'KeyWord' => $slug,
        'SubTitle' => $request->SubTitle,
        'Location' => $request->Location,
        'Description' => $request->Description,
        'NoOfGuests' => $request->NoOfGuests,
        'NoOfBedrooms' => $request->NoOfBedrooms,
        'NoOfBathrooms' => $request->NoOfBathrooms,
        'BedType' => $request->BedType,
        'WifiAvailable' => $request->WifiAvailable,
        'AirConditioning' => $request->AirConditioning,
        'HeatedPrivatePool' => $request->HeatedPrivatePool,
        'PrivatePool' => $request->PrivatePool,
        'SoakingTub' => $request->SoakingTub,
      ])->id;

      if($request->hasFile('main_photo')){
        $mainPhoto = $request->file('main_photo');
        $mainPhotoPath = $mainPhoto->store('public/uploads');
        // Update the HouseData record with the main photo path
        Housesphoto::create([
            'housedata_id' => $houseDataid,
            'Photo' => $mainPhotoPath,
            'PhotoDescription' =>  $request->Title,]);
      }
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $imageFile) {
                $path = $imageFile->store('public/uploads'); // Store in storage/app/public/uploads

                // Save image information to the database
                Housesphoto::create([
                    'housedata_id' => $houseDataid,
                    'Photo' => $path,
                    'PhotoDescription' => $request->Title,
                ]);
            }
        }

        if ($request->has('Date') && $request->has('Price')) {
            $dates = $request->input('Date');
            $prices = $request->input('Price');

            foreach ($dates as $index => $date) {
                $price = $prices[$index];

                \App\Models\Dateprice::create([
                    'housedata_id' => $houseDataid,
                    'start_date' => $date,
                    'price' => $price,
                ]);
            }
        }

        return redirect()->back()->with('success', 'House data added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show($keyword)
    {
        $house = HouseData::with('photos')->where('KeyWord', $keyword)->firstOrFail();
        $datePrices = Dateprice::where('housedata_id', $house->id)->get();
        return view('HouseReservation.ShowHouseDetails', compact('house', 'datePrices'));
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
