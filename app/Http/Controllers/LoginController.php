<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Handles user login and redirects based on roles
class LoginController extends Controller
{
    public function login(Request $request) 
    {
        
        $request->validate([
        'email' => 'required|email',
        'password' => 'required'
        ]);

       
    
        $credentials = $request->only('email','password');
       
       
        if (Auth::attempt($credentials)) 
        {

            $userRole = Auth::user()->role;

        switch ($userRole) {
            case 'admin':
                return redirect()->route('home');
                break;
            case 'user':
                return redirect()->route('dashboard');
                break;
         
            // Add more cases for other roles as needed
            default:
                return redirect()->route('login');
        }
            
           
        }
        return back()->withErrors(['loginError' => 'Invalid username or password.']); 
        
        }

// Logs out the user and redirects to the login page
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

// Handles user registration
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'phone' => 'required|string|max:15',
    ]);

         if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role set to pending
        ]);

        #Auth::login($user);

        return redirect()->route('login')->with('status', 'User registered successfully!');
    }

    // handles login view
    public function showLoginForm(){
        return view('welcome');
    }

}
