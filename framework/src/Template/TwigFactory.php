<?php

namespace Wander\Framework\Template;

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;
use Wander\Framework\Authentication\Contracts\SessionAuthInterface;
use Wander\Framework\Session\SessionInterface;

class TwigFactory
{
    public function __construct(
        private string $viewsPath,
        private SessionInterface $session,
        private SessionAuthInterface $auth
    )
    {
    }

    public function create(): Environment
    {
        $fileSystemLoader = new FilesystemLoader($this->viewsPath);
        $environment = new Environment($fileSystemLoader, ['debug' => true]);
        $environment->addExtension(new DebugExtension());
        $environment->addFunction(new TwigFunction('session', [$this, 'getSession']));
        $environment->addFunction(new TwigFunction('auth', [$this, 'getAuth']));
        return $environment;
    }

    public function getSession(): SessionInterface
    {
        return $this->session;
    }

    public function getAuth(): SessionAuthInterface
    {
        return $this->auth;
    }
}