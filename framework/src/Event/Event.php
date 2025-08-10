<?php

namespace Wander\Framework\Event;

use Psr\EventDispatcher\StoppableEventInterface;

abstract class Event implements StoppableEventInterface
{
    private bool $propagationStopped = false;

    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    public function propagationStopped(): void
    {
        $this->propagationStopped = true;
    }
}