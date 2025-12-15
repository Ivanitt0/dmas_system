<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registrar;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        $users = Registrar::all(); // fetch all users from registrar table
        return view('accounts', compact('users'));
    }
    public function store(Request $request)
    {
        // 1. Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:registrar,email', // Ensures email is unique in registrar table
            'role' => 'required|in:Registrar,CED,Faculty',
            'program' => 'required_if:role,Faculty|string|max:255',
            'password' => 'required|string|min:8', // Basic password strength
        ]);

        // 2. Create the new user
        Registrar::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'program' => $request->program,
            'password' => Hash::make($request->password), // ALWAYS hash the password!
        ]);

        // 3. Redirect back with a success message
        return redirect()->route('accounts')->with('success', 'New account created successfully!');
    }
}
