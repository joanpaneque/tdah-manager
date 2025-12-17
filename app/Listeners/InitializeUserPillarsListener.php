<?php

namespace App\Listeners;

use App\Jobs\InitializeUserPillarsJob;
use Illuminate\Auth\Events\Registered;

class InitializeUserPillarsListener
{
    public function handle(Registered $event): void
    {
        dispatch(new InitializeUserPillarsJob($event->user->id));
    }
}
