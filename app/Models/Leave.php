<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leave extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     */
    protected $fillable = [
        'user_id',
        'date_leave',
        'reason',
        'image',
        'is_approved',
    ];

    /**
     * Cast atribut ke tipe data tertentu.
     * Memastikan is_approved dibaca sebagai boolean, dan date_leave sebagai objek tanggal.
     */
    protected $casts = [
        'is_approved' => 'boolean',
        'date_leave' => 'date',
    ];

    /**
     * Relasi Balik: Setiap pengajuan izin ini dimiliki oleh seorang Karyawan (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
