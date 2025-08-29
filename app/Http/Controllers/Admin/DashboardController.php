<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
    public function viewProfile()
    {
        return view('admin.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name'   => 'required|string|max:191',
            'email'  => 'required|email|max:191|unique:users,email,' . $user->id,
        ]);
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);
        return back()->with('success', 'Profile updated successfully!');
    }

    // ✅ Update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'new_password'           => 'required|min:6|confirmed',
        ]);
        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();
        return back()->with('success', 'Password updated successfully!');
    }
}
