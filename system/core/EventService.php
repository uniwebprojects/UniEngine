<?php

namespace Uniengine\system\core;

class EventService
{
    protected array $listeners = [];

    public function listen(string $event, callable $callback): void
    {
        $this->listeners[$event][] = $callback;
    }

    public function dispatch(string $event, ...$payload): void
    {
        foreach ($this->listeners["before:$event"] ?? [] as $listener) {
            $listener(...$payload);
        }

        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener(...$payload);
        }

        foreach ($this->listeners["after:$event"] ?? [] as $listener) {
            $listener(...$payload);
        }
    }

    public function getListeners(): array
    {
        return $this->listeners;
    }
}
