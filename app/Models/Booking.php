<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $primaryKey = 'booking_id';

    protected $fillable = [
        'request_id','start_datetime','end_datetime','status','client_id','provider_id'
    ];

    public function request()
    {
        return $this->belongsTo(ServiceRequest::class, 'request_id', 'request_id');
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id', 'user_id');
    }

    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id', 'user_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'booking_id', 'booking_id');
    }
}