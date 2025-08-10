<?php

namespace Wander\Framework\Session;

class Session implements SessionInterface
{
    private const string FLASH_MESSAGE = 'flash';
    public const string AUTH_KEY = 'user_id';

    public function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function clear(): void
    {
        $_SESSION = [];
        unset($_SESSION);
    }

    public function setFlash(string $key, mixed $value): void
    {
        $flash = $this->get('flash');
        $flash[$key][] = $value;
        $this->set('flash', $flash);
    }

    public function getFlash(string $key): array
    {
        $flash = $this->get(self::FLASH_MESSAGE, []);

        if (!empty($flash)) {
            $messages = $flash[$key];
            unset($flash[$key]);
            $this->set(self::FLASH_MESSAGE, $flash);
            return $messages;
        }

        return [];
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION[self::FLASH_MESSAGE][$key]);
    }

    public function removeFlash(string $key): void
    {
        unset($_SESSION[self::FLASH_MESSAGE][$key]);
    }

    public function clearFlash(): void
    {
        unset($_SESSION[self::FLASH_MESSAGE]);
    }
}