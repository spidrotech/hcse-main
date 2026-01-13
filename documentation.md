# 📚 Documentation Technique - HelloCSE Laravel

## 🚀 Démarrage Rapide (Après Clone GitHub)

### **ESSENTIELLEMENT : 3 Commandes pour Démarrer**

```bash
# 1️⃣ Installer les dépendances
composer install && npm install

# 2️⃣ Configurer l'environnement et initialiser la BD
cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed

# 3️⃣ Lancer le serveur
php artisan serve --port=8080
```

**C'est tout!** ✨ L'appli démarre sur `http://localhost:8080` avec données de démo.

---

## 📋 Commandes Essentielles (Référence Rapide)

```bash
# Installation initiale
composer install                    # Dépendances PHP
npm install                        # Dépendances frontend
cp .env.example .env              # Configuration
php artisan key:generate          # Clé application
touch database/laravel.sqlite     # Base de données (SQLite)

# Base de données
php artisan migrate               # Exécuter migrations
php artisan migrate:fresh --seed  # Reset BDD + seeding démo
php artisan db:seed              # Relancer les seeders seuls
php artisan storage:link         # Lier /storage/app/public → /public/storage

# Frontend
npm run build                     # Build optimisé
npm run dev                       # Mode watch (développement)

# Tests & Qualité
php artisan test                           # Tous les tests (30 tests)
php artisan test --coverage                # Avec couverture
php artisan test tests/Unit/Domain/Offer   # Tests spécifiques
composer run stan                          # PHPStan niveau 8
composer run pint                          # Formatter code (PSR-12)
composer run pint -- --test               # Vérifier sans modifier

# Serveur & Debug
php artisan serve --port=8080  # Lancer serveur (port 8080)
php artisan tinker             # Console interactive Laravel
php artisan pail               # Viewer logs en temps réel

# Utiles
php artisan list               # Toutes les commandes disponibles
php artisan help migrate       # Aide sur une commande
php artisan cache:clear       # Vider le cache
```

---

## 🏗️ Architecture Implémentée

### Principes appliqués

L'architecture suit un **Domain-Driven Design léger** pour découpler la logique métier de la couche HTTP :

```
app/Domain/
├── Offer/
│   ├── OfferState.php              # Enum pour les états
│   ├── CreateUpdateOfferDTO.php    # Data Transfer Object
│   ├── OfferRepository.php         # Abstraction données
│   └── OfferService.php            # Logique métier
└── Product/
    ├── ProductState.php
    ├── CreateUpdateProductDTO.php
    ├── ProductRepository.php
    └── ProductService.php
```

### Composants Clés

**1. ValueObjects (Enums)**
- `OfferState`, `ProductState` : Encapsulent les états (draft, published, hidden)
- Type-safe, testable, réutilisable
- Incluent `label()` pour l'affichage (Brouillon, Publié, Masqué)

**2. DTOs (Data Transfer Objects)**
- `CreateUpdateOfferDTO`, `CreateUpdateProductDTO`
- Valident et transforment les données entrantes
- Découplent les modèles des requêtes HTTP
- Incluent factory `from()` pour créer depuis Request

**3. Repositories**
- `OfferRepository`, `ProductRepository`
- Abstraient l'accès aux données (changement ORM facile)
- Filtrage, tri, recherche centralisés
- Testables sans BDD réelle

**4. Services**
- `OfferService`, `ProductService`
- Orchestrent la logique métier (transactions, validations métier)
- Gestion images avec stockage sécurisé
- Réutilisables par API, CLI, jobs, événements

**5. Controllers**
- Minimalistes (5-10 lignes)
- Délèguent au Service
- Focalisés sur HTTP (validation Request, Response)

### Bénéfices de cette Architecture

✅ **Testabilité** : Logique métier testable indépendamment de HTTP  
✅ **Réutilisabilité** : Services utilisables partout (API, CLI, jobs, events)  
✅ **Maintenabilité** : Séparation claire des responsabilités  
✅ **Évolution** : Ajouter cas d'usage sans modifier code existant  
✅ **Type-safety** : Enums et DTOs pour sécurité maximale  
✅ **Testabilité BD** : Repositories abstraites pour tests rapides  

---

## 🧪 Tests (30 tests métier)

### Couverture actuellement

- **Unit** : 17 tests (Enums, DTOs, Services, logique métier)
- **Feature** : 13 tests (CRUD endpoints, API, authentification, flux)
- **Total** : 30 tests couvrant les parties critiques

### Lancer les tests

```bash
# Tous les tests
php artisan test

# Avec couverture de code
php artisan test --coverage

# Tests spécifiques
php artisan test tests/Unit/Domain/Offer
php artisan test tests/Feature/Offers/OfferManagementTest.php
```

---

## 🔍 Analyse Statique & Qualité Code

### PHPStan Niveau 8

```bash
composer run stan  # Analyser tout le code
```

**Corrections appliquées:**
- ✅ Null safety avec opérateurs `?->` et `?? null`
- ✅ Cast des env() en (string) pour explode(), Str::slug()
- ✅ Type hints explicites sur les méthodes
- ✅ @phpstan-ignore pour limitations Larastan connues

**Résumé:** 7 erreurs initiales → **0 erreurs ✅**

### Laravel Pint (PSR-12)

```bash
composer run pint  # Formatter tous les fichiers
```

**Résumé:** 73 fichiers, 23 style issues corrigées ✅

---

## 📊 Base de Données & Seeders

**Données de démo incluses:**
- **7 offres** : 4 publiées, 2 brouillons, 1 masquée
  - Avec images SVG uniques (colorées, avec emojis)
- **23 produits** : Distribués dans les offres, prix variés, états variés
- **2 utilisateurs** : Pour tests authentification (test@example.com / password)

---

## 📝 Checklist Déploiement

### Installation neuve (après clone)

- [ ] `composer install && npm install`
- [ ] `cp .env.example .env && php artisan key:generate`
- [ ] `php artisan migrate:fresh --seed`
- [ ] `php artisan serve --port=8080`
- [ ] Visiter `http://localhost:8080`

### Avant de committer

- [ ] `composer run stan` - PHPStan niveau 8
- [ ] `composer run pint` - Formatter code
- [ ] `php artisan test` - Tests
- [ ] `git add . && git commit`

---

## 📚 Ressources

- [Laravel 11 Docs](https://laravel.com/docs/11.x)
- [PHPStan Documentation](https://phpstan.org/user-guide)
- [Pint (Laravel Code Style)](https://github.com/laravel/pint)
- [PHPUnit Guide](https://docs.phpunit.de/en/11.0/)

---

## ✨ Résumé

✅ **3 commandes essentielles** : `composer install && npm install` → `cp .env.example .env && php artisan key:generate && php artisan migrate:fresh --seed` → `php artisan serve --port=8080`

✅ **Architecture DDD** : Services, Repositories, DTOs, Enums, testable et réutilisable

✅ **Tests** : 30 tests (unit + feature) couvrant la logique métier

✅ **Qualité** : PHPStan niveau 8, Pint PSR-12, code formaté et type-safe

✅ **Données démo** : 7 offres + 23 produits + 2 users prêts à l'emploi

✅ **Production ready** : Configuration, seeders, caching, assets optimisés
