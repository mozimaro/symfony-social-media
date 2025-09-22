<?php

namespace App\Repository;

use App\Entity\User;
use App\Type\UserRole;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;

class AuthRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, User::class);
        $this->entityManager = $entityManager;
    }

    /**
 * Register a new user
 *
 * @param string        $email
 * @param string        $password
 * @param string        $username
 * @param UserRole|null $role
 *
 * @return User
 *
 * @throws \RuntimeException if user registration fails
 */
    public function register(string $email, string $password, string $username, ?UserRole $role = null): User
    {
        try {
            // Create a new User entity
            $user = new User();
            $user->setEmail($email);
            $user->setPassword($password);
            $user->setUsername($username);

            // Set role if provided, otherwise default to UserRole::USER
            $user->setRole($role ?? UserRole::USER);

            // Persist user to the database
            $this->entityManager->persist($user);
            $this->entityManager->flush();

            // Return the newly created user
            return $user;
        } catch (\Exception $e) {
            // Rethrow as RuntimeException to indicate failure
            throw new \RuntimeException(
                'Failed to register user: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

}
