<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function profile(User $user){
        // Check if the user exists
        if ($user->id !== auth()->id()) {
            return redirect('/');
        }

        return view('profile', ['user' => $user]);
    }

    public function updateProfile(Request $request, User $user){
        if ($user->id !== auth()->id()) {
            return redirect('/');
        }

        $incomingData = $request->validate([
            'name' => ['required', 'min:3', Rule::unique('users', 'name')->ignore($user->id)],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $incomingData['name'] = strip_tags($incomingData['name']);
        $incomingData['email'] = strip_tags($incomingData['email']);

        $user->update($incomingData);

        return redirect('/');
    }
}
