<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Notifications\Notification;
use App\Notifications\emailNotification;
use App\Payments\IndipayPaymentGateway;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(Notification::class, emailNotification::class);
        $this->app->bind(PaymentGateway::class, IndipayPaymentGateway::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
