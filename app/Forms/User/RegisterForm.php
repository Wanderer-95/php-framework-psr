<?php

namespace App\Forms\User;

use App\Entities\User;
use App\Services\UserService;

class RegisterForm
{
    private ?string $name;
    private string $email;
    private string $password;
    private string $passwordConfirmation;

    public function __construct(
        private UserService $userService
    )
    {

    }

    public function setFields(string $email, string $password, string $passwordConfirmation, ?string $name = null): void
    {
        if ($name === '')
        {
            $name = null;
        }

        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->passwordConfirmation = $passwordConfirmation;
    }

    public function getValidationErrors(): array
    {
        $errors = [];

        if (! empty($this->name) && mb_strlen($this->name) > 50) {
            $errors[] = 'Имя не должно превышать 50 символов!';
        }

        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Неверный формат почты!';
        }

        if (empty($this->password) || strlen($this->password) < 8) {
            $errors[] = 'Длина пароля должна быть равно или больше 8!';
        }

        if ($this->password !== $this->passwordConfirmation) {
            $errors[] = 'Пароли не совпадают!';
        }

        return $errors;
    }

    public function hasValidationErrors(): bool
    {
        return ! empty($this->getValidationErrors());
    }

    public function save(): User
    {
        $user = User::create(
            $this->email,
            password_hash($this->password, PASSWORD_DEFAULT),
            $this->name,
        );

        return $this->userService->store($user);
    }
}