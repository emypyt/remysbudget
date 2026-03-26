<?php

namespace App\Controller;

use App\Entity\Listecourses;
use App\Entity\ArticleListe;
use App\Form\ListecoursesType;
use App\Repository\ListecoursesRepository;
use App\Repository\ArticleRepository;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MagasinRepository;
use App\Repository\ArticleMagasinRepository;
use App\Repository\UserRepository;

#[Route('/listecourses')]
final class ListecoursesController extends AbstractController
{
    #[Route(name: 'app_listecourses_index', methods: ['GET'])]
    public function index(Request $request, ListecoursesRepository $listecoursesRepository): Response
    {
        $listecoursesAll = $listecoursesRepository->findByUser($this->getUser());

        $totalAchats = 0;
        $totalQuantite = 0;
        $achatPlusCher = null;
        $prixMax = 0;
        $articleMoinsCher = null;
        $prixMin = null;
        $depensesParCategorie = [];

        foreach ($listecoursesAll as $listecourse) {
            foreach ($listecourse->getArticleListes() as $articleListe) {
                if ($articleListe->isAchete() && $articleListe->getPrixUnitaire() !== null) {
                    $quantite = $articleListe->getQuantite();
                    $prix = $articleListe->getPrixUnitaire();
                    $montant = $quantite * $prix;

                    $totalAchats += $montant;
                    $totalQuantite += $quantite;

                    if ($prix > $prixMax) {
                        $prixMax = $prix;
                        $achatPlusCher = $articleListe;
                    }

                    if ($prixMin === null || $prix < $prixMin) {
                        $prixMin = $prix;
                        $articleMoinsCher = $articleListe;
                    }

                    foreach ($articleListe->getArticle()->getCategories() as $categorie) {
                        $nomCategorie = $categorie->getNom();

                        if (!isset($depensesParCategorie[$nomCategorie])) {
                            $depensesParCategorie[$nomCategorie] = 0;
                        }

                        $depensesParCategorie[$nomCategorie] += $montant;
                    }
                }
            }
        }

        $moyennePrix = $totalQuantite > 0 ? $totalAchats / $totalQuantite : 0;

        array_unshift($listecoursesAll, null);

        $page = max(1, $request->query->getInt('page', 1));
        $parPage = 3;

        $totalListes = count($listecoursesAll);
        $totalPages = max(1, (int) ceil($totalListes / $parPage));
        $page = min($page, $totalPages);

        $offset = ($page - 1) * $parPage;
        $listecourses = array_slice($listecoursesAll, $offset, $parPage);

        return $this->render('listecourses/index.html.twig', [
            'listecourses' => $listecourses,
            'totalAchats' => $totalAchats,
            'achatPlusCher' => $achatPlusCher,
            'prixMax' => $prixMax,
            'articleMoinsCher' => $articleMoinsCher,
            'prixMin' => $prixMin,
            'moyennePrix' => $moyennePrix,
            'categoriesChart' => array_keys($depensesParCategorie),
            'montantsChart' => array_values($depensesParCategorie),
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/new', name: 'app_listecourses_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $listecourse = new Listecourses();
        $nom = $request->request->get('nom');

        if ($nom) {
            $listecourse->setNom($nom);
            $listecourse->addUser($this->getUser());

            $entityManager->persist($listecourse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_listecourses_edit', [
            'id' => $listecourse->getId()
        ]);
    }

    #[Route('/{id}', name: 'app_listecourses_show', methods: ['GET'])]
    public function show(Listecourses $listecourse): Response
    {
        return $this->render('listecourses/show.html.twig', [
            'listecourse' => $listecourse,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_listecourses_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Listecourses $listecourse,
        CategorieRepository $categorieRepository,
        ArticleRepository $articleRepository,
        MagasinRepository $magasinRepository,
        ArticleMagasinRepository $articleMagasinRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $message = $request->query->get('message');
        $form = $this->createForm(ListecoursesType::class, $listecourse);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_listecourses_index', [], Response::HTTP_SEE_OTHER);
        }

        $categorieId = $request->query->get('categorie');
        $magasinId = $request->query->get('magasin');

        //pour faire le lien avec la table article_categorie
        $qb = $articleRepository->createQueryBuilder('a');
        if ($categorieId) { //si une catégorie est sélectionnée, on filtre les articles en fonction de cette catégorie
            $qb->join('a.categories', 'c') // 'categories' = propriété ManyToMany dans Article
                ->andWhere('c.id = :catId')
                ->setParameter('catId', $categorieId);
        }

        $articles = $qb->getQuery()->getResult();

        //on recupere les articles deja dans la liste
        $articlesDansLaListe = $listecourse->getArticleListes()->map(function (ArticleListe $al) {
            return $al->getArticle()->getId();
        })->toArray();

        //on recupere les articles pas encore dans la liste
        $queryBuilder = $articleRepository->createQueryBuilder('produit')->orderBy('produit.id', 'DESC')->setMaxResults(5);
        if(!empty($articlesDansLaListe)) {
            $queryBuilder->andWhere('produit.id NOT IN (:ids)')->setParameter('ids', $articlesDansLaListe);
        }

        $ArticlesRecommandes = $queryBuilder->orderBy('produit.id', 'DESC')->setMaxResults(5)->getQuery()->getResult();

        
        $categories = $categorieRepository->findAll();
        $magasins = $magasinRepository->findAll();

        $prixArticles = [];
        $magasinSelectionne = null;

        if ($magasinId) {
            $magasinSelectionne = $magasinRepository->find($magasinId);

            if ($magasinSelectionne) {
                foreach ($articles as $article) {
                    $articleMagasin = $articleMagasinRepository->findOneByArticleAndMagasin($article, $magasinSelectionne);

                    $prixArticles[$article->getId()] = $articleMagasin ? $articleMagasin->getPrix() : null;
                }
            }
        }

        return $this->render('listecourses/edit.html.twig', [
            'listecourse' => $listecourse,
            'form' => $form->createView(),
            'articles' => $articles,
            'ArticlesRecommandes' => $ArticlesRecommandes,
            'categories' => $categories,
            'CategorieSelectionnee' => $categorieId,
            'magasins' => $magasins,
            'magasinSelectionne' => $magasinSelectionne,
            'prixArticles' => $prixArticles,
            'message' => $message,
        ]);
    }

    #[Route('/{id}', name: 'app_listecourses_delete', methods: ['POST'])]
    public function delete(Request $request, Listecourses $listecourse, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $listecourse->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($listecourse);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_listecourses_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{listeId}/add/{articleId}', name: 'app_listecourses_add_article')]
    public function addArticle(Request $request, int $listeId, int $articleId, ArticleRepository $articleRepository, ListecoursesRepository $listecoursesRepository, EntityManagerInterface $entityManager): Response
    {
        $message = $request->query->get('message');
        $liste = $listecoursesRepository->find($listeId);
        $article = $articleRepository->find($articleId);

        $articleListe = $entityManager->getRepository(ArticleListe::class)
            ->findOneBy([
                'article' => $article,
                'liste' => $liste
            ]);

        if ($articleListe) {
            // article deja dans la liste
            $articleListe->setQuantite($articleListe->getQuantite() + 1);
        } else {
            // pas encore dans la liste
            $articleListe = new ArticleListe();
            $articleListe->setListe($liste);
            $articleListe->setArticle($article);
            $articleListe->setQuantite(1);
            $articleListe->setAchete(false);

            $entityManager->persist($articleListe);
        }

        $entityManager->flush();


        return $this->redirectToRoute('app_listecourses_edit', [
            'id' => $listeId
        ]);
    }

    #[Route('/article-liste/{id}/quantite', name: 'app_article_liste_update_quantite', methods: ['POST'])]
    public function updateQuantite(Request $request, ArticleListe $articleListe, EntityManagerInterface $em): Response
    {
        $quantite = $request->request->get('quantite');

        $articleListe->setQuantite((int)$quantite);
        $em->flush();

        return $this->redirect($request->headers->get('referer'));
    }


    #[Route('/{id}/partager', name: 'app_listecourses_partager', methods: ['GET', 'POST'])]
    public function partager(
        Request $request,
        Listecourses $listecourse,
        EntityManagerInterface $entityManager,
        UserRepository $userRepository
    ): Response {
        if (!$listecourse->getUsers()->contains($this->getUser())) {
            throw $this->createAccessDeniedException();
        }

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $user = $userRepository->findOneBy(['email' => $email]);

            if (!$user) {
                return $this->render('listecourses/partager.html.twig', [
                    'listecourse' => $listecourse,
                    'error' => 'Utilisateur introuvable.'
                ]);
            } else {
                $listecourse->addUser($user);
                $entityManager->flush();

                return $this->redirectToRoute('app_listecourses_edit', [
                    'id' => $listecourse->getId(),
                    'message' => 'success'
                ]);
            }
        }

        return $this->render('listecourses/partager.html.twig', [
            'listecourse' => $listecourse,
        ]);
    }

    #[Route('/article-liste/{id}/toggle', name: 'app_article_liste_toggle', methods: ['POST'])]
    public function toggle(
        Request $request,
        ArticleListe $articleListe,
        EntityManagerInterface $em,
        MagasinRepository $magasinRepository
    ): Response {
        $articleListe->setAchete(!$articleListe->isAchete());
        $magasinId = $request->request->get('magasin');
        $prix = $request->request->get('prix');

        if ($articleListe->isAchete()) {
            if ($prix !== null && $magasinId !== null) {
                $magasin = $magasinRepository->find($magasinId);

                if (!$magasin) {
                    $this->addFlash('error', 'Magasin introuvable.');
                    return $this->redirectToRoute('app_listecourses_edit', [
                        'id' => $articleListe->getListe()->getId(),
                        'magasin' => $magasinId
                    ]);
                }

                $articleListe->setPrixUnitaire((float) $prix);
                $articleListe->setMagasin($magasin);
            } else {
                $this->addFlash('error', 'Veuillez sélectionner un magasin avant d\'acheter.');
                return $this->redirectToRoute('app_listecourses_edit', [
                    'id' => $articleListe->getListe()->getId(),
                    'magasin' => $magasinId
                ]);
            }
        } else {
            $articleListe->setPrixUnitaire(null);
            $articleListe->setMagasin(null);
        }

        $em->flush();

        return $this->redirectToRoute('app_listecourses_edit', [
            'id' => $articleListe->getListe()->getId(),
            'magasin' => $magasinId
        ]);
    }

    #[Route('/article-liste/{id}/delete', name: 'app_article_liste_delete', methods: ['POST'])]
    public function deleteArticleListe(Request $request, ArticleListe $articleListe, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete' . $articleListe->getId(), $request->request->get('_token'))) {
            $em->remove($articleListe);
            $em->flush();
        }

        return $this->redirectToRoute('app_listecourses_edit', [
            'id' => $articleListe->getListe()->getId(),
        ]);
    }
}
