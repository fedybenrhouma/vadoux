# 🔗 Ressources Utiles - Biblio-Tech

## Documentation Officielle

### Laravel
- [Laravel Documentation](https://laravel.com/docs)
- [Artisan Console](https://laravel.com/docs/artisan)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Migrations](https://laravel.com/docs/migrations)
- [Controllers](https://laravel.com/docs/controllers)
- [Routing](https://laravel.com/docs/routing)
- [Blade Templates](https://laravel.com/docs/blade)
- [Validation](https://laravel.com/docs/validation)

### Framework CSS
- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.0/)
- [Bootstrap Components](https://getbootstrap.com/docs/5.0/components/)
- [Bootstrap Utilities](https://getbootstrap.com/docs/5.0/utilities/)

### Base de Données
- [SQLite Official](https://www.sqlite.org/)
- [SQLite Command Line](https://www.sqlite.org/cli.html)
- [SQLite Browser GUI](https://sqlitebrowser.org/)

---

## Outils Recommandés

### Environnement de Développement
- **Visual Studio Code** : https://code.visualstudio.com/
- **PHP Extensions for VS Code** :
  - PHP Intelephense
  - Laravel Artisan
  - Laravel Blade Snippets
  - Thunder Client (REST API testing)

### Base de Données
- **SQLite Browser** : https://sqlitebrowser.org/
- **DBeaver** : https://dbeaver.io/
- **Adminer** : https://www.adminer.org/

### Versionning
- **Git** : https://git-scm.com/
- **GitHub** : https://github.com/

### Déploiement
- **Laravel Forge** : https://forge.laravel.com/
- **Heroku** : https://www.heroku.com/
- **DigitalOcean** : https://www.digitalocean.com/
- **AWS** : https://aws.amazon.com/

---

## Commandes Git Rapides

```bash
# Initialiser un repo
git init
git config user.name "Votre Nom"
git config user.email "email@example.com"

# Ajouter et committer
git add .
git commit -m "Initial commit: Biblio-Tech v1.0"

# Créer une branche
git branch develop
git checkout develop

# Pousser vers GitHub
git remote add origin https://github.com/username/biblio-tech.git
git branch -M main
git push -u origin main
```

---

## Tutoriels Recommandés

### Débutants
1. **Laravel From Scratch** - Laracasts (gratuit)
2. **PHP for Beginners** - Codecourse
3. **Bootstrap Essentials** - Bootstrap Docs

### Intermédiaire
1. **Advanced Laravel** - Laracasts
2. **Database Design** - Pluralsight
3. **REST API Design** - Udemy

### Avancé
1. **Domain-Driven Design in Laravel** - Spatie
2. **Testing Laravel** - Laravel Docs
3. **Package Development** - Laracasts

---

## Plugins VS Code Utiles

```json
{
  "extensions": [
    "felixbecker.php-intellisense",
    "bmewburn.vscode-intelephense-client",
    "onecentlin.laravel-blade",
    "onecentlin.laravel-extension-pack",
    "ryannaddy.laravel-artisan",
    "bradlc.vscode-tailwindcss",
    "rangav.vscode-thunder-client",
    "eamodio.gitlens",
    "ms-vscode.vscode-github-issues-prs"
  ]
}
```

---

## Conventions de Codage

### PHP (PSR-12)
- Classes : PascalCase (e.g., `BookController`)
- Méthodes/Variables : camelCase (e.g., `isAvailable`)
- Constantes : UPPER_SNAKE_CASE (e.g., `MAX_ATTEMPTS`)
- 4 espaces pour indentation

### Base de Données
- Tables : snake_case au pluriel (e.g., `books`, `students`, `loans`)
- Colonnes : snake_case (e.g., `is_available`, `publication_year`)
- Clés : `id` ou `{table}_id` pour FK

### Blade
- Variables : `{{ $variable }}`
- Conditions : `@if`, `@foreach`, `@forelse`
- Directives : `@csrf`, `@method`, `@yield`

---

## Raccourcis Artisan Fréquents

```bash
# Migrations
php artisan make:migration create_table_name
php artisan migrate
php artisan migrate:rollback
php artisan migrate:refresh

# Modèles
php artisan make:model ModelName
php artisan make:model ModelName -m  # avec migration
php artisan make:model ModelName -mf # avec factory

# Contrôleurs
php artisan make:controller ControllerName
php artisan make:controller ControllerName -r # resource

# Seeders
php artisan make:seeder SeederName
php artisan db:seed

# Tinker
php artisan tinker
```

---

## Snippets Blade Utiles

### Formulaire de Base
```blade
<form action="{{ route('resource.store') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" 
               id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    <button type="submit" class="btn btn-primary">Soumettre</button>
</form>
```

### Tableau avec Pagination
```blade
<table class="table">
    @foreach($items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->email }}</td>
        </tr>
    @endforeach
</table>
{{ $items->links() }}
```

### Messages Flash
```blade
@if ($message = Session::get('success'))
    <div class="alert alert-success">{{ $message }}</div>
@endif
```

---

## Requêtes Eloquent Courantes

```php
// Récupérer
$user = User::find(1);
$user = User::where('email', 'test@example.com')->first();
$users = User::all();
$users = User::paginate(10);

// Créer
$user = User::create(['name' => 'John', 'email' => 'john@example.com']);

// Mettre à jour
$user->update(['name' => 'Jane']);
User::where('id', 1)->update(['name' => 'Jane']);

// Supprimer
$user->delete();
User::destroy(1);
User::where('status', 'inactive')->delete();

// Relations
$posts = $user->posts;
$comments = $post->comments()->where('status', 'approved')->get();
```

---

## Déploiement Simple

### Sur Heroku
```bash
# Créer une app
heroku create biblio-tech

# Variables d'environnement
heroku config:set APP_KEY=$(php artisan key:generate --show)

# Déployer
git push heroku main

# Migrer la BD
heroku run php artisan migrate
```

### Sur DigitalOcean
1. Créer un Droplet (Ubuntu 20.04)
2. Installer PHP, Composer, Nginx
3. Cloner le repo Git
4. Exécuter les migrations
5. Configurer Nginx

---

## Performance et Optimisation

### Requêtes Optimisées
```php
// Mauvais : N+1 query
foreach ($students as $student) {
    echo $student->loans->count();  // Une requête par student
}

// Bon : Eager loading
$students = Student::with('loans')->get();
foreach ($students as $student) {
    echo $student->loans->count();  // Seulement 2 requêtes
}
```

### Caching
```php
// Cacher le résultat
$books = Cache::remember('books', now()->addHours(24), function () {
    return Book::all();
});
```

### Indexing (Base de Données)
```php
// Migration avec index
$table->string('email')->unique()->index();
$table->foreign('user_id')->references('id')->on('users');
```

---

## Tests Automatisés (Bonus)

```php
// test/Feature/BookTest.php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Book;

class BookTest extends TestCase
{
    public function test_can_create_book()
    {
        $response = $this->post('/books', [
            'title' => 'Test Book',
            'author' => 'Test Author',
            'genre' => 'Test',
            'publication_year' => 2023
        ]);
        
        $response->assertRedirect('/books');
        $this->assertDatabaseHas('books', ['title' => 'Test Book']);
    }
}
```

Exécuter les tests :
```bash
php artisan test
```

---

## Security Best Practices

1. **Validation** : Toujours valider les données
2. **CSRF** : Utiliser `@csrf` dans les formulaires
3. **XSS** : Échapper les variables avec `{{ }}`
4. **SQL Injection** : Utiliser Eloquent ou paramètres liés
5. **Authentication** : `auth()->check()`, `auth()->user()`
6. **Authorization** : Gate et Policy
7. **Rate Limiting** : Limiter les requêtes
8. **HTTPS** : Forcer en production

---

## Ressources Communautaires

- **Laravel.io** : https://laravel.io/
- **Laracasts** : https://laracasts.com/
- **Laravel News** : https://laravel-news.com/
- **Spatie Blog** : https://spatie.be/blog
- **Dev.to Laravel** : https://dev.to/t/laravel
- **Reddit r/laravel** : https://reddit.com/r/laravel

---

## Support et Aide

### Déboguer
```bash
# Voir les logs
tail -f storage/logs/laravel.log

# DD (Dump and Die)
dd($variable);

# Logging
Log::info('Message', ['context' => $variable]);
```

### Tests Manuels
- Utiliser [TESTING.md](TESTING.md)
- Thunder Client pour API
- Devtools du navigateur

### Documentation
- Voir [DEBUGGING.md](DEBUGGING.md) pour commandes Artisan
- Consulter [MODELS.md](MODELS.md) pour relations
- Lire [STRUCTURE.md](STRUCTURE.md) pour architecture

---

## Liens Utiles Spécifiques au Projet

- **GitHub Repo** : (À créer)
- **Live Demo** : (À déployer)
- **Project Board** : (À configurer)
- **Issues Tracker** : (À utiliser)

---

## Version et Mises à Jour

- **Laravel Version** : 11.x
- **PHP Version** : 8.1+
- **Bootstrap Version** : 5.3.0
- **Last Updated** : Décembre 9, 2025

---

**Besoin d'aide ?** Consultez les fichiers de documentation du projet ou les ressources ci-dessus.
