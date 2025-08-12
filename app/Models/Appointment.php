<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'appointment_date',
        'user_name',
        'user_phone',
        'user_address',
        'user_email',
        'total_price',
        'products_data',
        'status'
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'total_price' => 'decimal:2',
        'products_data' => 'array'
    ];
}
