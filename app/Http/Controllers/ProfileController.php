<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $user->update($request->only(['name', 'email', 'phone_number', 'address', 'date_of_birth']));

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|min:8|confirmed',
                'current_password' => 'required|current_password',
            ]);
            
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}