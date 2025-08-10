<?php

namespace App\Controllers;

use App\Entities\Post;
use App\Services\PostService;
use Wander\Framework\Controller\AbstractController;
use Wander\Framework\Http\RedirectResponse;
use Wander\Framework\Http\Response;
use Wander\Framework\Session\SessionInterface;

class PostController extends AbstractController
{
    public function __construct(
        private PostService $service,
        private SessionInterface $session
    )
    {

    }

    public function show(int $id): Response
    {
        $post = $this->service->findOrFail($id);
        return $this->render('show.html.twig', ['post' => $post]);
    }

    public function create(): Response
    {
        return $this->render('post.html.twig');
    }

    public function store()
    {
        $post = Post::create($this->getRequest()->input('title'), $this->getRequest()->input('body'));
        $post = $this->service->save($post);
        $this->getRequest()->getSession()->setFlash('success', 'Пост успешно создан!');
        return new RedirectResponse('posts/' . $post->getId());
    }
}
