<?php

namespace App\Repository;

use App\Entity\Course;
use Doctrine\ORM\Query;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Course>
 */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Course::class);
    }

   /**
    * @return Course[] Returns an array of Course objects
    */
   public function findByCategory(string $slug): array
   {
       return $this->createQueryBuilder('c')
           ->leftJoin('c.category', 'cat')
           ->andWhere('cat.slug = :slug')
           ->andWhere('c.isPublished = true')
           ->setParameter('slug', $slug)
           ->orderBy('c.createdAt', 'DESC')
           ->getQuery()
           ->getResult();
   }

    public function findForPaginationFilter(): Query
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.category', 'cat')
            ->addSelect('cat')
            ->leftJoin('c.level', 'l')
            ->addSelect('l')
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery();
    }

}
