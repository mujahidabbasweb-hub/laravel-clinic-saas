<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Prescription;
use App\Policies\AppointmentPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\PrescriptionPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(Prescription::class, PrescriptionPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);

        Paginator::defaultView('partials.pagination');

        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
