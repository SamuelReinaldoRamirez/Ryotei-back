<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Owner;
use App\Models\Admin\Driver;

class MyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        
    }

    public function boot(): void
    {
        View::composer('admin.layouts.navigation', function ($view) {
            $owner_count = Owner::whereIn('status',['suspended', 'waiting'])->whereHas('ownerDocument', function ($query) {
                    $query->whereNotIn('document_status', [1, 5]); // Corrected to whereNotIn()
                })->count(); 
        
            $fleet_driver_count = Driver::whereHas('driverDocument', function ($query) {
                    $query->whereNotIn('document_status', [1, 5]); // Corrected to whereNotIn()
                })->count(); 
        
            $view->with('owner_count', $owner_count)
                 ->with('fleet_driver_count', $fleet_driver_count);
        });
    }
}