<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $primaryKey = 'state_id';
    protected $fillable = [
        'country_id',
        'state_name'
    ];
    protected function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'country_id');
    }
    protected function cities()
    {
        return $this->hasMany(City::class, 'state_id', 'state_id');
    }
}
