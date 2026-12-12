<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(Failed::class, function (Failed $event): void {
            $this->recordAuthenticationActivity($event->user, 'auth.login_failed');
        });
        Event::listen(Login::class, function (Login $event): void {
            $this->recordAuthenticationActivity($event->user, 'auth.login');
        });
        Event::listen(Logout::class, function (Logout $event): void {
            $this->recordAuthenticationActivity($event->user, 'auth.logout');
        });
    }

    private function recordAuthenticationActivity(?Authenticatable $user, string $action): void
    {
        $request = request();

        ActivityLog::create([
            'user_id' => $user?->getAuthIdentifier(),
            'action' => $action,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'meta' => ['http_method' => $request->method()],
        ]);
    }
}
