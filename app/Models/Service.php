<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $primaryKey = 'service_id';
    protected $fillable = [
        'service_type_id',
        'client_id',
        'worker_id',
        'description',
        'request_date',
        'scheduled_date',
        'finished_date',
        'status',
        'address_id',
        'client_rating',
        'worker_rating'
    ];

    public function serviceType()
    {
        return $this->belongsTo(ServiceType::class, 'service_type_id', 'service_type_id');
    }
    public function client()
    {
        return $this->belongsTo(User::class, 'client_id', 'user_id');
    }
    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id', 'user_id');
    }
    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'service_id', 'service_id');
    }
}
