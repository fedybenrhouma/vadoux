# 📚 Documentation des Modèles - Biblio-Tech

## Vue d'ensemble des Modèles

L'application utilise trois modèles principaux interconnectés via des relations Eloquent.

---

## 1. Modèle `Book` (Livre)

### Localisation
`app/Models/Book.php`

### Attributs
| Attribut | Type | Description |
|----------|------|-------------|
| `id` | BigInteger | Identifiant unique (Clé primaire) |
| `title` | String | Titre du livre |
| `author` | String | Nom de l'auteur |
| `genre` | String | Catégorie/Genre du livre |
| `publication_year` | Integer | Année de publication |
| `is_available` | Boolean | État de disponibilité (true = disponible, false = emprunté) |
| `created_at` | Timestamp | Date de création de l'enregistrement |
| `updated_at` | Timestamp | Date de dernière modification |

### Relations
```php
// Récupérer tous les emprunts associés à ce livre
$book->loans(); // Retourne une collection de loans
```

### Exemple d'Utilisation
```php
// Créer un livre
$book = Book::create([
    'title' => 'Clean Code',
    'author' => 'Robert Martin',
    'genre' => 'Informatique',
    'publication_year' => 2008,
]);

// Récupérer un livre
$book = Book::find(1);

// Vérifier la disponibilité
if ($book->is_available) {
    echo "Ce livre est disponible";
}

// Marquer comme non disponible
$book->update(['is_available' => false]);

// Récupérer tous les emprunts du livre
$loans = $book->loans;

// Supprimer un livre
$book->delete();
```

---

## 2. Modèle `Student` (Étudiant)

### Localisation
`app/Models/Student.php`

### Attributs
| Attribut | Type | Description |
|----------|------|-------------|
| `id` | BigInteger | Identifiant unique (Clé primaire) |
| `name` | String | Nom complet de l'étudiant |
| `email` | String | Adresse email (unique) |
| `created_at` | Timestamp | Date d'inscription |
| `updated_at` | Timestamp | Date de dernière modification |

### Relations
```php
// Récupérer tous les emprunts de cet étudiant
$student->loans(); // Retourne une collection de loans
```

### Exemple d'Utilisation
```php
// Créer un étudiant
$student = Student::create([
    'name' => 'Alice Dupont',
    'email' => 'alice.dupont@university.fr',
]);

// Récupérer un étudiant
$student = Student::find(1);
// ou
$student = Student::where('email', 'alice.dupont@university.fr')->first();

// Récupérer tous les emprunts
$loans = $student->loans;

// Récupérer les emprunts en cours
$activeLoans = $student->loans()->whereNull('return_date')->get();

// Récupérer les emprunts retournés
$returnedLoans = $student->loans()->whereNotNull('return_date')->get();

// Mettre à jour
$student->update(['name' => 'Alice Martin']);

// Supprimer
$student->delete();
```

---

## 3. Modèle `Loan` (Emprunt)

### Localisation
`app/Models/Loan.php`

### Attributs
| Attribut | Type | Description |
|----------|------|-------------|
| `id` | BigInteger | Identifiant unique (Clé primaire) |
| `student_id` | BigInteger | Référence à l'étudiant (Clé étrangère) |
| `book_id` | BigInteger | Référence au livre (Clé étrangère) |
| `loan_date` | Date | Date de l'emprunt |
| `return_date` | Date | Date de retour effective (NULL si non retourné) |
| `created_at` | Timestamp | Date de création de l'enregistrement |
| `updated_at` | Timestamp | Date de dernière modification |

### Relations
```php
// Récupérer l'étudiant qui a emprunté
$loan->student(); // Retourne une instance de Student

// Récupérer le livre emprunté
$loan->book(); // Retourne une instance de Book
```

### Exemple d'Utilisation
```php
// Créer un emprunt
$loan = Loan::create([
    'student_id' => 1,
    'book_id' => 1,
    'loan_date' => now()->toDateString(),
    'return_date' => null,
]);

// Récupérer un emprunt
$loan = Loan::find(1);

// Accéder à l'étudiant et au livre
$studentName = $loan->student->name;
$bookTitle = $loan->book->title;

// Vérifier si l'emprunt est en cours
if (is_null($loan->return_date)) {
    echo "Emprunt en cours";
}

// Enregistrer le retour
$loan->update(['return_date' => now()->toDateString()]);
$loan->book->update(['is_available' => true]);

// Récupérer tous les emprunts en cours
$activeLoans = Loan::whereNull('return_date')->get();

// Récupérer les emprunts d'un étudiant spécifique
$studentLoans = Loan::where('student_id', 1)->get();

// Récupérer les emprunts d'un livre spécifique
$bookLoans = Loan::where('book_id', 1)->get();

// Suppression (en cascade)
$loan->delete();
```

---

## Relations et Intégrité des Données

### Diagramme des Relations
```
┌─────────────┐
│  students   │
└──────┬──────┘
       │
       │ 1 to Many
       │
┌──────▼───────────┐
│     loans         │
├───────────────────┤
│ student_id (FK)   │
│ book_id (FK)      │
└──────┬───────────┘
       │
       │ Many to 1
       │
┌──────▼──────┐
│   books     │
└─────────────┘
```

### Cascade des Suppressions
- Lorsqu'un **Student** est supprimé, tous ses **loans** associés sont supprimés (cascade)
- Lorsqu'un **Book** est supprimé, tous ses **loans** associés sont supprimés (cascade)

---

## Patterns d'Utilisation Courants

### Pattern 1 : Enregistrer un nouvel emprunt
```php
// Valider les données
$validated = $request->validate([
    'book_id' => 'required|exists:books,id',
    'student_id' => 'required|exists:students,id',
]);

// Vérifier la disponibilité
$book = Book::find($validated['book_id']);
if (!$book->is_available) {
    return back()->withErrors('Livre non disponible');
}

// Créer l'emprunt
Loan::create([
    'book_id' => $validated['book_id'],
    'student_id' => $validated['student_id'],
    'loan_date' => now()->toDateString(),
]);

// Marquer le livre comme emprunté
$book->update(['is_available' => false]);
```

### Pattern 2 : Enregistrer un retour
```php
$loan = Loan::findOrFail($id);

// Vérifier que l'emprunt est en cours
if (!is_null($loan->return_date)) {
    return back()->with('error', 'Livre déjà retourné');
}

// Enregistrer la date de retour
$loan->update(['return_date' => now()->toDateString()]);

// Marquer le livre comme disponible
$loan->book->update(['is_available' => true]);
```

### Pattern 3 : Afficher les emprunts en cours
```php
$activeLoans = Loan::whereNull('return_date')
    ->with(['student', 'book'])
    ->get();

foreach ($activeLoans as $loan) {
    echo "{$loan->student->name} a emprunté {$loan->book->title}";
}
```

### Pattern 4 : Empêcher la suppression d'un livre emprunté
```php
public function destroy(Book $book)
{
    if (!$book->is_available) {
        return redirect()->back()
            ->with('error', 'Impossible de supprimer: livre emprunté');
    }
    
    $book->delete();
    return redirect()->with('success', 'Livre supprimé');
}
```

---

## Méthodes de Requête Courantes

### Requêtes sur Books
```php
// Tous les livres disponibles
$available = Book::where('is_available', true)->get();

// Livres par genre
$sci_fi = Book::where('genre', 'Science-Fiction')->get();

// Livres publiés après 2000
$recent = Book::where('publication_year', '>=', 2000)->get();

// Livres avec pagination
$books = Book::paginate(10);

// Recherche par titre
$results = Book::where('title', 'like', '%Clean%')->get();
```

### Requêtes sur Students
```php
// Tous les étudiants
$students = Student::all();

// Étudiant par email
$student = Student::where('email', 'alice@university.fr')->first();

// Étudiants avec emprunts en cours
$activeStudents = Student::whereHas('loans', function($q) {
    $q->whereNull('return_date');
})->get();
```

### Requêtes sur Loans
```php
// Tous les emprunts en cours
$active = Loan::whereNull('return_date')->get();

// Emprunts retournés
$returned = Loan::whereNotNull('return_date')->get();

// Emprunts avec relations
$loans = Loan::with(['student', 'book'])->get();

// Emprunts d'un étudiant
$studentLoans = Loan::where('student_id', 1)->with('book')->get();
```

---

## Points Importants

1. **is_available** : Doit toujours refléter l'état réel du livre
2. **return_date** : NULL pour les emprunts en cours, Date pour les retours
3. **Email Unique** : Vérifier lors de la création/modification d'étudiant
4. **Clés Étrangères** : Les relations sont automatiquement validées par la BD
5. **Cascade** : Les suppressions en cascade sont définies dans les migrations

---

## Testing avec Artisan Tinker

```bash
# Lancer le shell interactif
php artisan tinker

# Exemples de commandes
>>> $books = Book::all();
>>> $book = Book::find(1);
>>> $loan = Loan::create(['student_id' => 1, 'book_id' => 1, 'loan_date' => now()->toDateString()]);
>>> $student = Student::find(1);
>>> $student->loans;
>>> exit
```
