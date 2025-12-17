<?php
namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Log;

class LogSuccessfulLogin
{
    public function handle(Login $event)
    {
        $user = $event->user;
        Log::info("User logged in", ['id' => $user->id, 'email' => $user->email, 'time' => now()]);
    }
}
