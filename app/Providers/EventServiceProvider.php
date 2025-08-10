<?php

namespace App\Providers;

use App\Listeners\ContentLengthListener;
use App\Listeners\HandleEntityPersistListener;
use Psr\EventDispatcher\EventDispatcherInterface;
use Wander\Framework\Db\Event\EntityPersist;
use Wander\Framework\Http\Events\ResponseEvent;
use Wander\Framework\Providers\ServiceProviderInterface;

class EventServiceProvider implements ServiceProviderInterface
{
    private array $listen = [
        ResponseEvent::class => [
            ContentLengthListener::class
        ],
        EntityPersist::class => [
            HandleEntityPersistListener::class
        ]
    ];

    public function __construct(
        private EventDispatcherInterface $eventDispatcher
    )
    {

    }

    public function register(): void
    {
        foreach ($this->listen as $event => $listeners) {
            foreach ($listeners as $listener) {
                $this->eventDispatcher->addListener($event, new $listener());
            }
        }
    }
}