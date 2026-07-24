<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Méthodes show et update pour gérer profil, permis, paiements, notif.
public function edit()
{
    $user = Auth::user();
    return view('client.profile.edit', compact('user'));
}

public function update(Request $request)
{
    $user = Auth::user();
    $user->update($request->only('name', 'email'));
    $user->profile->update($request->only('phone', 'address', 'birth_date'));
    return back()->with('success', 'Profil mis à jour');
}

// Upload permis
public function uploadLicense(Request $request)
{
    $request->validate([
        'license_number' => 'required',
        'expiry_date' => 'required|date',
        'file' => 'required|image|max:2048'
    ]);
    $path = $request->file('file')->store('licenses', 'public');
    Auth::user()->drivingLicense()->updateOrCreate([], [
        'license_number' => $request->license_number,
        'expiry_date' => $request->expiry_date,
        'file_path' => $path
    ]);
    return back()->with('success', 'Permis enregistré');
}
}
