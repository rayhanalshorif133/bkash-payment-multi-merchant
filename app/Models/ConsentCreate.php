<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsentCreate extends Model
{
    protected $table = 'consent_creates';

    protected $fillable = [
        'payment_id',
        'keyword',
        'msisdn',
        'amount',
        'redirect_url',
        'hit_url',
    ];

    protected $casts = [
        'amount' => 'float',
    ];
}
