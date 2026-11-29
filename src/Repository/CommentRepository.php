<?php

namespace App\Repository;

use App\Entity\Comment;
use Doctrine\ORM\Query;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Comment>
 */
class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    public function findForPaginationFilter(): Query
    {
        return $this->createQueryBuilder('cm')
            ->leftJoin('cm.course', 'c')
            ->addSelect('c')
            ->leftJoin('cm.user', 'u')
            ->addSelect('u')
            ->orderBy('cm.createdAt', 'DESC')
            ->getQuery();
    }
}
