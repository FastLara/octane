<?php

namespace Laravel\Octane\Listeners;

class GiveNewApplicationInstanceToFilesystemManager
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if (! $event->sandbox->resolved('filesystem')) {
            return;
        }

        $event->sandbox->make('filesystem')->setApplication($event->sandbox);
    }
}
