<?php

namespace App\Repository;

use App\Entity\ArticleListe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArticleListe>
 */
class ArticleListeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticleListe::class);
    }
    public function getStatsParMagasin(): array
    {
        return $this->createQueryBuilder('al')
            ->select('m.id AS magasinId')
            ->addSelect('m.nom AS magasinNom')
            ->addSelect('SUM(al.quantite) AS nbArticlesVendus')
            ->addSelect('SUM(al.quantite * al.prix_unitaire) AS chiffreAffaires')
            ->join('al.magasin', 'm')
            ->where('al.achete = :achete')
            ->setParameter('achete', true)
            ->groupBy('m.id')
            ->orderBy('m.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getRepartitionCategoriesParMagasin(): array
    {
        return $this->createQueryBuilder('al')
            ->select('m.id AS magasinId')
            ->addSelect('m.nom AS magasinNom')
            ->addSelect('c.nom AS categorieNom')
            ->addSelect('SUM(al.quantite * al.prix_unitaire) AS montantCategorie')
            ->join('al.magasin', 'm')
            ->join('al.article', 'a')
            ->join('a.categories', 'c')
            ->where('al.achete = :achete')
            ->setParameter('achete', true)
            ->groupBy('m.id, c.id')
            ->orderBy('m.nom', 'ASC')
            ->addOrderBy('c.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return ArticleListe[] Returns an array of ArticleListe objects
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

    //    public function findOneBySomeField($value): ?ArticleListe
    //    {
    //        return $this->createQueryBuilder('a')
    //            ->andWhere('a.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
