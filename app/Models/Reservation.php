<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'table_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'guests_count',
        'reservation_date',
        'reservation_time',
        'status',
    ];
}