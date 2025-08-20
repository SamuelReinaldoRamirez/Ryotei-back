<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class DriverTip extends Model
{
    protected $table = 'driver_tip';

    protected $fillable = [
        'driver_id',
        'request_id',
        'customer_id',
        'amount',
        'currency',
        'payment_type',
        'date_time',
    ];

    public $incrementing = true;

    protected $primaryKey = 'id';

    public $timestamps = false;
}
