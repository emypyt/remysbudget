<?php

namespace App\Repository;

use App\Entity\ArticleMagasin;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Article;
use App\Entity\Magasin;


/**
 * @extends ServiceEntityRepository<ArticleMagasin>
 */
class ArticleMagasinRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticleMagasin::class);
    }

//    /**
//     * @return ArticleMagasin[] Returns an array of ArticleMagasin objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?ArticleMagasin
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

public function findOneByArticleAndMagasin(Article $article, Magasin $magasin): ?ArticleMagasin
{
    return $this->createQueryBuilder('am')
        ->andWhere('am.article = :article')
        ->andWhere('am.magasin = :magasin')
        ->setParameter('article', $article)
        ->setParameter('magasin', $magasin)
        ->getQuery()
        ->getOneOrNullResult();
}
}
