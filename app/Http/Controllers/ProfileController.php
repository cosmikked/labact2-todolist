<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index() {
        $user = User::find(session('user_id'));
        return view('profile.show', ['user' => $user]);
    }

    public function update(Request $request) {
        $user = User::find(session('user_id'));

        if (is_null($user)) {
            return redirect('/login')->with('error', 'Please log in again.');
        }

        $validated = $request->validate([
            'name'     => 'sometimes|required|string|max:255',
            'email'    => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('profile.index')->with('success', 'Successfully updated profile.');
    }
}