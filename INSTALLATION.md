# 📦 Guide d'Installation - Biblio-Tech

## Configuration Rapide

### Étape 1 : Préparation de l'environnement

```bash
# Accéder au dossier du projet
cd c:\Users\fedyb\Desktop\laravel\biblio-tech

# Vérifier que PHP est accessible
php -v

# Vérifier que Composer est accessible
composer --version
```

### Étape 2 : Installation des dépendances

```bash
# Installer toutes les dépendances Laravel
composer install
```

### Étape 3 : Configuration de la base de données

La base de données SQLite est configurée par défaut dans le fichier `.env`.

```bash
# Créer le fichier SQLite
type nul > database/database.sqlite
```

### Étape 4 : Clé d'application

```bash
# Générer une clé d'application (si nécessaire)
php artisan key:generate
```

### Étape 5 : Migrations et Seeders

```bash
# Exécuter les migrations pour créer les tables
php artisan migrate

# (Optionnel) Remplir avec des données de test
php artisan db:seed
```

### Étape 6 : Démarrer le serveur

```bash
# Lancer le serveur de développement
php artisan serve
```

L'application sera accessible à : **http://localhost:8000**

---

## Dépannage

### Erreur : "php: command not found"
**Solution** : Ajouter PHP au PATH Windows
1. Trouver le dossier d'installation de PHP
2. Ajouter le chemin aux variables d'environnement Windows

### Erreur : "composer: command not found"
**Solution** : Installer Composer depuis https://getcomposer.org/download/

### Erreur : "SQLSTATE[HY000]"
**Solution** : Vérifier que le fichier `database/database.sqlite` existe
```bash
type nul > database/database.sqlite
```

### Erreur lors de la migration
**Solution** : 
```bash
# Réinitialiser la base de données
php artisan migrate:fresh

# Ou en incluant les seeds
php artisan migrate:fresh --seed
```

---

## Vérification du Fonctionnement

### Tester les Routes Principales

1. **Page d'accueil** : http://localhost:8000/
2. **Livres** : http://localhost:8000/books
3. **Étudiants** : http://localhost:8000/students
4. **Emprunts** : http://localhost:8000/loans

### Tester les Fonctionnalités

#### Ajouter un Livre
- Cliquer sur "📚 Livres" dans la navigation
- Cliquer sur "+ Ajouter un Livre"
- Remplir le formulaire et soumettre

#### Ajouter un Étudiant
- Cliquer sur "👥 Étudiants"
- Cliquer sur "+ Ajouter un Étudiant"
- Remplir le formulaire

#### Créer un Emprunt
- Cliquer sur "📖 Emprunts"
- Cliquer sur "+ Nouvel Emprunt"
- Sélectionner un étudiant et un livre disponible

#### Restituer un Livre
- Aller dans "📖 Emprunts"
- Cliquer sur "Restituer" pour un emprunt en cours
- Le livre devient à nouveau disponible

---

## Structure des Fichiers Importants

```
biblio-tech/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── BookController.php
│   │       ├── StudentController.php
│   │       └── LoanController.php
│   └── Models/
│       ├── Book.php
│       ├── Student.php
│       └── Loan.php
├── database/
│   ├── migrations/
│   │   ├── 2025_12_09_000001_create_books_table.php
│   │   ├── 2025_12_09_000002_create_students_table.php
│   │   └── 2025_12_09_000003_create_loans_table.php
│   ├── seeders/
│   │   └── DatabaseSeeder.php
│   └── database.sqlite
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── books/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   └── edit.blade.php
│   │   ├── students/
│   │   │   ├── index.blade.php
│   │   │   ├── create.blade.php
│   │   │   ├── edit.blade.php
│   │   │   └── show.blade.php
│   │   ├── loans/
│   │   │   ├── index.blade.php
│   │   │   └── create.blade.php
│   │   └── welcome.blade.php
├── routes/
│   └── web.php
├── .env
└── README.md
```

---

## Variables d'Environnement (.env)

Les variables principales sont déjà configurées :

```env
APP_NAME="Biblio-Tech"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=./database/database.sqlite
```

Vous pouvez les modifier selon vos besoins.

---

## Commandes Utiles

```bash
# Lister toutes les routes
php artisan route:list

# Créer une migration manuelle
php artisan make:migration create_table_name

# Créer un contrôleur
php artisan make:controller YourControllerName

# Réinitialiser la base de données
php artisan migrate:refresh

# Réinitialiser avec seeds
php artisan migrate:fresh --seed

# Lancer le tinker (console interactive)
php artisan tinker

# Vider le cache
php artisan cache:clear

# Vider tous les caches
php artisan optimize:clear
```

---

## Support et Documentation

- **Documentation Laravel** : https://laravel.com/docs
- **Documentation Blade** : https://laravel.com/docs/blade
- **Documentation Eloquent** : https://laravel.com/docs/eloquent
- **Bootstrap** : https://getbootstrap.com/docs

---

## Avez-vous besoin d'aide ?

1. Vérifiez que toutes les étapes ci-dessus ont été suivies
2. Assurez-vous que PHP et Composer sont correctement installés
3. Consultez les fichiers de log dans `storage/logs/`
4. Vérifiez que le port 8000 est disponible
