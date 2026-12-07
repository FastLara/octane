<?php

namespace Laravel\Octane\Listeners;

use Illuminate\Log\Logger;
use Illuminate\Log\LogManager;

class FlushLogContext
{
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     */
    public function handle($event): void
    {
        if (! $event->sandbox->resolved('log')) {
            return;
        }

        if (method_exists($event->sandbox, 'getResolvedInstanceWithoutHooks') &&
            ($log = $event->sandbox->getResolvedInstanceWithoutHooks('log')) instanceof LogManager &&
            $log::class === LogManager::class) {
            $log->flushSharedContext();
            $driver = $log->driver();

            if ($event->sandbox->getResolvedInstanceWithoutHooks('log') === $log &&
                is_object($driver) && $driver::class === Logger::class &&
                array_all($log->getChannels(), static fn ($channel) => is_object($channel) && $channel::class === Logger::class)) {
                // The framework logger's context reset is idempotent.
                $log->withoutContext();

                return;
            }
        } else {
            if (method_exists($event->sandbox['log'], 'flushSharedContext')) {
                $event->sandbox['log']->flushSharedContext();
            }

            $driver = $event->sandbox['log']->driver();
        }

        if (method_exists($driver, 'withoutContext')) {
            $event->sandbox['log']->withoutContext();
        }

        if (method_exists($event->sandbox['log'], 'withoutContext')) {
            $event->sandbox['log']->withoutContext();
        }
    }
}
