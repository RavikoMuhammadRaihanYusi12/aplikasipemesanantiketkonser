<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'order_id',
        'name',
        'ticket_type',
        'price',
        'qr_code_token',
        'status'
    ];
}
