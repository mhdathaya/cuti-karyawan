<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Employee;

class ProfileController extends Controller
{
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'nip' => ['nullable', 'string'],
            'position' => ['nullable', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        // Update user basic fields
        $user->fill([
            'name' => $data['name'],
            'email' => $data['email'] ?? $user->email,
            'username' => $data['username'],
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('avatars', 'public');
            if ($user->photo_path) {
                Storage::disk('public')->delete($user->photo_path);
            }
            $user->photo_path = $path;
        }
        $user->save();

        // Only create/update employee record if there is at least one employee field provided
        $hasEmployeeData = ($data['nip'] ?? null) !== null
            || ($data['position'] ?? null) !== null
            || ($data['department'] ?? null) !== null;

        if ($hasEmployeeData) {
            $employee = Employee::firstOrNew(['user_id' => $user->id]);
            if (array_key_exists('nip', $data)) {
                $employee->nip = $data['nip'];
            }
            if (array_key_exists('position', $data)) {
                $employee->position = $data['position'];
            }
            if (array_key_exists('department', $data)) {
                $employee->department = $data['department'];
            }
            $employee->save();
        }

        return back()->with('status', 'Profil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini salah']);
        }

        $user->password = $data['password'];
        $user->save();

        return back()->with('status', 'Kata sandi diperbarui');
    }
} 