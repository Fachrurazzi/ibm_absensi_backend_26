<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'position_id',
        'company_id', // Mengubah branch_id menjadi company_id
        'department_id',
        'image_url',
        'face_embedding',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke Jabatan
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    // Relasi ke Perusahaan/Cabang
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // Relasi ke Departemen
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
