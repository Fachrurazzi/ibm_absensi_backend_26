<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'date',
        'time_in',
        'time_out',
        'latlon_in',
        'latlon_out',
        'image_in',
        'image_out',
    ];

    // Relasi balik: Absen ini milik siapa
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi balik: Absen ini tercatat di cabang mana
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
