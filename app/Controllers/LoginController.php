<?php

namespace App\Controllers;

use App\Forms\User\RegisterForm;
use App\Services\UserService;
use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Http\RedirectResponse;
use Wander\Framework\Http\Response;

class LoginController extends AbstractController
{
    public function __construct(
        private SessionAuthInterface $sessionAuth,
    )
    {

    }

    public function form(): Response
    {
        return $this->render('loginForm.html.twig');
    }

    public function login(): Response
    {
        $res = $this->sessionAuth->authenticate(
            $this->getRequest()->input('email'),
            $this->getRequest()->input('password')
        );

        if (! $res) {
            $this->getRequest()->getSession()->setFlash('error', 'Неправильный логин или пароль!');

            return new RedirectResponse('/login');
        }

        $this->getRequest()->getSession()->setFlash('success', 'Вы вошли в аккаунт!');

        return new RedirectResponse('/');
    }

    public function logout()
    {
        $this->sessionAuth->logout();

        return new RedirectResponse('/login');
    }
}