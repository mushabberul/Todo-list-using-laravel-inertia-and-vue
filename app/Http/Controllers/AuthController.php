<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        //Validation
        $request->validate([
            'name' => 'bail|required|string',
            'email' => 'bail|required|email',
            'password' => 'bail|required|confirmed',
        ]);
        //Store
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = $request->password;
        $user->save();
        //Login
        Auth::login($user);
        //Redirect
        return 'Register successfully';
    }
}
