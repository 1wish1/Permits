<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Log;

class LogSuccessfulLogout
{
    public function handle(Logout $event)
    {
        $user = $event->user;
        Log::info("User logged out", ['id' => $user->id, 'email' => $user->email, 'time' => now()]);
    }
}
