<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $primaryKey = 'country_id';
    protected $fillable = [
        'cpuntry_name',
        'code'
    ];

    public $timestamps = false;

    public function states() 
    {
        return $this->hasMany(State::class, 'country_id', 'country_id');
    }
}
