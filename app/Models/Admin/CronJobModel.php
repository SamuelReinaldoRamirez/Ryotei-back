<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class CronJobModel extends Model
{
    protected $table = 'cron_job';

    protected $fillable = [
        'type',
        'response',
        'created_at',
    ];
    public $timestamps = false;
}