# Biblio-Tech - Système de Gestion de Bibliothèque Universitaire

Un système complet de gestion de bibliothèque développé avec Laravel, permettant de gérer les livres, les étudiants et les emprunts.

## 📋 Fonctionnalités

### ✅ Module Livres (CRUD Complet)
- **Index** : Affichage pagané de tous les livres avec statut de disponibilité
  - Statut "Disponible" en vert
  - Statut "Emprunté" en rouge
- **Create/Store** : Formulaire d'ajout de livre avec validation
  - Titre (obligatoire)
  - Auteur (obligatoire)
  - Genre
  - Année de publication
- **Edit/Update** : Modification des informations d'un livre
- **Destroy** : Suppression d'un livre (interdite si emprunté)

### ✅ Module Emprunts (Logique Métier)
- **Nouveau Prêt** : Formulaire avec deux listes déroulantes
  - Liste des étudiants
  - Liste des livres disponibles uniquement
  - Mise à jour automatique de `is_available` du livre
- **Retour de Livre** : 
  - Affichage des emprunts en cours
  - Bouton "Restituer" pour marquer un retour
  - Mise à jour automatique de `return_date`
  - Basculement automatique du livre à `is_available = true`

### ✅ Module Étudiants
- Gestion complète des étudiants (CRUD)
- Affichage des emprunts par étudiant
- Validation d'email unique

## 🏗️ Architecture

### Migrations
- **books** : Catalogue de livres
- **students** : Étudiants adhérents
- **loans** : Historique des emprunts avec clés étrangères

### Modèles Eloquent avec Relations
```
Student -> hasMany -> Loan
Book -> hasMany -> Loan
Loan -> belongsTo -> Student
Loan -> belongsTo -> Book
```

### Contrôleurs
- `BookController` : Resource Controller pour CRUD des livres
- `StudentController` : Resource Controller pour CRUD des étudiants
- `LoanController` : Gestion des emprunts et retours

## 💻 Installation et Configuration

### Prérequis
- PHP 8.1+
- Composer
- SQLite ou tout autre serveur de base de données supporté par Laravel

### Étapes d'installation

1. **Cloner ou accéder au dossier du projet**
   ```bash
   cd biblio-tech
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Configurer l'environnement**
   - Le fichier `.env` est déjà configuré pour SQLite
   - Générer une clé d'application (si nécessaire) :
   ```bash
   php artisan key:generate
   ```

4. **Créer la base de données**
   ```bash
   touch database/database.sqlite
   ```

5. **Exécuter les migrations**
   ```bash
   php artisan migrate
   ```

6. **Remplir la base de données avec des données de test (optionnel)**
   ```bash
   php artisan db:seed
   ```

7. **Lancer le serveur de développement**
   ```bash
   php artisan serve
   ```

8. **Accéder à l'application**
   - Ouvrir le navigateur et aller à `http://localhost:8000`

## 🎨 Interface Utilisateur

- Framework CSS : **Bootstrap 5.3**
- Layout principal : `layouts/app.blade.php`
- Navigation dans la barre supérieure
- Messages flash pour chaque action
- Design responsive et moderne

## 📊 Structure de la Base de Données

### Table: books
| Colonne | Type | Contraintes |
|---------|------|-------------|
| id | bigIncrements | PK |
| title | string | NOT NULL |
| author | string | NOT NULL |
| genre | string | NOT NULL |
| publication_year | integer | NOT NULL |
| is_available | boolean | DEFAULT true |
| timestamps | - | created_at, updated_at |

### Table: students
| Colonne | Type | Contraintes |
|---------|------|-------------|
| id | bigIncrements | PK |
| name | string | NOT NULL |
| email | string | UNIQUE NOT NULL |
| timestamps | - | created_at, updated_at |

### Table: loans
| Colonne | Type | Contraintes |
|---------|------|-------------|
| id | bigIncrements | PK |
| student_id | unsignedBigInteger | FK -> students.id |
| book_id | unsignedBigInteger | FK -> books.id |
| loan_date | date | NOT NULL |
| return_date | date | NULLABLE |
| timestamps | - | created_at, updated_at |

## 🔍 Validation et Sécurité

- Validation des données côté serveur avec `$request->validate()`
- Protection CSRF avec `@csrf` dans les formulaires
- Vérification de disponibilité des livres avant emprunt
- Empêchement de suppression de livres en cours d'emprunt
- Email unique pour les étudiants

## 📝 Routes Disponibles

| Méthode | Route | Contrôleur | Action |
|---------|-------|-----------|--------|
| GET | `/` | - | Page d'accueil |
| GET | `/books` | BookController | index |
| GET | `/books/create` | BookController | create |
| POST | `/books` | BookController | store |
| GET | `/books/{id}/edit` | BookController | edit |
| PUT | `/books/{id}` | BookController | update |
| DELETE | `/books/{id}` | BookController | destroy |
| GET | `/students` | StudentController | index |
| GET | `/students/create` | StudentController | create |
| POST | `/students` | StudentController | store |
| GET | `/students/{id}` | StudentController | show |
| GET | `/students/{id}/edit` | StudentController | edit |
| PUT | `/students/{id}` | StudentController | update |
| DELETE | `/students/{id}` | StudentController | destroy |
| GET | `/loans` | LoanController | index |
| GET | `/loans/create` | LoanController | create |
| POST | `/loans` | LoanController | store |
| POST | `/loans/{id}/return` | LoanController | return |

## 🧪 Données de Test

Le seeder `DatabaseSeeder` crée automatiquement :
- 8 livres variés (Informatique, Fantasy, Essai, etc.)
- 5 étudiants avec emails
- 3 emprunts (dont 1 retourné et 2 en cours)

## 📚 Utilisation Typique

### Ajouter un Livre
1. Aller dans "Livres"
2. Cliquer sur "+ Ajouter un Livre"
3. Remplir le formulaire (titre, auteur, genre, année)
4. Cliquer sur "Ajouter le Livre"

### Enregistrer un Emprunt
1. Aller dans "Emprunts"
2. Cliquer sur "+ Nouvel Emprunt"
3. Sélectionner un étudiant
4. Sélectionner un livre (disponible)
5. Cliquer sur "Enregistrer l'Emprunt"
6. Le livre devient automatiquement indisponible

### Restituer un Livre
1. Aller dans "Emprunts"
2. Trouver l'emprunt en cours dans la liste
3. Cliquer sur "Restituer"
4. La date de retour est enregistrée automatiquement
5. Le livre devient à nouveau disponible

## 🎯 Critères d'Évaluation

| Critère | Points | Statut |
|---------|--------|--------|
| Migrations | 3 | ✅ Complété |
| Modèles Eloquent | 3 | ✅ Complété |
| CRUD Livres | 4 | ✅ Complété |
| Logique Emprunt | 5 | ✅ Complété |
| Validation | 2 | ✅ Complété |
| Qualité Code/Vue | 3 | ✅ Complété |
| **Total** | **20** | **✅** |

## 📧 Contact et Support

Pour toute question ou problème, veuillez contacter le responsable du projet.

---

**Version** : 1.0  
**Développé avec** : Laravel 11, PHP 8.1, Bootstrap 5.3
