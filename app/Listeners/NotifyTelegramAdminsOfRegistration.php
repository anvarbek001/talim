<?php

namespace App\Listeners;

use App\Jobs\NotifyTelegramAdmins;
use Illuminate\Auth\Events\Registered;

class NotifyTelegramAdminsOfRegistration
{
    public function handle(Registered $event): void
    {
        NotifyTelegramAdmins::dispatchAfterResponse(NotifyTelegramAdmins::NEW_USER, (int) $event->user->getAuthIdentifier());
    }
}
