<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'email',
        'address',
        'latitude',
        'longitude',
        'radius_km',
        'time_in',
        'time_out',
    ];

    // Relasi: Satu perusahaan/cabang memiliki banyak karyawan
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Relasi: Satu perusahaan/cabang memiliki banyak departemen
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
}
