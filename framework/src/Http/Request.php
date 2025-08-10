<?php

namespace Wander\Framework\Http;

use Wander\Framework\Session\SessionInterface;

readonly class Request
{
    private SessionInterface $session;
    private mixed $routeHandler;
    private mixed $routeArgs;

    public function __construct(
        private array $getParams,
        private array $postData,
        private array $files,
        private array $cookies,
        private array $server,
    ) {}

    public static function createFromGlobals(): static
    {
        return new static($_GET, $_POST, $_FILES, $_COOKIE, $_SERVER);
    }

    public function getPath(): string
    {
        return strtok($_SERVER['REQUEST_URI'], '?');
    }

    public function getMethod(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->postData[$key] ?? $default;
    }

    public function getSession(): SessionInterface
    {
        return $this->session;
    }

    public function setSession(SessionInterface $session): void
    {
        $this->session = $session;
    }

    public function setRouteHandler(array|callable $handler): void
    {
        $this->routeHandler = $handler;
    }

    public function setRouteArgs(array $args): void
    {
        $this->routeArgs = $args;
    }

    public function getRouteHandler(): mixed
    {
        return $this->routeHandler;
    }

    public function getRouteArgs(): mixed
    {
        return $this->routeArgs;
    }
}
