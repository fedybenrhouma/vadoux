# 🔧 Débogage et Utilitaires - Biblio-Tech

## Commandes Artisan Utiles

### Migrations

```bash
# Exécuter les migrations
php artisan migrate

# Exécuter les migrations avec seeds
php artisan migrate --seed

# Réinitialiser la base de données
php artisan migrate:refresh

# Réinitialiser avec seeds
php artisan migrate:fresh --seed

# Voir l'état des migrations
php artisan migrate:status

# Créer une nouvelle migration
php artisan make:migration create_table_name

# Revenir à la migration précédente
php artisan migrate:rollback

# Revenir à toutes les migrations
php artisan migrate:reset
```

### Seeders

```bash
# Exécuter les seeders
php artisan db:seed

# Exécuter un seeder spécifique
php artisan db:seed --class=DatabaseSeeder

# Combiner migration et seed
php artisan migrate:fresh --seed
```

### Modèles et Contrôleurs

```bash
# Créer un modèle avec migration
php artisan make:model Book --migration

# Créer un contrôleur
php artisan make:controller BookController

# Créer un contrôleur de ressource
php artisan make:controller BookController --resource

# Créer un modèle avec migration et factory
php artisan make:model Book -m -f
```

### Routes et Cache

```bash
# Lister toutes les routes
php artisan route:list

# Lister les routes avec patterns
php artisan route:list --path=books

# Afficher les routes pour un verbe HTTP
php artisan route:list --method=POST

# Vider le cache des routes
php artisan route:cache

# Afficher le cache des routes
php artisan route:clear
```

### Cache et Optimisation

```bash
# Vider tous les caches
php artisan optimize:clear

# Vider le cache des vues
php artisan view:clear

# Vider le cache de configuration
php artisan config:clear

# Vider le cache d'application
php artisan cache:clear

# Vider le cache des routes
php artisan route:clear
```

### Serveur de Développement

```bash
# Démarrer le serveur
php artisan serve

# Démarrer sur un port spécifique
php artisan serve --port=8080

# Démarrer sur une IP spécifique
php artisan serve --host=192.168.1.100

# Démarrer avec optim
php artisan serve --no-cache
```

---

## Artisan Tinker (Shell Interactif)

Tinker est un REPL (Read-Eval-Print Loop) qui permet d'interagir avec l'application.

### Démarrer Tinker

```bash
php artisan tinker
```

### Exemples d'Utilisation

#### Travailler avec Books

```php
// Importer le modèle (automatique)
>>> use App\Models\Book;

// Récupérer tous les livres
>>> Book::all();

// Récupérer un livre par ID
>>> $book = Book::find(1);

// Afficher le titre
>>> $book->title;

// Créer un livre
>>> Book::create([
    'title' => 'Test Book',
    'author' => 'Test Author',
    'genre' => 'Test',
    'publication_year' => 2023
]);

// Chercher un livre par titre
>>> Book::where('title', 'Clean Code')->first();

// Compter les livres
>>> Book::count();

// Récupérer les livres disponibles
>>> Book::where('is_available', true)->get();

// Récupérer les livres indisponibles
>>> Book::where('is_available', false)->get();

// Mettre à jour un livre
>>> $book = Book::find(1);
>>> $book->update(['title' => 'Nouveau Titre']);

// Supprimer un livre
>>> $book->delete();
>>> Book::destroy(1);

// Récupérer les emprunts d'un livre
>>> $book = Book::find(1);
>>> $book->loans;
```

#### Travailler avec Students

```php
>>> use App\Models\Student;

// Récupérer tous les étudiants
>>> Student::all();

// Créer un étudiant
>>> Student::create([
    'name' => 'John Doe',
    'email' => 'john@university.fr'
]);

// Récupérer un étudiant par email
>>> Student::where('email', 'alice@university.fr')->first();

// Compter les étudiants
>>> Student::count();

// Récupérer les emprunts d'un étudiant
>>> $student = Student::find(1);
>>> $student->loans;

// Récupérer les emprunts en cours
>>> $student->loans()->whereNull('return_date')->get();

// Récupérer les emprunts retournés
>>> $student->loans()->whereNotNull('return_date')->get();
```

#### Travailler avec Loans

```php
>>> use App\Models\Loan;

// Récupérer tous les emprunts
>>> Loan::all();

// Créer un emprunt
>>> Loan::create([
    'student_id' => 1,
    'book_id' => 2,
    'loan_date' => now()->toDateString()
]);

// Récupérer les emprunts en cours
>>> Loan::whereNull('return_date')->get();

// Récupérer les emprunts retournés
>>> Loan::whereNotNull('return_date')->get();

// Récupérer un emprunt avec relations
>>> $loan = Loan::with(['student', 'book'])->find(1);

// Accéder au student et au book
>>> $loan->student->name;
>>> $loan->book->title;

// Enregistrer un retour
>>> $loan = Loan::find(1);
>>> $loan->update(['return_date' => now()->toDateString()]);
>>> $loan->book->update(['is_available' => true]);

// Compter les emprunts actifs
>>> Loan::whereNull('return_date')->count();
```

#### Opérations Utiles

```php
// Quitter Tinker
>>> exit

// Obtenir de l'aide
>>> help

// Lister les variables en mémoire
>>> get_defined_vars()

// Tester une route
>>> app('router')->dispatch(app('request'));

// Vérifier la base de données
>>> DB::select('SELECT COUNT(*) FROM books');

// Exécuter une requête SQL brute
>>> DB::insert('INSERT INTO books (...) VALUES (...)');
```

---

## Inspection de la Base de Données

### Vérifier la Structure

```bash
# Avec SQLite (ligne de commande)
sqlite3 database/database.sqlite

# Commandes SQLite
.tables              # Lister les tables
.schema books        # Voir la structure d'une table
.mode column         # Affichage en colonnes
SELECT * FROM books; # Afficher les données

# Quitter
.quit
```

### Requêtes SQL Utiles

```sql
-- Voir tous les livres avec leur statut d'emprunt
SELECT b.*, COUNT(l.id) as borrowed_count
FROM books b
LEFT JOIN loans l ON b.id = l.book_id AND l.return_date IS NULL
GROUP BY b.id;

-- Voir les emprunts en cours
SELECT 
    s.name as student,
    b.title as book,
    l.loan_date,
    CAST((julianday('now') - julianday(l.loan_date)) AS INTEGER) as days_borrowed
FROM loans l
JOIN students s ON l.student_id = s.id
JOIN books b ON l.book_id = b.id
WHERE l.return_date IS NULL
ORDER BY l.loan_date;

-- Voir les statistiques d'un étudiant
SELECT 
    s.name,
    COUNT(CASE WHEN l.return_date IS NULL THEN 1 END) as current_loans,
    COUNT(CASE WHEN l.return_date IS NOT NULL THEN 1 END) as returned_books
FROM students s
LEFT JOIN loans l ON s.id = l.student_id
GROUP BY s.id;

-- Livre le plus emprunté
SELECT 
    b.title,
    COUNT(l.id) as borrow_count
FROM books b
LEFT JOIN loans l ON b.id = l.book_id
GROUP BY b.id
ORDER BY borrow_count DESC
LIMIT 5;
```

---

## Outils de Débogage

### Logging

```php
// Dans le code
Log::info('Message de débogage', ['context' => $variable]);
Log::warning('Attention', ['data' => $data]);
Log::error('Erreur', ['exception' => $e]);

// Voir les logs
tail -f storage/logs/laravel.log
```

### dd() - Dump and Die

```php
// Arrête l'exécution et affiche
dd($variable);

// Dans Blade
@dump($variable)
```

### Debugbar (Optionnel)

```bash
# Installer
composer require barryvdh/laravel-debugbar --dev

# Dans .env
APP_DEBUG=true
```

---

## Variables d'Environnement

### Configuration

```bash
# Voir les variables d'environnement
env

# Modifier .env
APP_DEBUG=true|false
DB_CONNECTION=sqlite
DB_DATABASE=./database/database.sqlite
APP_URL=http://localhost:8000
```

### Tester la Configuration

```bash
# Vérifier la configuration
php artisan config:show

# Vérifier une clé spécifique
php artisan config:show app.env
```

---

## Performance

### Vérifier les Requêtes

```php
// Enable query logging
\Illuminate\Support\Facades\DB::enableQueryLog();

// Votre code
Book::all();

// Voir les requêtes
dd(\Illuminate\Support\Facades\DB::getQueryLog());
```

### Benchmark

```php
$start = microtime(true);

// Votre code
Book::all();

$end = microtime(true);
echo "Temps d'exécution: " . ($end - $start) . "s";
```

---

## Nettoyage et Réinitialisation

### Réinitialiser Complètement

```bash
# Supprimer la base de données
rm database/database.sqlite

# Créer une nouvelle base
touch database/database.sqlite

# Exécuter les migrations
php artisan migrate

# Remplir avec les seeders
php artisan db:seed

# Ou tout en une commande
php artisan migrate:fresh --seed
```

### Supprimer les Caches

```bash
# Tout vider
php artisan optimize:clear

# Ou individuellement
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

---

## Dépannage Courant

### "SQLSTATE[HY000]"

**Problème** : Base de données introuvable

**Solution** :
```bash
touch database/database.sqlite
php artisan migrate
```

### "Class 'App\Models\Book' not found"

**Problème** : Modèle non chargé dans Tinker

**Solution** :
```php
>>> use App\Models\Book;
```

### "Migrations table not found"

**Problème** : Migrations table n'existe pas

**Solution** :
```bash
php artisan migrate:install
php artisan migrate
```

### "500 Internal Server Error"

**Problème** : Erreur serveur

**Solutions** :
```bash
# Vérifier les logs
tail -f storage/logs/laravel.log

# Vider les caches
php artisan optimize:clear

# Vérifier les permissions
chmod -R 775 storage bootstrap/cache
```

---

## Checkliste de Production (Non appliquée ici)

- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] Route caching
- [ ] Config caching
- [ ] Opcode caching (opcache)
- [ ] Database optimization
- [ ] Logs rotation
- [ ] HTTPS/SSL
- [ ] Backup policy
- [ ] Monitoring

---

## Ressources Externes

- [Documentation Laravel](https://laravel.com/docs)
- [Artisan Console](https://laravel.com/docs/artisan)
- [Tinker Documentation](https://github.com/laravel/tinker)
- [SQLite Commands](https://www.sqlite.org/cli.html)
- [Composer](https://getcomposer.org)
