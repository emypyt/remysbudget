<?php

namespace App\Repository;

use App\Entity\Listecourses;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Listecourses>
 */
class ListecoursesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Listecourses::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('l')
            ->join('l.users', 'u')
            ->andWhere('u = :user')
            ->setParameter('user', $user)
            ->orderBy('l.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Listecourses[] Returns an array of Listecourses objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('l.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Listecourses
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
