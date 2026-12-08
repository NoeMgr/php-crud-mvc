# PhP CRUD MVC

Application web PHP/MySQL de gestion d'un catalogue cinématographique en architecture **MVC procédurale**, incluant l'authentification par sessions PHP et un panier stocké en cookie.

---

## Configuration locale par défaut

L'application fonctionne par défaut sur la configuration locale **UwAmp** suivante (tout en restant compatible avec d'autres environnements LAMP/WAMP/MAMP) :

- **Serveur web** : Apache
- **Base de données** : MySQL `5.7.11` (encodage `utf8mb4`, collation `utf8mb4_unicode_ci` compatible MySQL 5.7 et MySQL 8)
- **PHP** : PHP `7.0` (module Apache) / PHP `8.5` (CLI)

---

## Installation et mise en route

### 1. Récupérer le projet

Cloner le dépôt GitHub `php-crud-mcv` :

```bash
git clone https://github.com/NoeMgr/php-crud-mcv.git
```

### 2. Configurer les variables d'environnement

Copier le fichier modèle `.env.example` vers `.env` à la racine du projet, puis adapter les paramètres de connexion MySQL :

```ini
DB_HOST=localhost
DB_NAME=dbname
DB_USER=root
DB_PASSWORD=root
```

> [!NOTE]
> Les scripts SQL fournis (`001_create_tables_dbname.sql` et `001_seed_dbname.sql`) créent et ciblent par défaut la base nommée `dbname`. Si vous modifiez le nom de la base, pensez à l'adapter dans `.env` (`DB_NAME`), dans les deux scripts SQL (`CREATE DATABASE` / `USE`), ainsi que dans la valeur de repli de `config/db.php` (`$dbname = $env['DB_NAME'] ?? 'dbname';`).

### 3. Créer la base de données et les tables

Exécuter le script de migration depuis la racine du projet (en CLI ou directement via le navigateur) :

```bash
php database/migrate.php
```

Ce script exécute `database/migrations/001_create_tables_dbname.sql` via `database/run_sql.php` pour créer la base `dbname` et ses **9 tables**.

### 4. Peupler la base avec les données de test

Exécuter le script de peuplement :

```bash
php database/seed.php
```

Ce script exécute `database/seeders/001_seed_dbname.sql` pour réinitialiser et remplir les 9 tables avec des films, catégories, personnes, rôles, tags, participations et comptes utilisateurs de test.

### 5. Lancer l'application

Démarrer Apache et MySQL dans UwAmp, puis ouvrir l'URL du projet dans un navigateur (point d'entrée : `index.php`).

---

## Comptes de test

Le seeder crée deux comptes avec mots de passe hachés via `password_hash()` :

| Identifiant | Mot de passe | Rôle (`roles.name`) | Droits |
|-------------|--------------|---------------------|--------|
| `admin` | `admin` | `admin` | Lecture + Création / Modification / Suppression sur tous les modules, gestion des utilisateurs, accès au panier |
| `user` | `user` | `user` | Lecture publique du catalogue et accès au panier |

---

## Architecture du projet

```text
.
├── config/
│   ├── db.php              # Lecture du .env (parse_ini_file) et connexion PDO ($connexion)
│   └── session.php         # Démarrage de session et exposition des variables ($is_logged_in, $is_admin...)
├── controllers/            # Contrôleurs légers (2 include : modèle puis vue)
│   ├── auth/               # LoginController, RegisterController, LogoutController
│   ├── cart/               # AddCartController, ReadCartController, UpdateCartController, DeleteCartController
│   ├── category/           # CRUD Catégories
│   ├── person/             # CRUD Personnes
│   ├── product/            # CRUD Films + association tags et participants
│   ├── role/               # CRUD Rôles cinéma
│   ├── tag/                # CRUD Tags
│   └── user/               # CRUD Utilisateurs (admin uniquement)
├── database/
│   ├── migrations/
│   │   └── 001_create_tables_dbname.sql
│   ├── seeders/
│   │   └── 001_seed_dbname.sql
│   ├── migrate.php         # Lanceur de migration
│   ├── seed.php            # Lanceur de peuplement
│   └── run_sql.php         # Moteur d'exécution SQL partagé
├── models/                 # Logique métier et requêtes PDO préparées
├── views/
│   ├── nav.php             # Barre de navigation dynamique selon l'état de session et le rôle
│   └── ...                 # Vues HTML associées à chaque module
├── style/
│   └── style.css           # Feuille de style unique centralisée
├── index.php               # Page d'accueil et tableau de bord des modules
├── .env.example            # Modèle de configuration d'environnement
└── .gitignore              # Exclusions Git (/docs/, .env, /*.md sauf README.md, IDE/OS)
```

---

## Modules et base de données

### Modèle de données (9 tables SQL)

| Niveau | Table | Rôle |
|--------|-------|------|
| 1 - Indépendantes | `categorie` | Catégories de films (`id_categ`, `nom_categ`) |
| 1 - Indépendantes | `personne` | Personnalités du cinéma (`id_pers`, `nom_pers`, `prenom_pers`) |
| 1 - Indépendantes | `role` | Métiers du cinéma (`id_role`, `nom_role`) |
| 1 - Indépendantes | `tag` | Tags thématiques (`id_tag`, `nom_tag`) |
| 1 - Indépendantes | `roles` | Rôles applicatifs (`admin`, `user`) |
| 2 - Principales | `produit` | Films liés à `categorie` (`fk_categ`) |
| 2 - Principales | `users` | Comptes utilisateurs liés à `roles` (`role_id`) |
| 3 - Associations | `ass_prod_tag` | Liaison N-N `produit` ↔ `tag` (`ON DELETE CASCADE ON UPDATE CASCADE`) |
| 3 - Associations | `participation` | Liaison ternaire `produit` ↔ `role` ↔ `personne` (`ON DELETE CASCADE ON UPDATE CASCADE`) |

### Fonctionnement des modules clés

- **CRUD métier (`product`, `category`, `person`, `role`, `tag`)** :
  - Consultation ouverte à tous en lecture.
  - Création, modification et suppression réservées au rôle `admin` (`$is_admin`), avec double contrôle dans le modèle et la vue.
  - Le module `product` gère également l'affectation de tags multiples via `ass_prod_tag` et des participants par rôle via `participation`.
- **Authentification & Utilisateurs (`auth`, `user`)** :
  - Inscription (`RegisterController`), connexion (`LoginController` avec `session_regenerate_id(true)` et `password_verify()`), déconnexion (`LogoutController`).
  - L'inscription attribue par défaut le rôle `user`.
  - Le module `user` est strictement réservé à `$is_admin` et empêche l'auto-suppression du compte connecté.
- **Panier par cookie (`cart`)** :
  - Accessible uniquement aux utilisateurs connectés (`$is_logged_in`).
  - Stocké en JSON dans le cookie temporaire `cart` (`expires = 0`, supprimé à la déconnexion).
  - Aucune requête SQL lors de l'ajout, la modification ou la suppression (`AddCartController`, `UpdateCartController`, `DeleteCartController`) ; la base n'est interrogée qu'à l'affichage (`ReadCartController`).

---

## Sécurité et conventions techniques

- **Protection contre les injections SQL (PDO)** :
  - Requêtes paramétrées avec `prepare()` et `bindParam()` (avec `PDO::PARAM_INT` pour les identifiants entiers) et transtypage `(int)` sur les paramètres `$_GET` et `lastInsertId()`.
- **Protection contre les failles XSS** :
  - Échappement systématique des données affichées dans les vues HTML via `htmlspecialchars()`.
- **Hachage des mots de passe** :
  - Hachage avec sel aléatoire natif via `password_hash($password, PASSWORD_DEFAULT)` à l'inscription/création et vérification via `password_verify()` à la connexion.
- **Sessions et contrôle d'accès** :
  - Régénération de l'identifiant de session à la connexion (`session_regenerate_id(true)`) et destruction complète à la déconnexion (`$_SESSION = []`, `session_destroy()`, expiration du cookie `cart`).
  - Double contrôle d'accès côté serveur (modèles) et côté affichage (vues) via `$is_logged_in` et `$is_admin`.
  - Protection anti-auto-suppression empêchant un administrateur de supprimer son propre compte (`$id === $session_user_id` dans `delete_user_model.php`).
- **Validation des entrées et isolation des secrets** :
  - Nettoyage et contrôle des saisies (`trim()`, longueur minimale de mot de passe, cast `(int)` + déduplication sur `tags[]` et `participations[]`, validation `is_array()` du JSON du cookie panier).
  - Identifiants BDD isolés dans `.env` (chargés par `parse_ini_file()` et exclus du suivi Git via `.gitignore`).
- **Compatibilité PHP 7.0** : syntaxe procédurale et appels `setcookie()` à paramètres positionnels.
