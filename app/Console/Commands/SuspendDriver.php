<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\Api\V1\CronJob;

class SuspendDriver extends Command
{
    protected $signature = 'suspend:driver';
    protected $description = 'Suspend drivers automatically';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $controller = new CronJob();
        $controller->suspend_driver(request()); // Call your method

        $this->info('SuspendDriver job executed successfully.');
    }
}