<?php

namespace Wander\Framework\Session;

interface SessionInterface
{
    public function start(): void;

    public function set(string $key, mixed $value): void;

    public function get(string $key, mixed $default = null): mixed;

    public function has(string $key): bool;

    public function remove(string $key): void;

    public function setFlash(string $key, mixed $value): void;

    public function getFlash(string $key): mixed;

    public function hasFlash(string $key): bool;

    public function removeFlash(string $key): void;

    public function clearFlash(): void;

    public function clear(): void;
}