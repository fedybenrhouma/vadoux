# ✅ Guide de Tests - Biblio-Tech

## Checklist Complète de Validation

### 1. Démarrage et Configuration

- [ ] Composer install s'exécute sans erreurs
- [ ] php artisan migrate crée toutes les tables
- [ ] php artisan db:seed remplit les données de test
- [ ] php artisan serve démarre le serveur
- [ ] L'application est accessible sur http://localhost:8000

### 2. Page d'Accueil

- [ ] La page d'accueil s'affiche avec le titre "Biblio-Tech"
- [ ] Les 3 cartes (Livres, Étudiants, Emprunts) sont visibles
- [ ] Les boutons de navigation fonctionnent
- [ ] La navigation supérieure est présente sur toutes les pages

---

## Module Livres (CRUD)

### 2.1 Index (Lister les Livres)

**Route** : GET /books

- [ ] La page liste tous les livres
- [ ] La pagination fonctionne (10 livres par page)
- [ ] Les colonnes affichent : Titre, Auteur, Genre, Année, Statut
- [ ] Les livres disponibles affichent un badge vert "✓ Disponible"
- [ ] Les livres empruntés affichent un badge rouge "✗ Emprunté"
- [ ] Les boutons "Modifier" et "Supprimer" sont présents
- [ ] Un bouton "+ Ajouter un Livre" est visible en haut

**Test Pratique** :
```
1. Accédez à http://localhost:8000/books
2. Vérifiez que 8 livres s'affichent (données de test)
3. Changez la disponibilité d'un livre via la base et vérifiez le statut
```

### 2.2 Create (Ajouter un Livre)

**Route** : GET /books/create → POST /books

- [ ] Le formulaire a les champs : titre, auteur, genre, année
- [ ] Les champs titre et auteur sont marqués "obligatoires"
- [ ] Le bouton "Ajouter le Livre" existe
- [ ] Un bouton "Annuler" ramène à la liste

**Validation** :
- [ ] Laisser le titre vide et soumettre affiche une erreur
- [ ] Laisser l'auteur vide et soumettre affiche une erreur
- [ ] Entrer une année invalide (future) affiche une erreur
- [ ] L'année minimum acceptée est 1000

**Test Pratique** :
```
1. Cliquez sur "+ Ajouter un Livre"
2. Remplissez : Title="Test", Author="Test Author", Genre="Test", Year=2023
3. Cliquez "Ajouter le Livre"
4. Vérifiez le message de succès "Livre ajouté avec succès !"
5. Vérifiez que le livre apparaît dans la liste
```

### 2.3 Edit (Modifier un Livre)

**Route** : GET /books/{id}/edit → PUT /books/{id}

- [ ] Le formulaire pré-remplit avec les données du livre
- [ ] Les champs titre et auteur sont obligatoires
- [ ] Le bouton "Mettre à Jour" existe
- [ ] La validation fonctionne comme la création

**Test Pratique** :
```
1. Cliquez sur "Modifier" d'un livre
2. Changez le titre en "Titre Modifié"
3. Cliquez "Mettre à Jour"
4. Vérifiez le message de succès
5. Retournez à la liste et vérifiez la modification
```

### 2.4 Destroy (Supprimer un Livre)

**Route** : DELETE /books/{id}

- [ ] Le bouton "Supprimer" existe
- [ ] Un popup de confirmation s'affiche
- [ ] Un livre disponible peut être supprimé
- [ ] Un livre emprunté ne peut PAS être supprimé
- [ ] Un message d'erreur s'affiche si suppression impossible
- [ ] Un message de succès s'affiche si suppression réussie

**Test Pratique - Suppression Autorisée** :
```
1. Ajoutez un nouveau livre de test
2. Cliquez sur "Supprimer"
3. Confirmez la suppression
4. Vérifiez le message "Livre supprimé avec succès !"
5. Vérifiez que le livre a disparu de la liste
```

**Test Pratique - Suppression Interdite** :
```
1. Allez dans la liste des emprunts
2. Notez un livre actuellement emprunté (statut = "Emprunté")
3. Allez dans les livres et cherchez ce livre
4. Cliquez sur "Supprimer"
5. Vérifiez le message d'erreur
```

---

## Module Étudiants

### 3.1 Index (Lister les Étudiants)

**Route** : GET /students

- [ ] La liste affiche tous les étudiants
- [ ] Les colonnes : Nom, Email, Date d'Inscription, Actions
- [ ] Les boutons "Voir Détails", "Modifier", "Supprimer" existent
- [ ] Le bouton "+ Ajouter un Étudiant" est visible

**Test Pratique** :
```
1. Accédez à http://localhost:8000/students
2. Vérifiez que 5 étudiants s'affichent (données de test)
3. Vérifiez la pagination
```

### 3.2 Create (Ajouter un Étudiant)

**Route** : GET /students/create → POST /students

- [ ] Le formulaire a : nom, email
- [ ] Les deux champs sont obligatoires
- [ ] Le bouton "Ajouter l'Étudiant" existe

**Validation** :
- [ ] Laisser le nom vide affiche une erreur
- [ ] Laisser l'email vide affiche une erreur
- [ ] Entrer un email invalide affiche une erreur
- [ ] Entrer un email déjà existant affiche une erreur

**Test Pratique** :
```
1. Cliquez sur "+ Ajouter un Étudiant"
2. Entrez : Name="Test Student", Email="test@university.fr"
3. Cliquez "Ajouter l'Étudiant"
4. Vérifiez le message de succès
5. L'étudiant apparaît dans la liste
```

### 3.3 Show (Voir Détails)

**Route** : GET /students/{id}

- [ ] Affiche les détails de l'étudiant
- [ ] Affiche l'email et la date d'inscription
- [ ] Affiche l'historique des emprunts dans un tableau
- [ ] Pour chaque emprunt : Livre, Date emprunt, Date retour, Statut
- [ ] Les boutons "Modifier" et "Retour" existent

**Test Pratique** :
```
1. Dans la liste des étudiants, cliquez "Voir Détails"
2. Vérifiez les informations
3. Vérifiez la liste des emprunts
4. Si pas d'emprunts, vérifiez le message "Aucun emprunt"
```

### 3.4 Edit (Modifier un Étudiant)

**Route** : GET /students/{id}/edit → PUT /students/{id}

- [ ] Le formulaire pré-remplit les données
- [ ] Les champs nom et email sont obligatoires
- [ ] Validation d'email unique (sauf propre enregistrement)

**Test Pratique** :
```
1. Cliquez "Modifier" d'un étudiant
2. Changez le nom
3. Cliquez "Mettre à Jour"
4. Vérifiez le message de succès
5. Vérifiez la modification dans la liste
```

---

## Module Emprunts (Logique Métier - CRITIQUE)

### 4.1 Index (Lister les Emprunts)

**Route** : GET /loans

- [ ] Affiche tous les emprunts (en cours et retournés)
- [ ] Colonnes : Étudiant, Livre, Date d'Emprunt, Date de Retour, Statut
- [ ] Statut "En Cours" en orange pour emprunts sans return_date
- [ ] Statut "✓ Retourné" en vert pour emprunts avec return_date
- [ ] Bouton "Restituer" visible SEULEMENT pour emprunts en cours
- [ ] Bouton "+ Nouvel Emprunt" visible en haut

**Test Pratique** :
```
1. Accédez à http://localhost:8000/loans
2. Vérifiez 3 emprunts (données de test)
3. Un devrait être retourné (pas de bouton "Restituer")
4. Deux devraient être en cours (avec bouton "Restituer")
```

### 4.2 Create (Nouvel Emprunt)

**Route** : GET /loans/create → POST /loans

- [ ] Deux listes déroulantes : Étudiant et Livre
- [ ] La liste des livres affiche SEULEMENT les livres disponibles
- [ ] Les deux champs sont obligatoires
- [ ] Un message d'info explique le processus

**Test Pratique** :
```
1. Cliquez sur "+ Nouvel Emprunt" ou "+ Ajouter un Nouvel Emprunt"
2. Vérifiez qu'il y a plusieurs livres dans la liste (max 6 disponibles)
3. Sélectionnez un étudiant
4. Sélectionnez un livre
5. Cliquez "Enregistrer l'Emprunt"
6. Vérifiez le message de succès "Emprunt validé !"
```

### 4.3 Verification de Disponibilité (CRITICAL)

**Test** : Tentative d'emprunt d'un livre indisponible

- [ ] Les livres indisponibles ne doivent PAS être dans la liste du formulaire
- [ ] Si une tentative est faite (via manipulation), une erreur s'affiche

**Test Pratique** :
```
1. Créez un emprunt (suit les étapes 4.2)
2. Allez dans la liste des livres
3. Vérifiez que le livre emprunté a le statut "✗ Emprunté"
4. Allez créer un nouvel emprunt
5. Vérifiez que ce livre N'EST PAS dans la liste des disponibles
6. Créez un nouvel emprunt avec un autre livre
7. Répétez jusqu'à ce qu'il n'y ait plus de livres disponibles
8. Vérifiez que le formulaire dit "-- Sélectionner un livre --" seulement
```

### 4.4 Mise à Jour de is_available (CRITICAL)

**Test** : Vérifier que is_available change automatiquement

**Avant Emprunt** :
```
SELECT is_available FROM books WHERE id=1;
-- Résultat : 1 (true)
```

**Après Emprunt** :
```
SELECT is_available FROM books WHERE id=1;
-- Résultat : 0 (false)
```

**Après Retour** :
```
SELECT is_available FROM books WHERE id=1;
-- Résultat : 1 (true)
```

### 4.5 Restitution de Livre

**Route** : POST /loans/{id}/return

- [ ] Le bouton "Restituer" n'apparaît que pour emprunts en cours
- [ ] Un popup de confirmation s'affiche
- [ ] Le return_date est défini à aujourd'hui
- [ ] Le is_available du livre devient true
- [ ] Un message de succès s'affiche "Livre restitué avec succès !"

**Test Pratique Complet** :
```
1. Dans la liste des emprunts, identifiez un emprunt en cours
2. Notez le livre emprunté
3. Cliquez "Restituer"
4. Confirmez
5. Vérifiez le message de succès
6. Vérifiez que l'emprunt a maintenant une date de retour
7. Vérifiez que le statut est "✓ Retourné"
8. Allez dans les livres
9. Vérifiez que ce livre est à nouveau disponible
10. Créez un emprunt avec ce livre (devrait être possible)
```

---

## Messages Flash (Validation UI)

### 5.1 Messages de Succès

- [ ] "Livre ajouté avec succès !" après création livre
- [ ] "Livre modifié avec succès !" après modification livre
- [ ] "Livre supprimé avec succès !" après suppression livre
- [ ] "Étudiant ajouté avec succès !" après création étudiant
- [ ] "Étudiant modifié avec succès !" après modification étudiant
- [ ] "Étudiant supprimé avec succès !" après suppression étudiant
- [ ] "Emprunt validé !" après création emprunt
- [ ] "Livre restitué avec succès !" après retour

### 5.2 Messages d'Erreur

- [ ] "Impossible de supprimer ce livre : il est actuellement emprunté !"
- [ ] "Ce livre est déjà emprunté !" lors d'un double emprunt
- [ ] "Ce livre a déjà été retourné !" si tentative double retour
- [ ] Erreurs de validation affichent chaque erreur

---

## Validation des Formulaires

### 6.1 Livre

- [ ] Titre : obligatoire, max 255 caractères
- [ ] Auteur : obligatoire, max 255 caractères
- [ ] Genre : obligatoire, max 255 caractères
- [ ] Année : obligatoire, entier entre 1000 et année courante

**Test** :
```
1. Titre vide → Erreur "Titre is required"
2. Titre > 255 caractères → Erreur "Titre may not be greater than 255"
3. Année = 999 → Erreur "Année must be at least 1000"
4. Année > 2025 → Erreur "Année may not be greater than 2025"
```

### 6.2 Étudiant

- [ ] Nom : obligatoire, max 255 caractères
- [ ] Email : obligatoire, format email, unique

**Test** :
```
1. Nom vide → Erreur "Nom is required"
2. Email invalide → Erreur "Email must be a valid email"
3. Email existant → Erreur "Email has already been taken"
```

### 6.3 Emprunt

- [ ] Student ID : obligatoire, doit exister dans students
- [ ] Book ID : obligatoire, doit exister dans books

---

## Interface et Responsive Design

### 7.1 Navigation

- [ ] Barre de navigation présente sur toutes les pages
- [ ] Logo "📚 Biblio-Tech" visible
- [ ] Liens de navigation : Livres, Étudiants, Emprunts, Nouvel Emprunt
- [ ] Menu burger pour mobile (responsive)

### 7.2 Styling Bootstrap

- [ ] Couleurs cohérentes (Dark navbar, light body)
- [ ] Tableaux avec alternance de couleurs
- [ ] Boutons avec couleurs appropriées (Primary, Warning, Danger, Success)
- [ ] Badges de statut (vert/rouge)
- [ ] Formulaires bien espacés
- [ ] Messages d'alerte bien visibles

### 7.3 Responsive

- [ ] Page fonctionne sur mobile (< 768px)
- [ ] Page fonctionne sur tablette
- [ ] Page fonctionne sur desktop

---

## Test de Performance et de Charge

### 8.1 Pagination

- [ ] La pagination sur 10 éléments fonctionne
- [ ] Les liens "Précédent" et "Suivant" fonctionnent
- [ ] Le numéro de page change correctement

**Test** :
```
1. Créez 15+ livres
2. Allez sur la page des livres
3. Vérifiez que seuls 10 s'affichent
4. Cliquez sur page 2
5. Vérifiez que les éléments suivants s'affichent
```

### 8.2 Relations et Eager Loading

- [ ] Les requêtes utilisent `with()` pour charger les relations
- [ ] Les queries n'ont pas de N+1 problem

---

## Test des Cas Limites

### 9.1 Suppression en Cascade

- [ ] Supprimer un étudiant supprime ses emprunts
- [ ] Supprimer un livre supprime ses emprunts
- [ ] Les emprunts supprimés ne s'affichent plus

### 9.2 Données Manquantes

- [ ] Si pas de livres : "Aucun livre trouvé"
- [ ] Si pas d'étudiants : "Aucun étudiant trouvé"
- [ ] Si pas d'emprunts : "Aucun emprunt trouvé"

### 9.3 Disponibilité

- [ ] Un livre avec is_available=true apparaît dans la liste des emprunts
- [ ] Un livre avec is_available=false n'apparaît PAS dans la liste
- [ ] Après retour, un livre peut être immédiatement réemprunté

---

## Résumé des Tests

| Section | Tests | Statut |
|---------|-------|--------|
| Configuration | 5 | ✅ |
| Page d'Accueil | 3 | ✅ |
| Index Livres | 4 | ✅ |
| Create Livre | 4 | ✅ |
| Edit Livre | 2 | ✅ |
| Destroy Livre | 4 | ✅ |
| Index Étudiants | 3 | ✅ |
| Create Étudiant | 4 | ✅ |
| Show Étudiant | 4 | ✅ |
| Edit Étudiant | 2 | ✅ |
| Index Emprunts | 4 | ✅ |
| Create Emprunt | 3 | ✅ |
| Disponibilité | 4 | ✅ |
| Retour Livre | 5 | ✅ |
| Messages Flash | 8 | ✅ |
| Validation | 8 | ✅ |
| Interface | 8 | ✅ |
| Performance | 3 | ✅ |
| Cas Limites | 6 | ✅ |
| **Total** | **96** | **✅** |

---

## Notes Finales

- Tester tous les scénarios avec les données de seed
- Tester avec des données personnalisées
- Tester les erreurs intentionnelles
- Vérifier la BD avec SQLite Browser ou équivalent
- S'assurer que tout fonctionne localement avant livraison
