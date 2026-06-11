<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * API Absen Masuk (Clock In / Check In)
     */
    public function checkIn(Request $request)
    {
        // 1. Validasi Input GPS sesuai tutorial + Validasi file foto wajah
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            // 'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Wajib mengirimkan foto selfie dari HP
            'image' => 'nullable'
        ]);

        $user = $request->user();
        $today = Carbon::today()->toDateString(); // Menghasilkan string murni format 'Y-m-d'
        $timeNow = Carbon::now()->toTimeString(); // Menghasilkan string murni format 'H:i:s'

        // 2. Proteksi Tambahan: Mencegah user melakukan checkIn ganda di hari yang sama
        $alreadyCheckedIn = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->exists();

        if ($alreadyCheckedIn) {
            return response()->json([
                'message' => 'Anda sudah melakukan absensi masuk hari ini.'
            ], 400);
        }

        // 3. Proses simpan foto wajah masuk ke storage public
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('attendance-snaps', 'public');
        }

        // 4. Instansiasi Model & Simpan (Gaya Kodingan Video Tutorial)
        $attendance = new Attendance;
        $attendance->user_id = $user->id;
        $attendance->company_id = $user->company_id; // Mengunci otomatis ke Cabang tempat user terdaftar
        $attendance->date = $today;
        $attendance->time_in = $timeNow;
        $attendance->latlon_in = $request->latitude . ',' . $request->longitude;
        $attendance->image_in = $path ?? null; // Menyimpan path file gambar
        $attendance->save();

        return response()->json([
            'message' => 'Absen masuk berhasil dicatat',
            'attendance' => $attendance,
        ], 201);
    }

    /**
     * API Absen Pulang (Clock Out / Check Out)
     */
    public function checkOut(Request $request)
    {
        // 1. Validasi Input GPS & Foto Pulang
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
            // 'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Foto bukti selfie pulang
            'image' => 'nullable'
        ]);

        $user = $request->user();
        $today = Carbon::today()->toDateString();
        $timeNow = Carbon::now()->toTimeString();

        // 2. Cari data absen masuk milik user hari ini (Sesuai Tutorial)
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json([
                'message' => 'Anda belum melakukan absen masuk hari ini'
            ], 400);
        }

        // 3. Proteksi Tambahan: Mencegah user merubah data pulang jika sudah pernah checkOut
        if ($attendance->time_out !== null) {
            return response()->json([
                'message' => 'Anda sudah melakukan absensi pulang hari ini.'
            ], 400);
        }

        // 4. Proses simpan foto wajah pulang
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('attendance-snaps', 'public');
        }

        // 5. Update data pulang ke baris absensi hari ini
        $attendance->time_out = $timeNow;
        $attendance->latlon_out = $request->latitude . ',' . $request->longitude;
        $attendance->image_out = $path ?? null;
        $attendance->save();

        return response()->json([
            'message' => 'Absen pulang berhasil dicatat',
            'attendance' => $attendance,
        ], 200);
    }

    public function isCheckedIn(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($attendance) {
            return response()->json([
                'checked_in' => true,
                'attendance' => $attendance,
            ], 200);
        } else {
            return response()->json([
                'checked_in' => false,
            ], 200);
        }
    }   
}
