<?php

namespace Laravel\Octane\Listeners;

class FlushAuthenticationState
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if ($event->sandbox->resolved('auth.driver')) {
            $event->sandbox->forgetInstance('auth.driver');
        }

        if ($event->sandbox->resolved('auth')) {
            $auth = $event->sandbox->make('auth');
            $auth->setApplication($event->sandbox);
            $auth->forgetGuards();
        }
    }
}
