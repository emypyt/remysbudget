# projetsymfony

## Rémy's budget
Ce projet est une liste de courses permettant à un utilisateur de prévoir ses achats en fonction de ses magasins préférés.

## Description
Ce blog propose une interface où chaque utilisateur peut :
* créer un compte personnel grâce à une adresse mail et un mot de passe,
* modifier les informations de son profil (adresse mail, mot de passe, pseudo),
* créer une liste de courses,
* ajouter des articles (et leur quantité) à la liste depuis les recommandations ou la liste des articles,
* comparer les prix des articles en fonction du magasin pour pouvoir choisir le magasin le plus avantageux,
* partager la liste à d'autres utilisateurs,
* voir les statistiques des achats (totalité des sommes dépensées, moyenne du coût par article, article le plus cher et le moins cher et répartition des dépenses par type d’article)

Il existe un compte administrateur qui permet :
* d'ajouter, de modifier et de supprimer des articles, des catégories et des magasins
* de voir des statistiques (chiffre d'affaires par magasin, nom de magasin/catégories/produits/articles vendus)

## Installation
### 0. Vérification du matériel requis
Ce projet nécessite l'installation de Composer (que vous pouvez télécharger [ici](https://getcomposer.org/download/)), de Node.js (que vous pouvez télécharger [ici](https://nodejs.org/en/download)), de la version 8.4.x (ou supérieure) de PHP et un serveur web (WAMP/MAMP)

### 1.    Cloner le projet
Se rendre dans **C:\wamp64\www** puis
taper : ```git clone https://forge.univ-lyon1.fr/p2401210/projetsymfony.git```

### 2.    Installer les dépendances avec Composer
Toujours dans ce même terminal, taper :

```cd projetsymfony/projetsymfony```

puis

```composer install```

### 3.    Créer la base de données
Dans le fichier **projetsymfony/projetsymfony/.env** modifier cette ligne
```
DATABASE_URL="mysql://root:password@127.0.0.1:3306/projetsymfony?serverVersion=8.0&charset=utf8mb4"
```
en remplaçant **root** par votre nom d'utilisateur phpMyAdmin et **password** par votre mot de passe.

Dans le terminal ouvert plus tôt, taper :

```php bin/console doctrine:database:create```

### 4.    Exécuter les migrations pour créer les tables
Toujour dans le terminal, tapez :

si fixture bundle n'est pas installé
```composer require doctrine/doctrine-fixtures-bundle --dev``` 


```php bin/console doctrine:migrations:migrate```

puis répondez **yes** à la question posée.

Enfin, ajoutez les éléments en base de données grâce à la commande 

```php bin/console doctrine:fixtures:load```

puis répondez **yes** à la question posée.

### 5.    Lancer un serveur local
Lancez votre serveur (WAMP/MAMP)

Créer un virtualhost pour faciliter l'utilisation du projet (WAMP) :
* Cliquez sur l’icône Wamp dans la barre des tâches
* Allez dans **Outils → Ajouter un VirtualHost**
* Dans "nom du VirtualHost" entrez **liste2courses.local**
* Dans "chemin" entrez **c:/wamp64/www/projetsymfony/projetsymfony/public**
* Validez puis redémarrez tous les services Wamp

Le virtualhost sera automatiquement configuré et accessible via cette adresse.

### 6.    Se rendre sur le site
Sur un navigateur, se rendre à l'adresse : _http://liste2courses.local_

## Utilisation
### Si vous êtes un utilisateur :
* connectez-vous ou créez un compte
* rentrez un nom pour votre liste puis appuyez sur **Ajouter une liste**
* en parcourant la liste des articles déjà créés, cliquez sur un article qui vous intéresse pour l'acheter
* sélectionnez la quantité que vous souhaitez
* choisissez un magasin pour voir le prix
* partagez votre liste à votre entourage
* une fois dans le magasin, cliquez sur **acheter l'article** pour actualiser vos statistiques
* une fois les courses terminées, accédez aux statistiques de vos achats pour vous rendre compte que l'inflation ne s'arrête jamais

### Si vous êtes un administrateur :
* connectez-vous (avec *minh@ad.fr* comme adresse mail et *Mdp123!* comme mot de passe)
* cliquez sur l'onglet **Articles** pour modifier un article (image, catégorie ou nom), ajouter ou supprimer un article, ou encore gérer le prix d'un article en fonction du magasin.
* cliquez sur l'onglet **Catégories** pour modifier une catégorie, ajouter ou supprimer une catégorie.
* cliquez sur l'onglet **Magasins** pour modifier un magasin (adresse ou nom), ajouter ou supprimer un magasin.


## Auteurs
Emy PAYET, Leia QUILICHINI, Sébastien TREMILLON, G4S4

