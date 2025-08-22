<?php

namespace App\Providers;

// Penting: gunakan EventServiceProvider bawaan framework,
// bukan Illuminate\Support\ServiceProvider.
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

// Import event login/logout
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class EventServiceProvider extends ServiceProvider
{
    /**
     * Daftar event -> listener yang akan di-register oleh Laravel.
     * Di sini kita mapping Login & Logout ke listener LogAuthActivity.
     */
    protected $listen = [
        Login::class => [
            \App\Listeners\LogAuthActivity::class,
        ],
        Logout::class => [
            \App\Listeners\LogAuthActivity::class,
        ],
    ];

    /**
     * Bootstrapping event (opsional).
     */
    public function boot(): void
    {
        // Memanggil boot parent (aman untuk dibiarkan).
        parent::boot();
    }

    /**
     * Nonaktifkan auto-discovery listener (kita pakai $listen eksplisit).
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
