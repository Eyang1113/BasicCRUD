<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request){
        $incomingData = $request->validate([
            'name' => ['required', 'min:3', Rule::unique('users', 'name')],
            'email' => ['required', 'email' , Rule::unique('users', 'email')],
            'password' => ['required', 'min:3']
        ]);
        //Hashing password
        $incomingData['password'] = bcrypt($incomingData['password']);

        //Create user in users table
        $user = User::create($incomingData);

        //Login the user
        auth()->login($user);

        return redirect('/');
    }

    public function login(Request $request){
        $incomingData = $request->validate([
            'login-name' => ['required'],
            'login-password' => ['required']
        ]);
        //Checking if the user exists
        if (auth()->attempt(['name' => $incomingData['login-name'], 'password' => $incomingData['login-password']])) {
            $request->session()->regenerate();
        }

        return redirect('/');
    }

    public function logout(){
        auth()->logout();
        return redirect('/');
    }
}
