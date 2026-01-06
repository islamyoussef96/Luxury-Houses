<?php

namespace App\Http\Controllers;

use App\Models\task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class Login extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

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
    public function CheckUser(Request $request)
    {
        $user1 = User:: where('email','=',strtolower($request->input('email')))->where('active',"1")->first();
        if($user1){

            if(Hash::check($request->input('password'),$user1->password)){

                if($user1->is_admin == true){

                    Auth::login($user1);
                    return redirect()->to('/admin/houses');

                }else if($user1->is_admin == false){

                    Auth::login($user1);
                    return redirect()->to('/');
                }else{
                    return back()->with('LoginFail',"Wrong User Or Password");
                }
            }else{
                return back()->with('LoginFail',"Wrong User Or Password");
            }
        }else{
            return back()->with('LoginFail',"Wrong User Or Password");
        }
        //
    }

    /**
     * Display the specified resource.
     */
    public function Logout()
    {
        Auth::logout();
        Session::flush();
        return redirect()->to('/');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
