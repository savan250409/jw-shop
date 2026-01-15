<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Attempt to log in as Admin
        if (Auth::guard('admin')->attempt($credentials, $request->remember)) {
            return redirect()->route('dashboard'); // Admin dashboard
        }

        // Attempt to log in as User
        if (Auth::guard('web')->attempt($credentials, $request->remember)) {
            return redirect()->route('dashboard'); // User dashboard
        }

        return back()->withErrors([
            'email' => 'Invalid credentials. Please try again.',
        ]);
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }

    public function updateProfile(Request $request)
    {

        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('admin_login')->ignore($admin->id),
            ],
            'password' => 'nullable|min:6|confirmed',
            'profile_image' => 'nullable|max:10240',
        ]);

        $admin->name = $request->input('name');
        $admin->email = $request->input('email');

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->input('password'));
        }

        if ($request->hasFile('profile_image')) {

            if ($admin->profile_image) {

                $oldImagePath = public_path($admin->profile_image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $image = $request->file('profile_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $imagePath = public_path('profile_images');

            if (!file_exists($imagePath)) {
                mkdir($imagePath, 0777, true);
            }

            $image->move($imagePath, $imageName);

            $admin->profile_image = 'profile_images/' . $imageName;
        }
        $admin->save();

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
    }
}
