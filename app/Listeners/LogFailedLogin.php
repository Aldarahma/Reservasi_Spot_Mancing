<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Failed;
use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Support\Facades\Request;

class LogFailedLogin
{
    /**
     * Handle the event.
     */
    public function handle(Failed $event): void
    {
        $user = $event->user;

        if (!$user && isset($event->credentials['email'])) {
            $user = User::where('email', $event->credentials['email'])->first();
        }

        LoginLog::create([
            'user_id' => $user?->id,
            'ip_address' => Request::ip() ?? '127.0.0.1',
            'user_agent' => Request::userAgent(),
            'status' => 'failed',
        ]);
    }
}
