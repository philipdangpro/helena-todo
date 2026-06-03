<?php

namespace App\Repository;

use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /* =======================
       CUSTOM QUERIES
    ======================== */

    /**
     * Récupérer les tâches non terminées
     */
    public function findPendingTasks(): array
    {
        //return $this->createQueryBuilder('t')
        //    ->andWhere('t.isDone = :done')
        //    ->setParameter('done', false)
        //    ->orderBy('t.priority', 'DESC')
        //    ->addOrderBy('t.createdAt', 'DESC')
        //    ->getQuery()
        //    ->getResult();
    }

    /**
     * Récupérer les tâches terminées
     */
    public function findCompletedTasks(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.isDone = :done')
            ->setParameter('done', true)
            ->orderBy('t.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Tâches en retard
     */
    public function findOverdueTasks(): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.dueDate < :now')
            ->andWhere('t.isDone = false')
            ->setParameter('now', new \DateTime())
            ->orderBy('t.dueDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
