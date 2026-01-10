<?php

namespace App\Http\Controllers;

use App\Models\task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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

    /**
     * Handle forgot password request
     */
    public function ForgotPasswordFN(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', '=', strtolower($request->input('email')))->first();

        if (!$user) {
            return back()->with('LoginFail', 'No account found with this email address.');
        }

        // Generate a new random password
        $newPassword = Str::random(10);
        
        // Update user password
        $user->password = Hash::make($newPassword);
        $user->save();

        // Send email with new password
        try {
            Mail::send('emails.forgot-password', ['newPassword' => $newPassword, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Password Reset - Your New Password');
                $message->from('info@vakantiehuisfrankrijkzwembad.nl', 'Luxury Vacation Homes');
            });

            return redirect()->route('login.show')->with('success', 'A new password has been sent to your email address.');
        } catch (\Exception $e) {
            return back()->with('LoginFail', 'Failed to send email. Please try again later.');
        }
    }
}
