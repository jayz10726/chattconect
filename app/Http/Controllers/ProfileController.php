<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile');
    }

    public function update(Request $r)
    {
        $u = $r->user();
        $d = $r->validate(['name' => 'required|string|max:80']);
        $u->name = $d['name'];
        $u->save();

        return back()->with('ok', 'Profile saved.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update(['password' => $validated['password']]);

        return back()->with('ok', 'Password changed.');
    }
}
