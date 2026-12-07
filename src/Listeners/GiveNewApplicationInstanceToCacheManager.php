<?php

namespace Laravel\Octane\Listeners;

class GiveNewApplicationInstanceToCacheManager
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if (! $event->sandbox->resolved('cache')) {
            return;
        }

        $manager = $event->sandbox->make('cache');

        if (method_exists($manager, 'setApplication')) {
            $manager->setApplication($event->sandbox);
        }
    }
}
