<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'note',
    ];

    /**
     * Relasi: Setiap catatan ini merupakan milik dari seorang User (Karyawan).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
