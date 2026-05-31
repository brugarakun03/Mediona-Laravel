<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showRegister(){
        return view('register');
    } 

    public function register(Request $request){
        
        // 1. Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'phone'    => 'required|string|max:20',
            'sex'      => 'required|string',
            'age'      => 'required|integer|min:1',
            'password' => 'required|string|min:8|confirmed', 
        ]);

        // 2. Pag-save sa Database
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,   
            'sex'      => $request->sex,     
            'age'      => $request->age,     
            'password' => Hash::make($request->password), 

        ]);

        return redirect('/login')->with('success', 'Registration successful!');
    }

    public function showLogin(){
        return view('login');
    }

    public function login(Request $request){
        

        // 1. I-validate ang input ng user
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 2. Subukang i-login ang user gamit ang credentials
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/dashboard')->with('success', 'Login Successful');
        }

        // 3. Kapag mali ang email o password, babalik sa login screen na may error
        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ])->onlyInput('email');

        
    }

    
}