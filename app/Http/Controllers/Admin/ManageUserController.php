<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Services\FileUploadService;

class ManageUserController extends Controller
{
    public function usersManagements()
    {
        $users = User::latest()->paginate(10);
        return view('admin.usermanagement', compact('users'));
    }

    // Show create form
    public function create()
    {
        return view('admin.adduser');
    }

    // Store user
    public function store(Request $request, FileUploadService $fileUploadService)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required',
            'profile_picture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        if ($request->hasFile('profile_picture')) {
            $fileUploadService->uploadFile(
                file: $request->file('profile_picture'),
                model: $user,
                column: 'profile_pic_url',
                folder: 'profile_pictures'
            );
        }

        return redirect()->route('admin.users')->with('success', 'User created successfully');
    }
    public function checkEmail(Request $request)
    {
        $query = User::where('email', $request->email);

        if ($request->id) {
            $query->where('id', '!=', $request->id);
        }

        $exists = $query->exists();

        return response()->json(!$exists); // true = valid, false = already exists
    }


    public function edit(User $user)
    {
        return view('admin.adduser', compact('user'));
    }

    // Update user
    public function update(Request $request, User $user, FileUploadService $fileUploadService)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required',
            'password' => 'nullable|min:6|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        if ($request->hasFile('profile_picture')) {
            $fileUploadService->uploadFile(
                file: $request->file('profile_picture'),
                model: $user,
                column: 'profile_pic_url',
                folder: 'profile_pictures'
            );
        }

        return redirect()->back()->with('success', 'User updated successfully');
    }

    public function destroy(User $user, FileUploadService $fileUploadService)
    {
        $fileUploadService->deleteFile($user, 'profile_pic_url');
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully');
    }
}
