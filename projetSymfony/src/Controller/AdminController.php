<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Categorie;
use App\Entity\Magasin;
use App\Repository\ArticleRepository;
use App\Repository\ArticleListeRepository;
use App\Repository\CategorieRepository;
use App\Repository\MagasinRepository;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminController extends AbstractController
{
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/admin', name: 'app_admin')]
    public function index(
        ArticleRepository $articleRepository,
        ArticleListeRepository $articleListeRepository,
        CategorieRepository $categorieRepository,
        MagasinRepository $magasinRepository
    ): Response {
        $articles = $articleRepository->findAll();
        $categories = $categorieRepository->findAll();
        $magasins = $magasinRepository->findAll();

        $statsMagasins = $articleListeRepository->getStatsParMagasin();
        $statsCategories = $articleListeRepository->getRepartitionCategoriesParMagasin();

        $statsParMagasin = [];

        foreach ($statsMagasins as $stat) {
            $magasinId = $stat['magasinId'];

            $statsParMagasin[$magasinId] = [
                'nom' => $stat['magasinNom'],
                'chiffreAffaires' => (float) $stat['chiffreAffaires'],
                'nbArticlesVendus' => (int) $stat['nbArticlesVendus'],
                'categories' => [],
            ];
        }

        foreach ($statsCategories as $stat) {
            $magasinId = $stat['magasinId'];

            if (!isset($statsParMagasin[$magasinId])) {
                $statsParMagasin[$magasinId] = [
                    'nom' => $stat['magasinNom'],
                    'chiffreAffaires' => 0,
                    'nbArticlesVendus' => 0,
                    'categories' => [],
                ];
            }

            $statsParMagasin[$magasinId]['categories'][$stat['categorieNom']] = (float) $stat['montantCategorie'];        }

        return $this->render('admin/index.html.twig', [
            'articles' => $articles,
            'categories' => $categories,
            'magasins' => $magasins,
            'statsParMagasin' => $statsParMagasin,
        ]);
    }
}
