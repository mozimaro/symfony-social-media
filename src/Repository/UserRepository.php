<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function getUserByEmail(string $email): ?User
    {
        try {
            // Find a user by email, or return null if not found
            return $this->findOneBy(['email' => $email]);
        } catch (\Exception $e) {
            throw new \RuntimeException(
                'Failed to fetch user by email: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function existUserByEmail(string $email): bool
    {
        try {
            // Build query to count users with the given email
            $qb = $this->createQueryBuilder('u')
                ->select('COUNT(u.id)')
                ->andWhere('u.email = :email')
                ->setParameter('email', $email);

            $count = (int) $qb->getQuery()->getSingleScalarResult();

            // Return true if a user exists, false otherwise
            return $count > 0;
        } catch (\Exception $e) {
            throw new \RuntimeException(
                'Failed to check if user exists by email: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function getUserById(int $id): ?User
    {
        try {
            // Find a user by ID, or return null if not found
            return $this->find($id);
        } catch (\Exception $e) {
            throw new \RuntimeException(
                'Failed to fetch user by ID: ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

}
