<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return view('admin.dashboard');
        }
        return redirect()->back()->with('error', 'Invalid username or password');
    }
    public function showLogin()
    {
        return view('admin.login');
    }
    public function logout()
    {
        userLogut();
        return redirect()->route('login')->with('success', 'You have been logged out');
    }
    public function update(UpdateUserRequest $request)
    {
        $user = user();
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => !is_null($request->password) ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->back()->with('success', 'You have been updated');
    }
    public function showProfile()
    {
        $user = user();
        return view('admin.profile', compact('user'));
    }
}
