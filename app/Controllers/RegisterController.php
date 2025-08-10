<?php

namespace App\Controllers;

use App\Forms\User\RegisterForm;
use App\Services\UserService;
use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Http\RedirectResponse;
use Wander\Framework\Http\Response;

class RegisterController extends AbstractController
{
    public function __construct(
        private UserService $userService,
        private SessionAuthInterface $auth
    )
    {

    }

    public function form(): Response
    {
        return $this->render('registerForm.html.twig');
    }

    public function register()
    {
        $form = new RegisterForm($this->userService);

        $form->setFields(
            $this->getRequest()->input('email'),
            $this->getRequest()->input('password'),
            $this->getRequest()->input('passwordConfirmation'),
            $this->getRequest()->input('name'),
        );

        if ($form->hasValidationErrors()) {
            foreach ($form->getValidationErrors() as $error) {
                $this->getRequest()->getSession()->setFlash('error', $error);
            }
            return new RedirectResponse('/register');
        }

        $user = $form->save();

        $this->auth->login($user);

        $this->getRequest()->getSession()->setFlash('success', 'Пользователь успешно зарегистрирован!');

        return new RedirectResponse('/register');
    }
}