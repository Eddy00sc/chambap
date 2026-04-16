<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostalCode extends Model
{
    use HasFactory;

    protected $primaryKey = 'postal_code_id';
    protected $fillable = [
        'city_id',
        'postal_code',
        'settlement_name'
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_id');
    }
    public function addresses()
    {
        return $this->belongsTo(Address::class, 'postal_code_id', 'postal_code_id');
    }
}
