<?php

namespace App\Repository;

use App\Entity\News;
use Doctrine\ORM\Query;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<News>
 */
class NewsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, News::class);
    }

    public function findPublishedForPagination(): Query
    {
        return $this->createQueryBuilder('n')
            ->where('n.isPublished = true')
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery();
    }

    public function findForPaginationFilter(): Query
    {
        return $this->createQueryBuilder('n')
            ->orderBy('n.createdAt', 'DESC')
            ->getQuery();
    }
}
