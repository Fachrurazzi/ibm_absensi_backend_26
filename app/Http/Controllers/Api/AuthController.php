<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    /**
     * API User Login
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with(['company', 'department', 'position'])
            ->where('email', $data['email'])
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Email atau password yang Anda masukkan salah.',
            ], 401);
        }

        if (!Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password yang Anda masukkan salah.',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }

    /**
     * API User Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Anda berhasil keluar dari sistem.',
        ], 200);
    }

    /**
     * API Update Profile / Registrasi Biometrik Wajah
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'face_embedding' => 'required',
        ]);

        $user = $request->user();

        // Cek jika ada file foto wajah yang diunggah
        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // Hapus foto lama jika sebelumnya sudah pernah ada untuk menghemat penyimpanan
            if ($user->image_url) {
                Storage::disk('public')->delete($user->image_url);
            }

            // Simpan ke folder face-targets di disk public agar selaras dengan Filament
            $path = $file->store('face-targets', 'public');
            $user->image_url = $path;
        }

        // Simpan data string embedding wajah
        $user->face_embedding = $request->face_embedding;
        $user->save();

        return response()->json([
            'message' => 'Profil dan data biometrik wajah berhasil diperbarui.',
            'user' => $user,
        ], 200);
    }
} // Tanda kurung penutup class diselaraskan kembali di sini
