<?php

namespace Laravel\Octane\Listeners;

use Monolog\ResettableInterface;

class FlushMonologState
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

        $channels = $event->sandbox->make('log')->getChannels();

        if (is_array($channels)) {
            // A single channel needs no intermediate array of underlying loggers.
            if (count($channels) <= 1) {
                foreach ($channels as $channel) {
                    if (($logger = $channel->getLogger()) instanceof ResettableInterface) {
                        $logger->reset();
                    }
                }

                return;
            }

            $loggers = array_map(static fn ($channel) => $channel->getLogger(), $channels);

            foreach ($loggers as $logger) {
                if ($logger instanceof ResettableInterface) {
                    $logger->reset();
                }
            }

            return;
        }

        collect($channels)
            ->map->getLogger()
            ->filter(function ($logger) {
                return $logger instanceof ResettableInterface;
            })->each->reset();
    }
}
