<?php

namespace Uniengine\system\core\Event;

class EventService
{
    protected array $listeners = [];
    protected bool $propagationStopped = false;

    public function listen(string $event, callable $callback, int $priority = 0): void
    {
        $this->listeners[$event][] = ['callback' => $callback, 'priority' => $priority];
        usort($this->listeners[$event], fn($a, $b) => $b['priority'] <=> $a['priority']);
    }

    public function dispatch(string $event, ...$payload): array
    {
        $this->reset();
        $results = [];

        if (str_starts_with($event, 'auto:')) {
            $event = str_replace('auto:', '', $event);
            foreach (["before:$event", $event, "after:$event"] as $stage) {
                foreach ($this->listeners[$stage] ?? [] as $listener) {
                    if ($this->isPropagationStopped()) {
                        return $results;
                    }
                    $results[$stage][] = ($listener['callback'])(...$payload);
                }
            }
        } else {
            foreach ($this->listeners[$event] ?? [] as $listener) {
                if ($this->isPropagationStopped()) {
                    return $results;
                }
                $results[$event][] = ($listener['callback'])(...$payload);
            }
        }

        return $results;
    }

    public function stopPropagation(): void
    {
        $this->propagationStopped = true;
    }

    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }

    public function reset(): void
    {
        $this->propagationStopped = false;
    }

    public function getListeners(): array
    {
        return $this->listeners;
    }
}
