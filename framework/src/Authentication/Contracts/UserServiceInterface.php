<?php

namespace Wander\Framework\Authentication\Contracts;

interface UserServiceInterface
{
    public function findByEmail(string $email): ?AuthUserInterface;
}