# Nia, une intelligence non artificielle

Nia est une fausse IA : aucun modèle n'écrit ses réponses. Ce sont les utilisateurs qui lui apprennent quoi répondre. Si un prompt est inconnu, Nia dit qu'elle ne sait pas et l'utilisateur peut lui enseigner une réponse, qui sera servie aux prochains qui poseront la même question (après validation par un admin).

Stack : Laravel (PHP), Blade, JavaScript (fetch) via Vite, MySQL.

## Prérequis

- PHP 8.3 ou plus, avec les extensions `mbstring`, `xml`, `curl`, `pdo_mysql`
- Composer 2
- Node.js 20 ou plus et npm
- MySQL 8 (ou MariaDB récent)
- Git

## Installation

1. Cloner le dépôt

```bash
git clone <url-du-depot> nia
cd nia
```

2. Installer les dépendances

```bash
composer install
npm install
```

3. Créer le fichier d'environnement et la clé d'application

```bash
cp .env.example .env
php artisan key:generate
```

4. Créer la base de données MySQL

```sql
CREATE DATABASE nia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Renseigner la connexion dans `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nia
DB_USERNAME=root
DB_PASSWORD=
```

6. Créer les tables et charger les données de départ

```bash
php artisan migrate --seed
```

## Lancer le projet en local

Deux terminaux sont nécessaires.

```bash
# Terminal 1 : serveur Laravel
php artisan serve

# Terminal 2 : assets (JS/CSS) avec rechargement à chaud
npm run dev
```

Le site est alors accessible sur http://localhost:8000.

## Compte administrateur

Les réponses doivent être validées par un admin avant d'être servies aux autres utilisateurs. Le seeder crée un compte admin de développement :

- Email : `admin@nia.test`
- Mot de passe : `password`

À changer impérativement hors environnement local.

## Commandes utiles

```bash
php artisan migrate:fresh --seed   # remet la base à zéro
php artisan test                   # lance les tests
npm run build                      # compile les assets pour la production
```

## Déploiement

Hébergement non défini pour l'instant. En production : `composer install --no-dev --optimize-autoloader`, `npm run build`, `php artisan migrate --force`, puis `php artisan config:cache route:cache view:cache`, avec `APP_ENV=production` et `APP_DEBUG=false` dans `.env`.
