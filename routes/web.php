<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddHouseDatacontroller;
use App\Http\Controllers\RegisterUserController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\OwnerDashboardcontroller;
use App\Http\Controllers\LastMinuteController;


Route::get('/', [AddHouseDatacontroller::class, 'HomePage'])->name('houses.index');

Route::get('/filter-houses', [AddHouseDatacontroller::class, 'filter'])->name('houses.filter');

Route::get('/Register-New-User', function () {
    return view('Register');
});


Route::post('/save-user', [RegisterUserController::class, 'store'])->name('register.user.store');

Route::get('/Login', function () {
    return view('Login');
})->name('login');

Route::get('/login-show', function () {
    return view('Login');
})->name('login.show');

Route::post('/login-validate', [App\Http\Controllers\Login::class, 'CheckUser'])->name('login.validate');

Route::post('/forgot-password', [App\Http\Controllers\Login::class, 'ForgotPasswordFN'])->name('password.forgot');




Route::get('/about-us', function () {
    return view('AboutUs');
});

// Route::get('/houses', [AddHouseDatacontroller::class, 'index'])->name('houses.index');

////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////

Route::get('/AddHouseData', function () {
    return view('HouseData.AddHouseData');
})->middleware('auth')->name('add.house.data.form');

Route::post('/add-house-data', [AddHouseDatacontroller::class, 'store'])->name('add.house.data')->middleware('auth');

Route::get('/edit-house-data/{id}', [AddHouseDatacontroller::class, 'edit'])->name('house.edit')->middleware('auth');
Route::put('/update-house-data/{id}', [AddHouseDatacontroller::class, 'update'])->name('house.update')->middleware('auth');

Route::post('/house-reservation', [App\Http\Controllers\HouseReservationController::class, 'store'])->name('house.reservation.store')->middleware('auth');

////////////////////////////////////////////////////////////////////// /////////////////////////////////////////////////////////
// Admin Dashboard Routes
Route::get('/admin/users', [AdminDashboardController::class, 'index'])->name('admin.users.index');
Route::post('/admin/users/deactivate/{id}', [AdminDashboardController::class, 'deactivate'])->name('admin.users.deactivate');
Route::post('/admin/users/activate/{id}', [AdminDashboardController::class, 'activate'])->name('admin.users.activate');
Route::delete('/admin/users/delete/{id}', [AdminDashboardController::class, 'destroy'])->name('admin.users.delete');



Route::get('/admin/houses', [AdminDashboardController::class, 'ShowAllHouses'])->name('admin.houses.index');
Route::delete('/admin/houses/delete/{id}', [AdminDashboardController::class, 'AdmindestroyHouse'])->name('admin.houses.delete');
Route::post('/admin/postAdminPremiumSettings/{housepremiumId}', [AdminDashboardController::class, 'postAdminPremiumSettings'])->name('admin.post.admin.premium.settings');


Route::get('/PremiumRequests', [AdminDashboardController::class, 'PremiumRequests'])->name('PreemiumRequests');

Route::post('/mark-as-read-premium-requests/{housepremiumId}', [AdminDashboardController::class, 'markAsReadPremiumRequests'])->name('mark.as.read.premium.requests');

/************************************************************************************** */

Route::get('/show-houses-of-owner', [OwnerDashboardcontroller::class, 'showhouses'])->name('ShowHousesOfOwner');

Route::get('/show-reservations-for-owner/{houseId}', [OwnerDashboardcontroller::class, 'showReservations'])->name('ShowReservationsforOwner');
Route::get('/approve-reservation/{reservationId}', [OwnerDashboardcontroller::class, 'approveReservation'])->name('Approvethereservation');
Route::get('/reject-reservation/{reservationId}', [OwnerDashboardcontroller::class, 'rejectReservation'])->name('Rejectthereservation');
Route::post('/postPremiumSettings/{housepremiumId}', [OwnerDashboardcontroller::class, 'postPremiumSettings'])->name('post.premium.settings');


/************************************************************************************** */
Route::get('/show-Last-Minute-houses', [LastMinuteController::class, 'showLastMinuteHouses'])->name('LastMinuteHouses');


/************************************************************************************** */
// Blog Routes
Route::get('/blogs', [App\Http\Controllers\BlogController::class, 'viewApprovedBlogs'])->name('blogs.view');
Route::get('/blog/{id}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');
Route::get('/add-blog', [App\Http\Controllers\BlogController::class, 'create'])->name('blog.create')->middleware('auth');
Route::post('/store-blog', [App\Http\Controllers\BlogController::class, 'store'])->name('blog.store')->middleware('auth');
Route::get('/admin/blogs', [App\Http\Controllers\BlogController::class, 'index'])->name('admin.blogs.index')->middleware('auth');
Route::post('/admin/blogs/approve/{id}', [App\Http\Controllers\BlogController::class, 'approve'])->name('blog.approve')->middleware('auth');
Route::post('/admin/blogs/reject/{id}', [App\Http\Controllers\BlogController::class, 'reject'])->name('blog.reject')->middleware('auth');
Route::delete('/admin/blogs/delete/{id}', [App\Http\Controllers\BlogController::class, 'destroy'])->name('blog.destroy')->middleware('auth');
/************************************************************************************** */


////////////////////////////////////////////////////////////////////// ///  ////////////////////////////////////////////////////////
// Wildcard route MUST be last to avoid catching specific routes above
Route::get('/{keyword}', [AddHouseDatacontroller::class, 'show'])->name('houses.show');


