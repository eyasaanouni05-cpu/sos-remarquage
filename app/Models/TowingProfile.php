<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TowingProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_name', 'siret_number', 'address', 'latitude', 'longitude',
        'base_price', 'price_per_km', 'is_available', 'is_verified', 'license_document',
        'insurance_document', 'average_rating', 'total_ratings'
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_verified' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updateRating($newRating)
    {
        $total = ($this->average_rating * $this->total_ratings) + $newRating;
        $this->total_ratings += 1;
        $this->average_rating = $total / $this->total_ratings;
        $this->save();
    }
}