<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\ArticleMagasin;
use App\Repository\MagasinRepository;
use App\Repository\ArticleMagasinRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleMagasinController extends AbstractController
{
    #[Route('/article/{id}/prix', name: 'app_article_prix_edit', methods: ['GET', 'POST'])]
    public function editPrix(
        Request $request,
        Article $article,
        MagasinRepository $magasinRepository,
        ArticleMagasinRepository $articleMagasinRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $magasins = $magasinRepository->findAll();

        if ($request->isMethod('POST')) {
            $magasinId = $request->request->get('magasin');
            $prix = $request->request->get('prix');

            $magasin = $magasinRepository->find($magasinId);

            if ($magasin && $prix !== null) {

                // on cherche si la relation existe déjà
                $articleMagasin = $articleMagasinRepository->findOneBy([
                    'article' => $article,
                    'magasin' => $magasin,
                ]);

                // sinon on la crée
                if (!$articleMagasin) {
                    $articleMagasin = new ArticleMagasin();
                    $articleMagasin->setArticle($article);
                    $articleMagasin->setMagasin($magasin);
                }

                // on met à jour le prix
                $articleMagasin->setPrix((float) $prix);

                $entityManager->persist($articleMagasin);
                $entityManager->flush();

                $this->addFlash('success', 'Prix enregistré !');

                return $this->redirectToRoute('app_article_prix_edit', [
                    'id' => $article->getId()
                ]);
            }
        }

        return $this->render('article_magasin/edit_prix.html.twig', [
            'article' => $article,
            'magasins' => $magasins,
        ]);
    }
}
