<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $primaryKey = 'service_type_id';
    protected $fillable = [
        'service_name',
        'description',
    ];

    public function services()
    {
        return $this->hasMany(Service::class, 'service_type_id', 'service_type_id');
    }
}
