<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $fillable = ['user_id', 'phone', 'phone_integrity_hash'];

    protected $casts = [
        'phone' => 'encrypted', // ✅ Cifrado simétrico AES-256-CBC automático
    ];

    protected static function booted()
    {
        static::saving(function ($profile) {
            if ($profile->isDirty('phone') && !empty($profile->phone)) {
                // ✅ Aseguramiento de integridad mediante hash SHA-256 con sal secreta
                $profile->phone_integrity_hash = hash_hmac(
                    'sha256', 
                    $profile->phone, 
                    config('app.key')
                );
            }
        });
    }
}