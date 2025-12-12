<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddHouseDatacontroller;


Route::get('/', [AddHouseDatacontroller::class, 'HomePage'])->name('houses.index');

Route::get('/about-us', function () {
    return view('AboutUs');
});

Route::get('/houses', [AddHouseDatacontroller::class, 'index'])->name('houses.index');

Route::get('/{keyword}', [AddHouseDatacontroller::class, 'show'])->name('houses.show');

////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////

Route::get('/AddHouseData', function () {
    return view('HouseData.AddHouseData');
});

Route::post('/add-house-data', [AddHouseDatacontroller::class, 'store'])->name('add.house.data');

Route::post('/house-reservation', [App\Http\Controllers\HouseReservationController::class, 'store'])->name('house.reservation.store');


