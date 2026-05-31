<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. IPRAKITA ANG TABLE NG MGA USER
    public function index()
    {
        $users = User::latest()->get();
        return view('user', compact('users'));
    }

    // 2. FUNCTION PARA MAG-ADD NG USER
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users',
            'phone'                 => 'required|string',
            'sex'                   => 'required|string',
            'age'                   => 'required|integer',
            'password'              => 'required|string|min:6|confirmed', // 'confirmed' checks password_confirmation field
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'sex'      => $request->sex,
            'age'      => $request->age,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'User added successfully!');
    }

    // 3. FUNCTION PARA MAG-EDIT/UPDATE NG USER
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone'    => 'required|string',
            'sex'      => 'required|string',
            'age'      => 'required|integer',
            // Password is optional — only validate if may laman
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user = User::findOrFail($id);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'sex'   => $request->sex,
            'age'   => $request->age,
        ];

        // I-update lang ang password kung may bagong password na ini-input
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully!');
    }

    // 4. FUNCTION PARA MAG-DELETE NG USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully!');
    }
}