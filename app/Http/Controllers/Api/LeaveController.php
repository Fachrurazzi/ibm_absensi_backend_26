<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * API Pengajuan Izin / Cuti Karyawan
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (Diselaraskan dengan kebutuhan form-data mobile)
        $request->validate([
            'date_leave' => 'required|date',
            'reason' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable agar mudah ditesting
        ]);

        $user = $request->user();

        // 2. Instansiasi Model (Gaya kodingan video tutorial yang sudah diselaraskan field-nya)
        $leave = new Leave();
        $leave->user_id = $user->id; // AMAN: Otomatis mengunci ID user yang login, bukan lemparan request
        $leave->date_leave = $request->date_leave;
        $leave->reason = $request->reason;
        $leave->is_approved = false; // Default false (menunggu persetujuan admin)

        // 3. Proses simpan foto bukti (Surat Dokter / Dokumen)
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');

            // Disimpan ke folder leave-attachments agar langsung terbaca di Filament UI kemarin
            $path = $file->store('leave-attachments', 'public');
            $leave->image = $path;
        }

        // 4. Simpan ke Database
        $leave->save();

        // 5. Respons JSON Bahasa Indonesia yang selaras
        return response()->json([
            'message' => 'Pengajuan izin berhasil dikirim.',
            'leave' => $leave,
        ], 201);
    }
}
