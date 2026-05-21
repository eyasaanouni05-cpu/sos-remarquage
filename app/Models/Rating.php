<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = ['intervention_id', 'client_id', 'towing_id', 'rating', 'comment'];

    public function intervention()
    {
        return $this->belongsTo(Intervention::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function towing()
    {
        return $this->belongsTo(User::class, 'towing_id');
    }
}