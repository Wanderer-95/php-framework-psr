<?php

namespace App\Services;

use App\Entities\Post;
use Doctrine\DBAL\Connection;
use Wander\Framework\Db\Event\EntityService;
use Wander\Framework\Http\Exceptions\NotFoundException;

class PostService
{
    public function __construct(
        private EntityService $service
    )
    {
    }

    public function save(Post $post): Post
    {
        $queryBuilder = $this->service->getConnection()->createQueryBuilder();

        $queryBuilder->insert('posts')
            ->values([
                'title' => ':title',
                'body' => ':body',
            ])->setParameters(['title' => $post->getTitle(), 'body' => $post->getBody()])
            ->executeQuery();

        $id = $this->service->save($post);

        $post->setId($id);

        return $post;
    }

    public function find(int $id): ?Post
    {
        $queryBuilder = $this->service->getConnection()->createQueryBuilder();

        $result = $queryBuilder
            ->select('*')
            ->from('posts')
            ->where('id = :id')
            ->setParameter('id', $id)
            ->executeQuery();

        $post = $result->fetchAssociative();

        if (!$post) {
            return null;
        }

        return Post::create(
            $post['title'],
            $post['body'],
            $post['id'],
            new \DateTimeImmutable($post['created_at'])
        );
    }

    public function findOrFail(int $id): Post
    {
        $post = $this->find($id);

        if (is_null($post)) {
            throw new NotFoundException("Post $id not found");
        }

        return $post;
    }
}