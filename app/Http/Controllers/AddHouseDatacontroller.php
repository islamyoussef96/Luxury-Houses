<?php

namespace App\Http\Controllers;

use App\Models\HouseData;
use Illuminate\Http\Request;
use App\Models\Housesphoto;
use App\Models\Dateprice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AddHouseDatacontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Premiumhouses = HouseData::with('photos')->with('Housepremium')
            ->whereHas('Housepremium', function($query) {
                $query->where('Top_Position_Admin_Approval', 1);
            })->get();

        $houses = HouseData::with('photos')->with('Housepremium')->where('Top_Position_Admin_Approval', 0)->get();

        return view('HouseReservation.ViewHouseData', compact('Premiumhouses', 'houses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function HomePage()
    {
        //
        $Premiumhouses = HouseData::with('photos')->with('Housepremium')
            ->whereHas('Housepremium', function($query) {
                $query->where('Top_Position_Admin_Approval', 1);
            })->get();

        $houses = HouseData::with('photos')->with('Housepremium')
            ->whereHas('Housepremium', function($query) {
                $query->where('Top_Position_Admin_Approval', 0);
            })->get();

        return view('welcome', compact('Premiumhouses', 'houses'));
    }

    /**
     * Filter houses based on user criteria
     */
    public function filter(Request $request)
    {
        $query = HouseData::with('photos')->with('Housepremium');

        // Filter by Location (Department)
        if ($request->filled('Location')) {
            $query->where('Location', $request->Location);
        }

        // Filter by number of guests
        if ($request->filled('NoOfGuests')) {
            $query->where('NoOfGuests', '>=', $request->NoOfGuests);
        }

        // Filter by number of bedrooms
        if ($request->filled('NoOfBedrooms')) {
            $query->where('NoOfBedrooms', '>=', $request->NoOfBedrooms);
        }

        // Filter by number of bathrooms
        if ($request->filled('NoOfBathrooms')) {
            $query->where('NoOfBathrooms', '>=', $request->NoOfBathrooms);
        }

        // Filter by WiFi availability
        if ($request->filled('WifiAvailable')) {
            $query->where('WifiAvailable', $request->WifiAvailable);
        }

        // Filter by Air Conditioning
        if ($request->filled('AirConditioning')) {
            $query->where('AirConditioning', $request->AirConditioning);
        }

        // Filter by Heated Private Pool
        if ($request->filled('HeatedPrivatePool')) {
            $query->where('HeatedPrivatePool', $request->HeatedPrivatePool);
        }

        // Filter by Private Pool
        if ($request->filled('PrivatePool')) {
            $query->where('PrivatePool', $request->PrivatePool);
        }
                if ($request->filled('DogsAllowed')) {
            $query->where('DogsAllowed', $request->DogsAllowed);
        }

        // Filter by Soaking Tub
        if ($request->filled('SoakingTub')) {
            $query->where('SoakingTub', $request->SoakingTub);
        }

        $filteredHouses = $query->get();
        $filters = $request->all();

        return view('HouseReservation.FilteredHouses', compact('filteredHouses', 'filters'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'Title' => 'required|string|max:255',
            'SubTitle' => 'required|string|max:255',
            'City' => 'required|string|max:255',
            'Address' => 'required|string|max:255',
            'Postal_code' => 'required|string|max:255',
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
        'City' => $request->City,
        'Address' => $request->Address,
        'Postal_code' => $request->Postal_code,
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
        'DogsAllowed' => $request->DogsAllowed,
        'SoakingTub' => $request->SoakingTub,
        'Owner' => Auth::user()->id,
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
    public function edit($id)
    {
        $house = HouseData::with('photos')->findOrFail($id);

        // Check if the user is the owner or an admin
        if (Auth::user()->is_admin !== 1 && $house->Owner !== Auth::user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $datePrices = Dateprice::where('housedata_id', $house->id)->get();

        return view('HouseData.EditHouseData', compact('house', 'datePrices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $house = HouseData::findOrFail($id);

        // Check if the user is the owner or an admin
        if (Auth::user()->is_admin !== 1 && $house->Owner !== Auth::user()->id) {
            abort(403, 'Unauthorized action.');
        }

        $validatedData = $request->validate([
            'Title' => 'required|string|max:255',
            'SubTitle' => 'required|string|max:255',
            'City' => 'required|string|max:255',
            'Address' => 'required|string|max:255',
            'Postal_code' => 'required|string|max:255',
            'Description' => 'required|string',
            'NoOfGuests' => 'required|integer|min:0',
            'NoOfBedrooms' => 'required|integer|min:0',
            'NoOfBathrooms' => 'required|integer|min:0',
            'BedType' => 'sometimes|string|max:100',
            'WifiAvailable' => 'required',
            'AirConditioning' => 'required',
            'HeatedPrivatePool' => 'required',
            'PrivatePool' => 'required',
            'SoakingTub' => 'required',
            'main_photo' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'photos' => 'sometimes|array',
            'photos.*' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Update basic house data
        $slug = preg_replace('/\s+/', '-', $request->Title);
        $house->update([
            'Title' => $request->Title,
            'KeyWord' => $slug,
            'SubTitle' => $request->SubTitle,
            'City' => $request->City,
            'Address' => $request->Address,
            'Postal_code' => $request->Postal_code,
            'Location' => $request->Location,
            'Description' => $request->Description,
            'NoOfGuests' => $request->NoOfGuests,
            'NoOfBedrooms' => $request->NoOfBedrooms,
            'NoOfBathrooms' => $request->NoOfBathrooms,
            'BedType' => $request->BedType ?? 'Standard',
            'WifiAvailable' => $request->WifiAvailable,
            'AirConditioning' => $request->AirConditioning,
            'HeatedPrivatePool' => $request->HeatedPrivatePool,
            'PrivatePool' => $request->PrivatePool,
            'DogsAllowed' => $request->DogsAllowed,
            'SoakingTub' => $request->SoakingTub,
        ]);

        // Update main photo if provided
        if($request->hasFile('main_photo')){
            // Delete old main photo (first photo)
            $oldMainPhoto = Housesphoto::where('housedata_id', $house->id)->first();
            if($oldMainPhoto) {
                Storage::delete($oldMainPhoto->Photo);
                $oldMainPhoto->delete();
            }

            $mainPhoto = $request->file('main_photo');
            $mainPhotoPath = $mainPhoto->store('public/uploads');

            Housesphoto::create([
                'housedata_id' => $house->id,
                'Photo' => $mainPhotoPath,
                'PhotoDescription' => $request->Title,
            ]);
        }

        // Update additional photos if provided
        if ($request->hasFile('photos')) {
            // Delete old additional photos (keep main photo)
            $oldPhotos = Housesphoto::where('housedata_id', $house->id)
                ->get();

            foreach($oldPhotos as $photo) {
                Storage::delete($photo->Photo);
                $photo->delete();
            }

            foreach ($request->file('photos') as $imageFile) {
                $path = $imageFile->store('public/uploads');

                Housesphoto::create([
                    'housedata_id' => $house->id,
                    'Photo' => $path,
                    'PhotoDescription' => $request->Title,
                ]);
            }
        }

        // Update date prices
        if ($request->has('Date') && $request->has('Price')) {
            // Delete existing date prices
            Dateprice::where('housedata_id', $house->id)->delete();

            $dates = $request->input('Date');
            $prices = $request->input('Price');

            foreach ($dates as $index => $date) {
                $price = $prices[$index];

                Dateprice::create([
                    'housedata_id' => $house->id,
                    'start_date' => $date,
                    'price' => $price,
                ]);
            }
        }

        return redirect()->back()->with('success', 'House data updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HouseData $houseData)
    {
        //
    }
}
