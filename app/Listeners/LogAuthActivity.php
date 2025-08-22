<?php

namespace App\Listeners;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class LogAuthActivity
{
    // Tangkap event login/logout & simpan ke activity_logs
    public function handle($event): void
    {
        if ($event instanceof Login) {
            ActivityLog::create([
                'user_id' => $event->user->id,
                'action'  => 'login',
                'description' => 'User logged in',
                'ip' => request()->ip(),
                'user_agent' => substr((string)request()->userAgent(), 0, 1000),
            ]);
        } elseif ($event instanceof Logout) {
            ActivityLog::create([
                'user_id' => optional($event->user)->id,
                'action'  => 'logout',
                'description' => 'User logged out',
                'ip' => request()->ip(),
                'user_agent' => substr((string)request()->userAgent(), 0, 1000),
            ]);
        }
    }
}
