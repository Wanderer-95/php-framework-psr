<?php

namespace Wander\Framework\Authentication\Contracts;

interface SessionAuthInterface
{
    public function authenticate(string $email, string $password): bool;

    public function login(AuthUserInterface $user): void;

    public function getAuthUser(): AuthUserInterface;

    public function logout(): void;

    public function check(): bool;
}