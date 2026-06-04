# AntiqueWeb — L'Antique

> **Projet BTS SIO — option SLAM**
> Application web de vente en ligne de cafés de spécialité, développée en PHP/MySQL selon une architecture MVC.

---

## Table des matières

1. [Présentation du projet](#1-présentation-du-projet)
2. [Contexte professionnel](#2-contexte-professionnel)
3. [Cahier des charges](#3-cahier-des-charges)
4. [Technologies utilisées](#4-technologies-utilisées)
5. [Architecture applicative (MVC)](#5-architecture-applicative-mvc)
6. [Structure des fichiers](#6-structure-des-fichiers)
7. [Modèle de données](#7-modèle-de-données)
8. [Routage et URLs propres](#8-routage-et-urls-propres)
9. [Fonctionnalités](#9-fonctionnalités)
10. [Sécurité](#10-sécurité)
11. [Installation locale](#11-installation-locale)
12. [Déploiement en production](#12-déploiement-en-production)
13. [Comptes de test](#13-comptes-de-test)
14. [Compétences BTS SIO mobilisées](#14-compétences-bts-sio-mobilisées)

---

## 1. Présentation du projet

**AntiqueWeb** est le site marchand fictif de la torréfaction « L'Antique », spécialisée dans les cafés d'origine et les mélanges signature. L'application permet à des **clients** de consulter un catalogue, de constituer un panier et de passer commande, et à des **employés** de gérer le catalogue produits ainsi que de consulter un tableau de bord statistique.

L'application est développée **sans framework**, en PHP natif, afin de démontrer la maîtrise des fondamentaux du langage et de l'architecture MVC.

---

## 2. Contexte professionnel

| Élément | Description |
|---|---|
| **Entreprise (fictive)** | Torréfaction « L'Antique » |
| **Besoin métier** | Disposer d'une vitrine en ligne pour vendre les cafés et suivre les commandes |
| **Utilisateurs cibles** | Clients particuliers et employés de la torréfaction |
| **Type de projet** | Application web full-stack |
| **Durée de développement** | Projet personnel BTS SIO |

---

## 3. Cahier des charges

### Fonctionnalités côté client
- Consulter le catalogue des cafés et filtrer par catégorie
- Créer un compte et se connecter
- Ajouter des produits au panier (panier persistant en base)
- Modifier les quantités ou retirer un article du panier
- Valider une commande à partir du panier
- Consulter l'historique de ses commandes et le détail d'une commande

### Fonctionnalités côté employé
- Toutes les fonctionnalités client
- Ajouter, modifier, supprimer un produit du catalogue
- Accéder à un tableau de bord (chiffre d'affaires, nombre de commandes, top 5 des produits vendus)
- Consulter l'ensemble des commandes passées par tous les clients

### Contraintes techniques
- Aucun framework (apprentissage des fondamentaux)
- URLs propres (sans `.php` ni `?id=`)
- Connexion à la base via PDO avec requêtes préparées
- Mots de passe stockés en clair **interdits** : utilisation de `password_hash()`/`password_verify()`
- Compatibilité PHP 8.0+

---

## 4. Technologies utilisées

| Couche | Technologie |
|---|---|
| **Langage serveur** | PHP 8.0+ (procédural + POO) |
| **Base de données** | MySQL 8 / MariaDB |
| **Accès BDD** | PDO + requêtes préparées |
| **Frontend** | HTML5, CSS3 (un seul fichier `style.css`) |
| **Serveur de développement** | Apache (XAMPP/LAMPP) avec `mod_rewrite` |
| **Hébergement production** | alwaysdata.net |
| **Versionnement** | Git / GitHub |

Aucune dépendance externe (pas de Composer, pas de bibliothèque JavaScript).

---

## 5. Architecture applicative (MVC)

Le projet suit le patron **Modèle–Vue–Contrôleur** :

```
┌────────────────┐
│  Navigateur    │
└───────┬────────┘
        │  Requête HTTP
        ▼
┌──────────────────────────────┐
│  .htaccess (mod_rewrite)     │  ── réécrit toute URL vers index.php
└───────┬──────────────────────┘
        ▼
┌──────────────────────────────┐
│  index.php (routeur)         │  ── analyse la route, appelle le bon Controller
└───────┬──────────────────────┘
        ▼
┌──────────────────┐      ┌─────────────────┐
│   Controller     │ ───► │     Model       │  ── requêtes PDO préparées
│ (logique métier) │      │ (User, Product, │
└────────┬─────────┘      │  Cart, Order)   │
         │                └────────┬────────┘
         │                         ▼
         │                  ┌──────────────┐
         │                  │ Base MySQL   │
         │                  └──────────────┘
         ▼
┌──────────────────┐
│      View        │  ── HTML généré, inséré dans layout.php
└──────────────────┘
```

- **Modèles** (`/models`) : classes statiques encapsulant les requêtes SQL.
- **Vues** (`/views`) : fichiers PHP contenant uniquement le HTML + affichage des variables.
- **Contrôleurs** (`/controllers`) : reçoivent la requête, valident les entrées, appellent les modèles, choisissent la vue à afficher.
- **Layout** (`/views/layout.php`) : gabarit commun (en-tête, navigation, pied de page, messages flash). Les vues sont injectées dans la variable `$content`.

---

## 6. Structure des fichiers

```
AntiqueWeb/
├── .htaccess                  # Réécriture d'URL vers index.php
├── index.php                  # Point d'entrée + routeur
├── README.md
│
├── config/
│   ├── database.php           # Connexion PDO (constantes DB_HOST, DB_USER, ...)
│   ├── database.sql           # Script de création des tables
│   └── seed.sql               # Jeu de données de démonstration
│
├── controllers/
│   ├── HomeController.php         # Accueil + produits mis en avant
│   ├── AuthController.php         # Connexion / inscription / déconnexion
│   ├── ProductController.php      # CRUD produits (catalogue + gestion employé)
│   ├── CartController.php         # Panier (ajouter, modifier, retirer)
│   ├── OrderController.php        # Commandes (validation, historique, détail)
│   └── DashboardController.php    # Tableau de bord employé
│
├── models/
│   ├── User.php               # findByEmail, findById, create
│   ├── Product.php            # getAll, getById, getByCategory, create, update, delete
│   ├── Cart.php               # getByUser, add, updateQuantity, remove, clear
│   └── Order.php              # create, getByUser, getAll, getById, getStats
│
├── views/
│   ├── layout.php             # Gabarit principal
│   ├── accueil.php
│   ├── catalogue.php
│   ├── connexion.php
│   ├── inscription.php
│   ├── panier.php
│   ├── commande-valider.php
│   ├── commandes.php
│   ├── commande-detail.php
│   ├── produit-ajouter.php
│   ├── produit-modifier.php
│   └── dashboard.php
│
└── public/
    ├── css/style.css          # Feuille de styles unique
    └── images/                # Visuels produits
```

---

## 7. Modèle de données

### Schéma logique

5 tables liées par des clés étrangères. Les suppressions en cascade sont définies pour les paniers et commandes utilisateur.

```
┌──────────┐       ┌─────────────┐       ┌──────────┐
│  users   │──┬───►│ cart_items  │◄──────│ products │
│──────────│  │    │─────────────│       │──────────│
│ id (PK)  │  │    │ id (PK)     │       │ id (PK)  │
│ email    │  │    │ user_id FK  │       │ name     │
│ password │  │    │ product_id  │       │ price    │
│ role     │  │    │ quantity    │       │ stock    │
└──────────┘  │    └─────────────┘       │ category │
              │                          └─────┬────┘
              │                                │
              │    ┌─────────┐                 │
              └───►│ orders  │                 │
                   │─────────│                 │
                   │ id (PK) │                 │
                   │ user_id │                 │
                   │ total   │                 │
                   │ status  │                 │
                   └────┬────┘                 │
                        │                      │
                        ▼                      │
                  ┌──────────────┐             │
                  │ order_items  │◄────────────┘
                  │──────────────│
                  │ id (PK)      │
                  │ order_id FK  │
                  │ product_id   │
                  │ quantity     │
                  │ unit_price   │
                  └──────────────┘
```

### Description des tables

| Table | Rôle | Champs clés |
|---|---|---|
| `users` | Comptes utilisateurs | `id`, `email` (unique), `password` (hashé), `first_name`, `last_name`, `role` (`client` \| `employe`) |
| `products` | Catalogue de cafés | `id`, `name`, `description`, `price`, `stock`, `image`, `category` |
| `cart_items` | Lignes de panier persistant | `id`, `user_id`, `product_id`, `quantity` |
| `orders` | Commandes validées | `id`, `user_id`, `total`, `status` (`en_attente`, `validee`, `expediee`, `annulee`) |
| `order_items` | Détail des produits commandés | `id`, `order_id`, `product_id`, `quantity`, `unit_price` (prix au moment de l'achat) |

> Le prix unitaire est figé dans `order_items.unit_price` au moment de la commande : un changement de prix ultérieur n'affecte pas les commandes passées (historique fidèle).

---

## 8. Routage et URLs propres

Toutes les URLs sont réécrites vers `index.php` par `.htaccess`, sauf les fichiers et dossiers réellement présents (CSS, images).

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

Le routeur (`index.php`) analyse la route demandée via un `switch` :

| URL | Méthode | Action |
|---|---|---|
| `/` | GET | Page d'accueil (4 produits récents) |
| `/catalogue` | GET | Liste des produits (filtre `?category=`) |
| `/connexion` | GET/POST | Formulaire de connexion |
| `/inscription` | GET/POST | Formulaire d'inscription |
| `/deconnexion` | GET | Déconnexion |
| `/panier` | GET | Affichage du panier |
| `/panier/ajouter` | POST | Ajouter au panier |
| `/panier/modifier` | POST | Modifier la quantité |
| `/panier/supprimer` | POST | Retirer un article |
| `/commande/valider` | GET | Page de confirmation |
| `/commande/confirmer` | POST | Validation de la commande |
| `/commandes` | GET | Historique du client |
| `/commande/{id}` | GET | Détail d'une commande |
| `/produit/ajouter` | GET/POST | Ajout produit (**employé**) |
| `/produit/modifier/{id}` | GET | Édition produit (**employé**) |
| `/produit/modifier` | POST | Sauvegarde produit (**employé**) |
| `/produit/supprimer` | POST | Suppression produit (**employé**) |
| `/dashboard` | GET | Statistiques de vente (**employé**) |

La constante `BASE` est détectée automatiquement, ce qui permet de déployer l'application dans un sous-dossier (`/AntiqueWeb`) ou à la racine du domaine sans modifier le code.

---

## 9. Fonctionnalités

### 9.1 Espace public
- **Accueil** : présentation et 4 derniers cafés ajoutés
- **Catalogue** : tous les produits, filtrables par catégorie
- **Inscription / Connexion** : création de compte et identification

### 9.2 Espace client (connecté)
- **Panier persistant** : enregistré en base, retrouvé d'une session à l'autre
- **Validation de commande** : récapitulatif, confirmation, mise à jour automatique du stock
- **Historique des commandes** : liste + détail ligne par ligne

### 9.3 Espace employé
- **Gestion du catalogue** : création, modification, suppression de produits
- **Tableau de bord** :
  - Chiffre d'affaires total (commandes non annulées)
  - Nombre total de commandes
  - Top 5 des produits les plus vendus (quantité et revenus)
  - Vue d'ensemble de toutes les commandes clients

### 9.4 Messages flash
Un système de messages temporaires (`$_SESSION['flash']`) affiche les confirmations et erreurs après chaque action (ajout au panier, erreur de saisie, validation de commande…). Le message est supprimé dès qu'il est affiché.

---

## 10. Sécurité

| Risque | Mesure mise en œuvre |
|---|---|
| **Injection SQL** | Toutes les requêtes utilisent PDO avec des **requêtes préparées** et des paramètres nommés. `PDO::ATTR_EMULATE_PREPARES = false` pour des préparations natives côté MySQL. |
| **Stockage des mots de passe** | Hashage via `password_hash($mdp, PASSWORD_DEFAULT)` (bcrypt). Vérification via `password_verify()`. Aucun mot de passe n'est stocké en clair. |
| **XSS (Cross-Site Scripting)** | Échappement systématique des sorties via `htmlspecialchars()` dans les vues. |
| **Contrôle d'accès** | Helpers globaux `isLoggedIn()` et `isEmployee()`. Chaque contrôleur sensible appelle `requireLogin()` ou `requireEmployee()` en début d'action. |
| **Erreurs PDO** | En production, le détail de l'exception n'est pas affiché : il est journalisé via `error_log()` et un message générique est renvoyé à l'utilisateur. |
| **Listing de répertoires** | Désactivé via `Options -Indexes` dans `.htaccess`. |
| **Sessions** | `session_start()` au début de chaque requête. Destruction complète à la déconnexion (`$_SESSION = []` + `session_destroy()`). |
| **Validation des entrées** | Validation des champs (format email, longueur du mot de passe, prix > 0, etc.) avant insertion en base. |

---

## 11. Installation locale

### Prérequis
- PHP **8.0 ou supérieur**
- MySQL ou MariaDB
- Apache avec `mod_rewrite` activé (XAMPP, LAMPP, WAMP, MAMP…)

### Étapes

1. **Cloner le dépôt** dans le dossier web :
   ```bash
   git clone <url-du-depot> /opt/lampp/htdocs/AntiqueWeb
   ```

2. **Créer la base et les tables** :
   ```bash
   mysql -u root -p < config/database.sql
   ```

3. **Charger les données de démonstration** (optionnel) :
   ```bash
   mysql -u root -p < config/seed.sql
   ```

4. **Configurer la connexion** dans `config/database.php` :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'antique_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. **Démarrer le serveur** (exemple LAMPP) :
   ```bash
   sudo /opt/lampp/lampp start
   ```

6. **Accéder à l'application** :
   <http://localhost/AntiqueWeb/>

---

## 12. Déploiement en production

L'application est hébergée sur **alwaysdata.net**, qui fournit un environnement PHP + MySQL + Apache prêt à l'emploi.

Étapes type de déploiement :
1. Créer une base MySQL via l'interface alwaysdata
2. Importer `config/database.sql` puis `config/seed.sql`
3. Mettre à jour les constantes `DB_*` dans `config/database.php`
4. Uploader le dépôt via FTP/SSH dans le dossier `www/`
5. Vérifier que `mod_rewrite` est actif (par défaut chez alwaysdata)

> **Important** : ne jamais commiter de mot de passe de production. Dans un projet réel, ces valeurs seraient externalisées (variables d'environnement). Ici, pour faciliter l'évaluation par le jury, les identifiants de test sont volontairement laissés dans `config/database.php`.

---

## 13. Comptes de test

Le script `seed.sql` crée trois comptes. Le mot de passe est le même pour tous : `password123`.

| Email | Rôle | Usage |
|---|---|---|
| `employe@antique.fr` | employé | Accès au dashboard et à la gestion du catalogue |
| `client1@antique.fr` | client | Compte avec une commande validée |
| `client2@antique.fr` | client | Compte avec une commande en attente |

---

## 14. Compétences BTS SIO mobilisées

Référentiel **BTS SIO option SLAM** (Solutions Logicielles et Applications Métiers).

### Bloc 1 — Support et mise à disposition de services informatiques
- **Mettre à disposition des utilisateurs un service informatique** : déploiement de l'application sur un hébergement mutualisé.
- **Traiter des demandes** : gestion des erreurs utilisateur (formulaires, panier vide, stock insuffisant) via des messages flash.

### Bloc 2 — Conception et développement d'applications
- **Concevoir et développer une application** : architecture MVC, séparation des responsabilités.
- **Concevoir et développer une base de données** : 5 tables relationnelles, clés étrangères, contraintes d'intégrité.
- **Assurer la maintenance corrective ou évolutive d'une application** : code structuré et commenté permettant l'ajout de fonctionnalités.
- **Gérer les données** : opérations CRUD complètes via PDO.

### Bloc 3 — Cybersécurité (transverse)
- **Protéger les données à caractère personnel** : hashage des mots de passe, sessions sécurisées.
- **Préserver l'identité numérique** : contrôle d'accès par rôle.
- **Sécuriser les équipements et les usages** : protection contre XSS et injections SQL.

### Notions techniques démontrées
- POO en PHP (classes, méthodes statiques, typage strict des paramètres et retours)
- PDO et requêtes préparées
- Routage manuel et URL rewriting Apache
- Sessions PHP
- Conception relationnelle (MCD/MLD, jointures, agrégations SQL)
- Hashage cryptographique des mots de passe
- Séparation logique/présentation (MVC)

---

*Document rédigé dans le cadre de la soutenance du BTS SIO.*

*Lien vers le site : https://antiqueweb.alwaysdata.net/*