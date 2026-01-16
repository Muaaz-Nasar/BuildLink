<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'title','description','category','location','preferred_datetime','status','client_id'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id', 'user_id');
    }

    public function offers()
    {
        return $this->hasMany(Offer::class, 'request_id', 'request_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'request_id', 'request_id');
    }
}