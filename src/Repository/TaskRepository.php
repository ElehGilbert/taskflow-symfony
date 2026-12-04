<?php
declare(strict_types=1);
namespace App\Repository;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


/** @extends ServiceEntityRepository<Task> */
final class TaskRepository extends ServiceEntityRepository
{
        public function __construct(ManagerRegistry $registry)
        {
        parent::__construct($registry, Task::class);
        }


        
/** @return list<Task> */
public function pageFor(User $owner, int $page, int $limit): array
{
    return $this->createQueryBuilder('t')
        ->andWhere('t.owner = :owner')
        ->setParameter('owner', $owner)
        ->orderBy('t.id', 'DESC')
        ->setFirstResult(($page- 1) * $limit)
        ->setMaxResults($limit)
        ->getQuery()
        ->getResult();
    }
}