<?php

namespace App\Repository;

use App\Entity\Programme;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Programme>
 */
class ProgrammeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Programme::class);
    }

    public function findByDifficulty(string $difficulty): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.difficulty = :difficulty')
            ->setParameter('difficulty', $difficulty)
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
