<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * API Mengambil Semua Catatan Milik User yang Sedang Login
     */
    public function index(Request $request)
    {
        // Mengambil catatan khusus milik user yang login, diurutkan dari yang terbaru
        $notes = Note::where('user_id', $request->user()->id)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'notes' => $notes
        ], 200);
    }

    /**
     * API Menyimpan Catatan Baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'note' => 'required|string',
        ]);

        $note = new Note();
        $note->user_id = $request->user()->id; // Mengunci otomatis ke ID user yang login
        $note->title = $request->title;
        $note->note = $request->note;
        $note->save();

        // Diselaraskan menggunakan pesan Bahasa Indonesia
        return response()->json([
            'message' => 'Catatan berhasil dibuat.',
            'note' => $note
        ], 201);
    }
}
