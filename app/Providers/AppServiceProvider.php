<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Contracts\ProductRepositoryInterface;
use App\Contracts\UserRepositoryInterface;
use App\Notifications\Notification;
use App\Notifications\NotificationInterface;
use App\Notifications\emailNotification;
use App\Payments\IndipayPaymentGateway;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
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
        $this->app->bind(NotificationInterface::class, emailNotification::class);
        $this->app->bind(PaymentGateway::class, IndipayPaymentGateway::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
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
