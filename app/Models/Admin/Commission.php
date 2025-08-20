<?php

namespace App\Models\Admin;

use App\Base\Uuid\UuidModel;
use App\Models\Traits\HasActive;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasActiveCompanyKey;

class Commission extends Model
{
    use UuidModel,HasActive;

    protected $fillable = [
        'driver_type','commission_type','active','amount'
    ];
}
