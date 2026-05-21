<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'intervention_id', 'client_id', 'towing_id', 'amount',
        'commission_amount', 'towing_amount', 'status', 'stripe_payment_intent_id'
    ];
}