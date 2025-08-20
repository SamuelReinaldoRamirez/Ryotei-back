<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $table = 'enquiry'; // Define table name explicitly

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'message',
        'created_at',
    ];

    public $timestamps = false;
}
