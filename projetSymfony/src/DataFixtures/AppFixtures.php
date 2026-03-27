<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\ArticleListe;
use App\Entity\ArticleMagasin;
use App\Entity\Categorie;
use App\Entity\Listecourses;
use App\Entity\Magasin;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        /*
         * =========================
         * CATEGORIES
         * =========================
         */
        $categoriesData = [
            'fruit' => 'Fruit',
            'legume' => 'Légume',
            'viande' => 'Viande',
            'poisson' => 'Poisson',
            'produit_laitier' => 'Produit laitier',
            'charcuterie' => 'Charcuterie',
            'surgele' => 'Surgelé',
            'epicerie_sucree' => 'Épicerie sucrée',
            'boisson' => 'Boisson',
            'epicerie_salee' => 'Épicerie salée',
            'pain_patisserie' => 'Pain & patisserie',
        ];

        $categories = [];
        foreach ($categoriesData as $key => $nom) {
            $categorie = new Categorie();
            $categorie->setNom($nom);
            $manager->persist($categorie);
            $categories[$key] = $categorie;
        }

        /*
         * =========================
         * MAGASINS
         * =========================
         */
        $magasinsData = [
            'carrefour' => ['nom' => 'Carrefour', 'adresse' => 'Avenue Roger Salengro'],
            'auchan' => ['nom' => 'Auchan', 'adresse' => 'Saint Priest'],
            'lidl' => ['nom' => 'Lidl', 'adresse' => '12 Rue des Fleurs, Lyon'],
            'monoprix' => ['nom' => 'Monoprix', 'adresse' => '5 Avenue du Marché, Paris'],
            'grand_frais' => ['nom' => 'Grand Frais', 'adresse' => '8 Boulevard Vert, Saint-Priest'],
            'biocoop' => ['nom' => 'Biocoop', 'adresse' => '22 Rue du Centre, Marseille'],
            'vival' => ['nom' => 'Vival', 'adresse' => '15 Rue de la République, Lille'],
        ];

        $magasins = [];
        foreach ($magasinsData as $key => $data) {
            $magasin = new Magasin();
            $magasin->setNom($data['nom']);
            $magasin->setAdresse($data['adresse']);
            $manager->persist($magasin);
            $magasins[$key] = $magasin;
        }

        /*
         * =========================
         * ARTICLES
         * =========================
         */
        $articlesData = [
            'fruit_de_la_passion' => [
                'nom' => 'Fruit de la passion',
                'image' => 'images-69c594f8aad7f.jpg',
                'categories' => ['fruit'],
            ],
            'citron_jaune' => [
                'nom' => 'Citron jaune',
                'image' => 'images-2-69c59520a64fd.jpg',
                'categories' => ['fruit'],
            ],
            'kiwi' => [
                'nom' => 'Kiwi',
                'image' => 'images-3-69c595434450e.jpg',
                'categories' => ['fruit'],
            ],
            'orange' => [
                'nom' => 'Orange',
                'image' => 'images-4-69c59560353fa.jpg',
                'categories' => ['fruit'],
            ],
            'courgette' => [
                'nom' => 'Courgette',
                'image' => 'images-5-69c598a3d53f4.jpg',
                'categories' => ['legume'],
            ],
            'poivron' => [
                'nom' => 'Poivron',
                'image' => 'poivron-jaune-69c59908362cc.jpg',
                'categories' => ['legume'],
            ],
            'tomate' => [
                'nom' => 'Tomate',
                'image' => 'images-6-69c599a95d2fa.jpg',
                'categories' => ['legume'],
            ],
            'aubergine' => [
                'nom' => 'Aubergine',
                'image' => 'aliment-aubergine-69c59a199b1f6.jpg',
                'categories' => ['legume'],
            ],
            'filet_de_poulet' => [
                'nom' => 'Filet de poulet',
                'image' => '3270000000047-69c59ae23cbcd.png',
                'categories' => ['viande'],
            ],
            'cote_de_boeuf' => [
                'nom' => 'Côte de boeuf',
                'image' => '914Wx914H-null-69c59b45dcc98.jpg',
                'categories' => ['viande'],
            ],
            'cabillaud' => [
                'nom' => 'Cabillaud',
                'image' => '36356-filets-de-cabillaud-69c59bff8edac.jpg',
                'categories' => ['poisson'],
            ],
            'crevette' => [
                'nom' => 'Crevette',
                'image' => 'temps-de-cuisson-crevettes-roses-et-grises-69c59c3a6219f.jpg',
                'categories' => ['poisson'],
            ],
            'creme_entiere' => [
                'nom' => 'Crème entière',
                'image' => '500x500-69c59d758a7c2.jpg',
                'categories' => ['produit_laitier'],
            ],
            'yaourt' => [
                'nom' => 'Yaourt',
                'image' => '225151-jpg-69c59d6674760.png',
                'categories' => ['produit_laitier'],
            ],
            'chocolat_noir' => [
                'nom' => 'Chocolat noir',
                'image' => 'images-7-69c59de191366.jpg',
                'categories' => ['epicerie_sucree'],
            ],
            'confiture_fraise' => [
                'nom' => 'Confiture fraise',
                'image' => 'confiture-fraises-370g1065724-69c59e78aa29b.jpg',
                'categories' => ['epicerie_sucree'],
            ],
            'cafe' => [
                'nom' => 'Café',
                'image' => 'cafe-100-arabica-250g-les-cafes-de-melodie-69c59ec11c144.jpg',
                'categories' => ['epicerie_sucree'],
            ],
            'coca_cola' => [
                'nom' => 'Coca-cola',
                'image' => 'b6c7763666f3905362a5c48386855e8b-69c5a045c4d24.jpg',
                'categories' => ['boisson'],
            ],
            'capri_sun' => [
                'nom' => 'Capri Sun',
                'image' => 'images-8-69c5a0ed6bc83.jpg',
                'categories' => ['boisson'],
            ],
        ];

        $articles = [];
        foreach ($articlesData as $key => $data) {
            $article = new Article();
            $article->setNom($data['nom']);
            $article->setImage($data['image']);

            foreach ($data['categories'] as $categorieKey) {
                $article->addCategory($categories[$categorieKey]);
            }

            $manager->persist($article);
            $articles[$key] = $article;
        }

        /*
         * =========================
         * USERS
         * =========================
         */
        $usersData = [
            'admin' => [
                'pseudo' => 'Admin',
                'roles' => ['ROLE_ADMIN'],
                'password' => '$2y$13$Wmr5xzBDosFOuK5f16EQ0OfC19AN/B7Y2PKYjjULwKgIp2VAp7GFi',
                'email' => 'minh@ad.fr',
            ],
            'leia' => [
                'pseudo' => 'Leia',
                'roles' => ['ROLE_USER'],
                'password' => '$2y$13$.jmlu5RBJn6s1Bt4I/h.H.cJRUh7wJL.S4FMfYy2SBh39bb9Fm9Cu',
                'email' => 'leia@mail.fr',
            ],
        ];

        $users = [];
        foreach ($usersData as $key => $data) {
            $user = new User();
            $user->setPseudo($data['pseudo']);
            $user->setRoles($data['roles']);
            $user->setPassword($data['password']);
            $user->setEmail($data['email']);

            $manager->persist($user);
            $users[$key] = $user;
        }

        /*
         * =========================
         * LISTES DE COURSES
         * =========================
         */
        $listesData = [
            'liste_sdfgh' => 'sdfgh',
            'liste_ghjk' => 'ghjk',
        ];

        $listes = [];
        foreach ($listesData as $key => $nom) {
            $liste = new Listecourses();
            $liste->setNom($nom);
            $manager->persist($liste);
            $listes[$key] = $liste;
        }

        /*
         * =========================
         * RELATION USER <-> LISTECOURSES
         * =========================
         */
        $users['leia']->addListe($listes['liste_sdfgh']);
        $users['leia']->addListe($listes['liste_ghjk']);

        /*
         * =========================
         * ARTICLE_MAGASIN
         * =========================
         */
        $articleMagasinsData = [
            // Carrefour
            ['article' => 'fruit_de_la_passion', 'magasin' => 'carrefour', 'prix' => 3.5],
            ['article' => 'citron_jaune', 'magasin' => 'carrefour', 'prix' => 1.5],
            ['article' => 'kiwi', 'magasin' => 'carrefour', 'prix' => 2.8],
            ['article' => 'orange', 'magasin' => 'carrefour', 'prix' => 1.9],
            ['article' => 'courgette', 'magasin' => 'carrefour', 'prix' => 2.4],
            ['article' => 'poivron', 'magasin' => 'carrefour', 'prix' => 2.0],
            ['article' => 'tomate', 'magasin' => 'carrefour', 'prix' => 2.6],
            ['article' => 'aubergine', 'magasin' => 'carrefour', 'prix' => 2.1],
            ['article' => 'filet_de_poulet', 'magasin' => 'carrefour', 'prix' => 8.5],
            ['article' => 'cote_de_boeuf', 'magasin' => 'carrefour', 'prix' => 13.0],
            ['article' => 'cabillaud', 'magasin' => 'carrefour', 'prix' => 11.0],
            ['article' => 'crevette', 'magasin' => 'carrefour', 'prix' => 10.5],
            ['article' => 'creme_entiere', 'magasin' => 'carrefour', 'prix' => 2.5],
            ['article' => 'yaourt', 'magasin' => 'carrefour', 'prix' => 1.5],
            ['article' => 'chocolat_noir', 'magasin' => 'carrefour', 'prix' => 3.2],
            ['article' => 'confiture_fraise', 'magasin' => 'carrefour', 'prix' => 4.5],
            ['article' => 'cafe', 'magasin' => 'carrefour', 'prix' => 5.2],
            ['article' => 'coca_cola', 'magasin' => 'carrefour', 'prix' => 2.0],
            ['article' => 'capri_sun', 'magasin' => 'carrefour', 'prix' => 1.8],

            // Auchan
            ['article' => 'fruit_de_la_passion', 'magasin' => 'auchan', 'prix' => 3.6],
            ['article' => 'citron_jaune', 'magasin' => 'auchan', 'prix' => 1.6],
            ['article' => 'kiwi', 'magasin' => 'auchan', 'prix' => 2.9],
            ['article' => 'orange', 'magasin' => 'auchan', 'prix' => 2.0],
            ['article' => 'courgette', 'magasin' => 'auchan', 'prix' => 2.5],
            ['article' => 'poivron', 'magasin' => 'auchan', 'prix' => 2.1],
            ['article' => 'tomate', 'magasin' => 'auchan', 'prix' => 2.7],
            ['article' => 'aubergine', 'magasin' => 'auchan', 'prix' => 2.2],
            ['article' => 'filet_de_poulet', 'magasin' => 'auchan', 'prix' => 8.6],
            ['article' => 'cote_de_boeuf', 'magasin' => 'auchan', 'prix' => 13.5],
            ['article' => 'cabillaud', 'magasin' => 'auchan', 'prix' => 11.5],
            ['article' => 'crevette', 'magasin' => 'auchan', 'prix' => 10.8],
            ['article' => 'creme_entiere', 'magasin' => 'auchan', 'prix' => 2.6],
            ['article' => 'yaourt', 'magasin' => 'auchan', 'prix' => 1.6],
            ['article' => 'chocolat_noir', 'magasin' => 'auchan', 'prix' => 3.3],
            ['article' => 'confiture_fraise', 'magasin' => 'auchan', 'prix' => 4.6],
            ['article' => 'cafe', 'magasin' => 'auchan', 'prix' => 5.4],
            ['article' => 'coca_cola', 'magasin' => 'auchan', 'prix' => 2.1],
            ['article' => 'capri_sun', 'magasin' => 'auchan', 'prix' => 1.9],

            // Lidl
            ['article' => 'fruit_de_la_passion', 'magasin' => 'lidl', 'prix' => 3.4],
            ['article' => 'citron_jaune', 'magasin' => 'lidl', 'prix' => 1.4],
            ['article' => 'kiwi', 'magasin' => 'lidl', 'prix' => 2.7],
            ['article' => 'orange', 'magasin' => 'lidl', 'prix' => 1.8],
            ['article' => 'courgette', 'magasin' => 'lidl', 'prix' => 2.2],
            ['article' => 'poivron', 'magasin' => 'lidl', 'prix' => 1.9],
            ['article' => 'tomate', 'magasin' => 'lidl', 'prix' => 2.4],
            ['article' => 'aubergine', 'magasin' => 'lidl', 'prix' => 2.0],
            ['article' => 'filet_de_poulet', 'magasin' => 'lidl', 'prix' => 8.0],
            ['article' => 'cote_de_boeuf', 'magasin' => 'lidl', 'prix' => 12.5],
            ['article' => 'cabillaud', 'magasin' => 'lidl', 'prix' => 10.8],
            ['article' => 'crevette', 'magasin' => 'lidl', 'prix' => 10.2],
            ['article' => 'creme_entiere', 'magasin' => 'lidl', 'prix' => 2.4],
            ['article' => 'yaourt', 'magasin' => 'lidl', 'prix' => 1.4],
            ['article' => 'chocolat_noir', 'magasin' => 'lidl', 'prix' => 3.0],
            ['article' => 'confiture_fraise', 'magasin' => 'lidl', 'prix' => 4.2],
            ['article' => 'cafe', 'magasin' => 'lidl', 'prix' => 5.0],
            ['article' => 'coca_cola', 'magasin' => 'lidl', 'prix' => 1.9],
            ['article' => 'capri_sun', 'magasin' => 'lidl', 'prix' => 1.7],

            // Monoprix
            ['article' => 'fruit_de_la_passion', 'magasin' => 'monoprix', 'prix' => 3.8],
            ['article' => 'citron_jaune', 'magasin' => 'monoprix', 'prix' => 1.7],
            ['article' => 'kiwi', 'magasin' => 'monoprix', 'prix' => 3.0],
            ['article' => 'orange', 'magasin' => 'monoprix', 'prix' => 2.1],
            ['article' => 'courgette', 'magasin' => 'monoprix', 'prix' => 2.6],
            ['article' => 'poivron', 'magasin' => 'monoprix', 'prix' => 2.2],
            ['article' => 'tomate', 'magasin' => 'monoprix', 'prix' => 2.8],
            ['article' => 'aubergine', 'magasin' => 'monoprix', 'prix' => 2.3],
            ['article' => 'filet_de_poulet', 'magasin' => 'monoprix', 'prix' => 9.0],
            ['article' => 'cote_de_boeuf', 'magasin' => 'monoprix', 'prix' => 14.0],
            ['article' => 'cabillaud', 'magasin' => 'monoprix', 'prix' => 12.0],
            ['article' => 'crevette', 'magasin' => 'monoprix', 'prix' => 11.0],
            ['article' => 'creme_entiere', 'magasin' => 'monoprix', 'prix' => 2.7],
            ['article' => 'yaourt', 'magasin' => 'monoprix', 'prix' => 1.7],
            ['article' => 'chocolat_noir', 'magasin' => 'monoprix', 'prix' => 3.5],
            ['article' => 'confiture_fraise', 'magasin' => 'monoprix', 'prix' => 4.8],
            ['article' => 'cafe', 'magasin' => 'monoprix', 'prix' => 5.6],
            ['article' => 'coca_cola', 'magasin' => 'monoprix', 'prix' => 2.2],
            ['article' => 'capri_sun', 'magasin' => 'monoprix', 'prix' => 2.0],

            // Grand Frais
            ['article' => 'fruit_de_la_passion', 'magasin' => 'grand_frais', 'prix' => 3.9],
            ['article' => 'citron_jaune', 'magasin' => 'grand_frais', 'prix' => 1.8],
            ['article' => 'kiwi', 'magasin' => 'grand_frais', 'prix' => 3.1],
            ['article' => 'orange', 'magasin' => 'grand_frais', 'prix' => 2.2],
            ['article' => 'courgette', 'magasin' => 'grand_frais', 'prix' => 2.7],
            ['article' => 'poivron', 'magasin' => 'grand_frais', 'prix' => 2.3],
            ['article' => 'tomate', 'magasin' => 'grand_frais', 'prix' => 2.9],
            ['article' => 'aubergine', 'magasin' => 'grand_frais', 'prix' => 2.4],
            ['article' => 'filet_de_poulet', 'magasin' => 'grand_frais', 'prix' => 9.2],
            ['article' => 'cote_de_boeuf', 'magasin' => 'grand_frais', 'prix' => 14.5],
            ['article' => 'cabillaud', 'magasin' => 'grand_frais', 'prix' => 12.5],
            ['article' => 'crevette', 'magasin' => 'grand_frais', 'prix' => 11.5],
            ['article' => 'creme_entiere', 'magasin' => 'grand_frais', 'prix' => 2.8],
            ['article' => 'yaourt', 'magasin' => 'grand_frais', 'prix' => 1.8],
            ['article' => 'chocolat_noir', 'magasin' => 'grand_frais', 'prix' => 3.6],
            ['article' => 'confiture_fraise', 'magasin' => 'grand_frais', 'prix' => 5.0],
            ['article' => 'cafe', 'magasin' => 'grand_frais', 'prix' => 5.8],
            ['article' => 'coca_cola', 'magasin' => 'grand_frais', 'prix' => 2.3],
            ['article' => 'capri_sun', 'magasin' => 'grand_frais', 'prix' => 2.1],

            // Biocoop
            ['article' => 'fruit_de_la_passion', 'magasin' => 'biocoop', 'prix' => 4.0],
            ['article' => 'citron_jaune', 'magasin' => 'biocoop', 'prix' => 1.9],
            ['article' => 'kiwi', 'magasin' => 'biocoop', 'prix' => 3.2],
            ['article' => 'orange', 'magasin' => 'biocoop', 'prix' => 2.3],
            ['article' => 'courgette', 'magasin' => 'biocoop', 'prix' => 2.8],
            ['article' => 'poivron', 'magasin' => 'biocoop', 'prix' => 2.4],
            ['article' => 'tomate', 'magasin' => 'biocoop', 'prix' => 3.0],
            ['article' => 'aubergine', 'magasin' => 'biocoop', 'prix' => 2.5],
            ['article' => 'filet_de_poulet', 'magasin' => 'biocoop', 'prix' => 9.5],
            ['article' => 'cote_de_boeuf', 'magasin' => 'biocoop', 'prix' => 15.0],
            ['article' => 'cabillaud', 'magasin' => 'biocoop', 'prix' => 13.0],
            ['article' => 'crevette', 'magasin' => 'biocoop', 'prix' => 12.0],
            ['article' => 'creme_entiere', 'magasin' => 'biocoop', 'prix' => 3.0],
            ['article' => 'yaourt', 'magasin' => 'biocoop', 'prix' => 2.0],
            ['article' => 'chocolat_noir', 'magasin' => 'biocoop', 'prix' => 3.8],
            ['article' => 'confiture_fraise', 'magasin' => 'biocoop', 'prix' => 5.2],
            ['article' => 'cafe', 'magasin' => 'biocoop', 'prix' => 6.0],
            ['article' => 'coca_cola', 'magasin' => 'biocoop', 'prix' => 2.5],
            ['article' => 'capri_sun', 'magasin' => 'biocoop', 'prix' => 2.2],

            // Vival
            ['article' => 'fruit_de_la_passion', 'magasin' => 'vival', 'prix' => 4.1],
            ['article' => 'citron_jaune', 'magasin' => 'vival', 'prix' => 2.0],
            ['article' => 'kiwi', 'magasin' => 'vival', 'prix' => 3.3],
            ['article' => 'orange', 'magasin' => 'vival', 'prix' => 2.4],
            ['article' => 'courgette', 'magasin' => 'vival', 'prix' => 2.9],
            ['article' => 'poivron', 'magasin' => 'vival', 'prix' => 2.5],
            ['article' => 'tomate', 'magasin' => 'vival', 'prix' => 3.1],
            ['article' => 'aubergine', 'magasin' => 'vival', 'prix' => 2.6],
            ['article' => 'filet_de_poulet', 'magasin' => 'vival', 'prix' => 10.0],
            ['article' => 'cote_de_boeuf', 'magasin' => 'vival', 'prix' => 15.5],
            ['article' => 'cabillaud', 'magasin' => 'vival', 'prix' => 13.5],
            ['article' => 'crevette', 'magasin' => 'vival', 'prix' => 12.5],
            ['article' => 'creme_entiere', 'magasin' => 'vival', 'prix' => 3.1],
            ['article' => 'yaourt', 'magasin' => 'vival', 'prix' => 2.1],
            ['article' => 'chocolat_noir', 'magasin' => 'vival', 'prix' => 4.0],
            ['article' => 'confiture_fraise', 'magasin' => 'vival', 'prix' => 5.5],
            ['article' => 'cafe', 'magasin' => 'vival', 'prix' => 6.2],
            ['article' => 'coca_cola', 'magasin' => 'vival', 'prix' => 2.6],
            ['article' => 'capri_sun', 'magasin' => 'vival', 'prix' => 2.3],
        ];

        foreach ($articleMagasinsData as $data) {
            $articleMagasin = new ArticleMagasin();
            $articleMagasin->setArticle($articles[$data['article']]);
            $articleMagasin->setMagasin($magasins[$data['magasin']]);
            $articleMagasin->setPrix($data['prix']);

            $manager->persist($articleMagasin);
        }

        /*
         * =========================
         * ARTICLE_LISTE
         * =========================
         */
        $articleListesData = [
            [
                'article' => 'cafe',
                'liste' => 'liste_sdfgh',
                'quantite' => 1,
                'achete' => true,
                'prix_unitaire' => 5.2,
                'magasin' => null,
            ],
            [
                'article' => 'capri_sun',
                'liste' => 'liste_sdfgh',
                'quantite' => 1,
                'achete' => true,
                'prix_unitaire' => 1.8,
                'magasin' => null,
            ],
            [
                'article' => 'coca_cola',
                'liste' => 'liste_ghjk',
                'quantite' => 2,
                'achete' => false,
                'prix_unitaire' => null,
                'magasin' => null,
            ],
            [
                'article' => 'capri_sun',
                'liste' => 'liste_ghjk',
                'quantite' => 1,
                'achete' => false,
                'prix_unitaire' => null,
                'magasin' => null,
            ],
            [
                'article' => 'chocolat_noir',
                'liste' => 'liste_ghjk',
                'quantite' => 2,
                'achete' => false,
                'prix_unitaire' => null,
                'magasin' => null,
            ],
            [
                'article' => 'tomate',
                'liste' => 'liste_ghjk',
                'quantite' => 1,
                'achete' => false,
                'prix_unitaire' => null,
                'magasin' => null,
            ],
            [
                'article' => 'orange',
                'liste' => 'liste_ghjk',
                'quantite' => 1,
                'achete' => false,
                'prix_unitaire' => null,
                'magasin' => null,
            ],
        ];

        foreach ($articleListesData as $data) {
            $articleListe = new ArticleListe();
            $articleListe->setArticle($articles[$data['article']]);
            $articleListe->setListe($listes[$data['liste']]);
            $articleListe->setQuantite($data['quantite']);
            $articleListe->setAchete($data['achete']);
            $articleListe->setPrixUnitaire($data['prix_unitaire']);

            if ($data['magasin'] !== null) {
                $articleListe->setMagasin($magasins[$data['magasin']]);
            } else {
                $articleListe->setMagasin(null);
            }

            $manager->persist($articleListe);
        }

        $manager->flush();
    }
}
