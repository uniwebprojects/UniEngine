<?php

namespace Uniengine\system\core\Contracts;

interface SessionInterface
{
    public function start(): void;
    public function regenerate(): void;
    public function set(string $key, $value): void;
    public function get(string $key);
    public function has(string $key): bool;
    public function remove(string $key): void;
    public function destroy(): void;

    public function setFlash(string $key, $message): void;
    public function getFlash(string $key, string $action = 'unset');
    public function hasFlash(string $key): bool;
    public function old(string $key, $default = null);
}
