<?php

namespace App\Http\Controllers;

use App\Models\BabyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BabyProfileController extends Controller
{
    // Only create method
    public function create()
    {
        return view('baby-profiles.create');
    }

    // Only store method to save data
    public function store(Request $request)
    {
        $request->validate([
            'baby_name' => 'required|string|max:255',
            'birth_date' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:male,female,other',
        ]);

        BabyProfile::create([
            'user_id' => Auth::id(),
            'baby_name' => $request->baby_name,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
        ]);

        return redirect()->route('dashboard')->with('success', 'Baby profile created successfully!');
    }
}