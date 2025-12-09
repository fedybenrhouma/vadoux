# 🚀 QUICKSTART - Biblio-Tech

Démarrage rapide en 5 minutes !

## 1️⃣ Installation (2 minutes)

```bash
# Accéder au dossier
cd c:\Users\fedyb\Desktop\laravel\biblio-tech

# Installer les dépendances
composer install

# Créer la base de données SQLite
type nul > database/database.sqlite

# Générer la clé d'app (si nécessaire)
php artisan key:generate
```

## 2️⃣ Initialiser la Base de Données (1 minute)

```bash
# Exécuter les migrations
php artisan migrate

# Charger les données de test
php artisan db:seed
```

## 3️⃣ Lancer le Serveur (1 minute)

```bash
php artisan serve
```

Ouvrir **http://localhost:8000** dans le navigateur.

## 4️⃣ Tester Rapidement (30 secondes)

### Ajouter un Livre
1. Cliquer sur "📚 Livres"
2. Cliquer sur "+ Ajouter un Livre"
3. Remplir : Title="Mon Livre", Author="Mon Auteur", Genre="Fantasy", Year=2023
4. Cliquer "Ajouter le Livre"

### Ajouter un Étudiant
1. Cliquer sur "👥 Étudiants"
2. Cliquer sur "+ Ajouter un Étudiant"
3. Remplir : Name="Bob", Email="bob@university.fr"
4. Cliquer "Ajouter l'Étudiant"

### Créer un Emprunt
1. Cliquer sur "📖 Emprunts"
2. Cliquer sur "+ Nouvel Emprunt"
3. Sélectionner "Bob"
4. Sélectionner "Mon Livre"
5. Cliquer "Enregistrer l'Emprunt"
6. ✅ Le livre devient "Emprunté"

### Restituer un Livre
1. Dans "📖 Emprunts"
2. Cliquer "Restituer" pour l'emprunt créé
3. Confirmer
4. ✅ Le livre redevient "Disponible"

---

## 📊 Données de Test Déjà Présentes

- ✅ 8 livres variés (Informatique, Fantasy, Science-Fiction, etc.)
- ✅ 5 étudiants
- ✅ 3 emprunts (2 en cours, 1 retourné)

---

## 🔍 Vérification Rapide

### En Ligne de Commande

```bash
# Voir les routes
php artisan route:list

# Voir la structure BD
sqlite3 database/database.sqlite ".tables"

# Compter les livres
sqlite3 database/database.sqlite "SELECT COUNT(*) FROM books;"
```

### Dans le Navigateur

| Page | URL |
|------|-----|
| Accueil | http://localhost:8000 |
| Livres | http://localhost:8000/books |
| Étudiants | http://localhost:8000/students |
| Emprunts | http://localhost:8000/loans |

---

## 🆘 Problème ? Réinitialiser

```bash
# Réinitialiser la BD complètement
php artisan migrate:fresh --seed

# Vider les caches
php artisan optimize:clear

# Relancer le serveur
php artisan serve
```

---

## 📚 Apprendre Plus

- **README.md** : Vue d'ensemble complète
- **INSTALLATION.md** : Guide d'installation détaillé
- **MODELS.md** : Documentation des modèles
- **STRUCTURE.md** : Arborescence du projet
- **TESTING.md** : Checklist de tests complets
- **DEBUGGING.md** : Outils et commandes de débogage

---

## ✨ Fonctionnalités Principales

✅ **CRUD Livres** : Ajouter, modifier, supprimer des livres  
✅ **CRUD Étudiants** : Gérer les adhérents  
✅ **Gestion Emprunts** : Enregistrer et suivre les prêts  
✅ **Validation** : Tous les formulaires validés  
✅ **Statuts** : Disponible (vert) / Emprunté (rouge)  
✅ **Interface** : Bootstrap 5.3, responsive  
✅ **Messages Flash** : Feedback utilisateur  
✅ **Sécurité** : CSRF, Validations, Clés étrangères  

---

## 🎯 Points Importants

1. **Base de données SQLite** : Pas d'installation serveur nécessaire
2. **Données de test** : Prêtes à l'emploi avec `php artisan db:seed`
3. **Disponibilité automatique** : Gérée lors de l'emprunt/retour
4. **Impossible de supprimer un livre emprunté** : Sécurité intégrée
5. **Seuls les livres disponibles** : Apparaissent dans le formulaire d'emprunt

---

## 🎓 Apprentissage

Cette application démontre :
- Architecture MVC
- Migrations Laravel
- ORM Eloquent avec relations
- Resource Controllers
- Validation côté serveur
- Blade templates
- Bootstrap CSS

---

## 💬 Support

Consultez les fichiers de documentation ou réexécutez les commandes d'installation.

**Bon travail ! 🚀**
