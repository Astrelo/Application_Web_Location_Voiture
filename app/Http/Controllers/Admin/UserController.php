<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount('rentals')
            ->where('role', 'client')
            ->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function toggle(User $user)
    {
        // Ban/unban - on peut ajouter un champ 'active' plus tard
        return back()->with('info', 'Feature coming soon.');
    }

    public function store(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users',
        'password' => 'required|min:8',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => 'admin',
    ]);

    return back()->with('success', 'Admin added successfully.');
}
}