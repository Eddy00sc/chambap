<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $primaryKey = 'address_id';
    protected $fillable = [
        'entity_type',
        'address_type',
        'postal_code_id',
        'street_name',
        'ext_number',
        'int_number',
        'phone_number',
        'is_active'
    ];

    public function postalCodes()
    {
        return $this->belongsTo(PostalCode::class, 'postal_code_id', 'postal_code_id');
    }
    public function services()
    {
        return $this->hasMany(Service::class, 'address_id', 'address_id');
    }
}
