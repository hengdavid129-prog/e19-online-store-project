<?php

namespace App\Http\Controllers;

use App\Http\Requests\PasswordRequest;
use App\Http\Requests\ProfileRequest;

class ProfileController extends Controller
{
    public function edit() {
        return view('account.profile.edit', [
            'user' => auth()->user()
        ]);
    }

    public function update(ProfileRequest $request) {
        $request->user()->update($request->validated());

        return back()->with('message', 'Profile updated successfully.');
    }

    public function updatePassword(PasswordRequest $request) {
        $request->user()->update([
            'password' => $request->validated()['password'],
        ]);
        return back()->with('message', 'Password changed successfully.');
    }
}
