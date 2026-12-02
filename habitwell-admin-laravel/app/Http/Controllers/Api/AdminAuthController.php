<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('email', strtolower($credentials['email']))->first();
        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            return response()->json(['message' => 'Email atau kata sandi salah'], 401);
        }

        return response()->json([
            'token' => $admin->createToken('habitwell-admin')->plainTextToken,
            'admin' => $admin,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Berhasil keluar']);
    }

    public function me(Request $request)
    {
        return response()->json(['admin' => $request->user()]);
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $admin = $request->user();

        if (! Hash::check($data['current_password'], $admin->password)) {
            return response()->json(['message' => 'Kata sandi saat ini salah'], 422);
        }

        $admin->password = Hash::make($data['password']);
        $admin->save();
        $admin->currentAccessToken()?->delete();

        return response()->json(['message' => 'Kata sandi berhasil diubah']);
    }
}
