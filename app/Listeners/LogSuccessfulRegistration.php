<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;

class LogSuccessfulRegistration
{
    public function handle(Registered $event)
    {
        $user = $event->user;
        Log::info("New user registered", ['id' => $user->id, 'email' => $user->email, 'time' => now()]);
    }
}
