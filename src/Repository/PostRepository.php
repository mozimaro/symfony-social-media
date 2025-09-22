<?php

namespace App\Repository;

use App\Entity\Post;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;

class PostRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Post::class);
        $this->entityManager = $entityManager;
    }

    public function createPost(string $title, string $image, string $description, User $user): Post
    {
        try {
            // Create a new Post entity
            $post = new Post();
            $post->setTitle($title);
            $post->setImage($image);
            $post->setDescription($description);
            $post->setUser($user);

            // Persist the entity (prepare it to be saved in the database)
            $this->entityManager->persist($post);

            // Flush changes to the database
            $this->entityManager->flush();

            // Return the newly created post
            return $post;
        } catch (\Exception $error) {
            // If something goes wrong during persist/flush, rethrow as RuntimeException
            throw new \RuntimeException(
                'Failed to create post: ' . $error->getMessage(),
                0,
                $error
            );
        }
    }


    /**
     * Get paginated posts
     *
     * @param int $limit  Number of posts per page (default: 5)
     * @param int $page   Page number (starts from 1)
     *
     * @return Post[]
     *
     * @throws \RuntimeException if fetching posts fails
     */
    public function getPosts(int $limit = 5, int $page = 1): array
    {
        try {
            // Calculate the offset (مثال: page 1 => 0, page 2 => 5, page 3 => 10 ...)
            $offset = ($page - 1) * $limit;

            // Create the query builder
            $queryBuilder = $this->createQueryBuilder('p')
                ->orderBy('p.createdAt', 'DESC') // آخر البوستات الأول
                ->setFirstResult($offset)        // يبدأ من رقم معين
                ->setMaxResults($limit);         // يجيب عدد محدود

            // Execute the query and return the result
            return $queryBuilder->getQuery()->getResult();
        } catch (\Exception $error) {
            throw new \RuntimeException(
                'Failed to fetch posts: ' . $error->getMessage(),
                0,
                $error
            );
        }
    }


}
