<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'towing_id', 'pickup_address', 'pickup_latitude', 'pickup_longitude',
        'destination_address', 'destination_latitude', 'destination_longitude',
        'breakdown_type', 'description', 'status', 'estimated_price', 'final_price',
        'commission_amount', 'estimated_time_minutes', 'accepted_at', 'started_at', 'completed_at'
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function towing()
    {
        return $this->belongsTo(User::class, 'towing_id');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function calculateEstimatedPrice($distance)
    {
        if ($this->towing && $this->towing->towingProfile) {
            $profile = $this->towing->towingProfile;
            $this->estimated_price = $profile->base_price + ($profile->price_per_km * $distance);
            $this->save();
            return $this->estimated_price;
        }
        return null;
    }
}