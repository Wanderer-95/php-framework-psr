<?php

namespace App\Controllers;

use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Http\Response;

class HomeController extends AbstractController
{
    public function index(): Response
    {
        return $this->render('home.html.twig', ['name' => 'Alexey']);
    }
}
