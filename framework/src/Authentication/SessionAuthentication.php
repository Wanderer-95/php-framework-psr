<?php

namespace Wander\Framework\Authentication;

use Wander\Framework\Authentication\Contracts\AuthUserInterface;
use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Authentication\Contracts\UserServiceInterface;
use Wander\Framework\Session\Session;
use Wander\Framework\Session\SessionInterface;

class SessionAuthentication implements SessionAuthInterface
{
    private AuthUserInterface $auth;

    public function __construct(
        private UserServiceInterface $userService,
        private SessionInterface $session,
    )
    {
    }

    public function authenticate(string $email, string $password): bool
    {
        $user = $this->userService->findByEmail($email);

        if (!isset($user)) {
            return false;
        }

        if (password_verify($password, $user->getPassword())) {

            $this->login($user);
            return true;
        }

        return false;
    }

    public function login(AuthUserInterface $user): void
    {
        $this->session->set(Session::AUTH_KEY, $user->getId());

        $this->auth = $user;
    }

    public function getAuthUser(): AuthUserInterface
    {
        return $this->auth;
    }

    public function logout(): void
    {
        $this->session->remove(Session::AUTH_KEY);
    }

    public function check(): bool
    {
        return $this->session->has(Session::AUTH_KEY);
    }
}