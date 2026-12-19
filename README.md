# Gestion des formations

## 1. Présentation du projet

Gestion des formations est une application web développée avec le framework Laravel. Elle permet de gérer les formations d'un établissement ou d'un centre de formation à travers une interface simple et intuitive.

L'application permet d'effectuer les opérations essentielles de gestion des formations : ajout, consultation, modification, suppression et recherche.

## 2. Fonctionnalités

- Afficher la liste des formations.
- Ajouter une nouvelle formation.
- Consulter les détails d'une formation.
- Modifier les informations d'une formation.
- Supprimer une formation avec confirmation.
- Rechercher une formation par son nom.
- Afficher les résultats avec une pagination.
- Valider les données saisies avant leur enregistrement.
- Afficher des messages de confirmation après les opérations.

## 3. Technologies utilisées

- **PHP 8.5** : langage de programmation.
- **Laravel** : framework PHP.
- **MySQL / MariaDB** : système de gestion de base de données.
- **Blade** : moteur de templates de Laravel.
- **Bootstrap 5** : framework CSS pour l'interface utilisateur.
- **HTML et CSS** : structure et mise en forme des pages.
- **Git et GitHub** : gestion et hébergement du code source.

## 4. Structure du projet

```text
gestion-formations/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── FormationController.php
│   └── Models/
│       └── Formation.php
│
├── database/
│   └── migrations/
│       └── create_formations_table.php
│
├── resources/
│   └── views/
│       ├── formations/
│       │   ├── _form.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       └── layouts/
│           └── app.blade.php
│
├── routes/
│   └── web.php
│
├── .env.example
├── artisan
├── composer.json
└── README.md
```

## 5. Installation et configuration

### Prérequis

Avant d'installer le projet, il faut disposer de :

- PHP
- Composer
- MySQL ou MariaDB
- XAMPP (pour gérer le serveur de base de données)

### Étape 1 : Récupérer le projet

Cloner le dépôt :

```bash
git clone https://github.com/fatemaezzahra/gestion-formations.git
```

Accéder au dossier du projet :

```bash
cd gestion-formations
```

### Étape 2 : Installer les dépendances

```bash
composer install
```

### Étape 3 : Configurer l'environnement

Créer le fichier `.env` à partir du fichier `.env.example` :

```bash
cp .env.example .env
```

Générer la clé de l'application :

```bash
php artisan key:generate
```

### Étape 4 : Configurer la base de données

Démarrer MySQL depuis XAMPP, puis créer une base de données nommée :

```text
gestion_formations
```

Configurer ensuite les informations de connexion dans le fichier `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_formations
DB_USERNAME=root
DB_PASSWORD=
```

_Remarque : ces paramètres correspondent à une configuration locale XAMPP avec l'utilisateur root et sans mot de passe. Ils doivent être adaptés si votre configuration est différente._

### Étape 5 : Exécuter les migrations

```bash
php artisan migrate
```

Cette commande permet de créer les tables nécessaires dans la base de données.

### Étape 6 : Lancer l'application

Démarrer le serveur Laravel :

```bash
php artisan serve
```

Ouvrir ensuite le navigateur à l'adresse suivante :

http://127.0.0.1:8000

## 6. Conclusion

Ce projet permet de mettre en pratique les principales fonctionnalités de Laravel, notamment les routes, les contrôleurs, les modèles, les migrations, les vues Blade et les opérations CRUD.

Il constitue une application de gestion simple permettant de faciliter le suivi des formations.

---

**Projet réalisé dans le cadre d'un travail pratique de développement web avec Laravel.**
