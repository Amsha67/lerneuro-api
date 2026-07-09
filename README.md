# 🔧 LerNeuro API — Backend Laravel

**Serveur API REST pour l'application LerNeuro**

> Laravel 13 + MySQL + Sanctum  
> Authentification sécurisée, gestion des tests, calcul des scores

---

## 📖 Table des matières

1. [Setup](#setup)
2. [Configuration](#configuration)
3. [Database](#database)
4. [Démarrage](#démarrage)
5. [Routes API](#routes-api)
6. [Développement](#développement)

---

## 🚀 Setup

### Prérequis

- **PHP** 8.2+
- **Composer** (gestionnaire de dépendances PHP)
- **MySQL** 8.0+ (via MAMP ou autre)
- **Git**

### Installation

#### 1️⃣ Clone le repo

```bash
cd dev/
git clone <repo-api>
cd lerneuro-api
```

#### 2️⃣ Installe les dépendances

```bash
composer install
```

#### 3️⃣ Copie le fichier .env

```bash
cp .env.example .env
```

#### 4️⃣ Génère la clé app

```bash
php artisan key:generate
```

#### 5️⃣ Configure la database

Ouvre `.env` et mets à jour :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=lerneuro
DB_USERNAME=root
DB_PASSWORD=root
```

#### 6️⃣ Exécute les migrations

```bash
php artisan migrate
```

**Résultat :** Tables créées dans MySQL ✅

#### 7️⃣ (Optionnel) Seed la DB avec des données test

```bash
php artisan db:seed
```

---

## ⚙️ Configuration

### .env — Fichier Principal

```env
# App
APP_NAME=LerNeuro
APP_ENV=local
APP_KEY=base64:...          (généré automatiquement)
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=lerneuro
DB_USERNAME=root
DB_PASSWORD=root

# Sanctum — API Auth
SANCTUM_STATEFUL_DOMAINS=localhost:5173
SESSION_DOMAIN=localhost

# Mail (optionnel)
MAIL_DRIVER=log
```

### CORS — Si Frontend ≠ Backend

Ouvre `config/cors.php` :

```php
'allowed_origins' => ['http://localhost:5173'],
'allowed_headers' => ['*'],
'allowed_methods' => ['*'],
'supports_credentials' => true,
```

### Sanctum — API Tokens

Ouvre `config/sanctum.php` :

```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 'localhost')),
'expiration' => 7 * 24 * 60,  // 7 jours
```

---

## 💾 Database

### Schema — Tables Principales

#### Users

```sql
id                BIGINT UNSIGNED PRIMARY KEY
name              VARCHAR(255)
email             VARCHAR(255) UNIQUE
password          VARCHAR(255) — Bcrypt
role              ENUM('patient', 'pro') DEFAULT 'patient'
rpps              VARCHAR(255) NULLABLE UNIQUE
rpps_verified     BOOLEAN DEFAULT false
created_at        TIMESTAMP
updated_at        TIMESTAMP
```

#### Tests

```sql
id                BIGINT UNSIGNED PRIMARY KEY
title             VARCHAR(255) — ex: "ASRS v1.1"
description       TEXT
category          VARCHAR(255) — ex: "TDAH"
total_questions   INTEGER
instructions      TEXT
created_at        TIMESTAMP
```

#### Questions

```sql
id                BIGINT UNSIGNED PRIMARY KEY
test_id           BIGINT UNSIGNED FOREIGN KEY
order             INTEGER
text              TEXT — La question
type              VARCHAR(255) — ex: "likert"
created_at        TIMESTAMP
```

#### Answers

```sql
id                BIGINT UNSIGNED PRIMARY KEY
question_id       BIGINT UNSIGNED FOREIGN KEY
text              VARCHAR(255) — ex: "Souvent"
value             INTEGER — Score associé
order             INTEGER
created_at        TIMESTAMP
```

#### TestSessions

```sql
id                BIGINT UNSIGNED PRIMARY KEY
user_id           BIGINT UNSIGNED FOREIGN KEY
test_id           BIGINT UNSIGNED FOREIGN KEY
started_at        TIMESTAMP
completed_at      TIMESTAMP
status            ENUM('pending', 'completed') DEFAULT 'pending'
created_at        TIMESTAMP
```

#### UserAnswers

```sql
id                BIGINT UNSIGNED PRIMARY KEY
test_session_id   BIGINT UNSIGNED FOREIGN KEY
question_id       BIGINT UNSIGNED FOREIGN KEY
answer_value      INTEGER — Réponse du user
precision         VARCHAR(255) NULLABLE
created_at        TIMESTAMP
```

#### Results

```sql
id                BIGINT UNSIGNED PRIMARY KEY
user_id           BIGINT UNSIGNED FOREIGN KEY
test_id           BIGINT UNSIGNED FOREIGN KEY
test_session_id   BIGINT UNSIGNED FOREIGN KEY
score             INTEGER
score_max         INTEGER
niveau            VARCHAR(255) — ex: "Probable TDAH"
message           TEXT
specialiste       VARCHAR(255)
passed_at         TIMESTAMP
created_at        TIMESTAMP
```

#### Consents

```sql
id                BIGINT UNSIGNED PRIMARY KEY
user_id           BIGINT UNSIGNED FOREIGN KEY
data_storage      BOOLEAN DEFAULT true — RGPD
accepted_at       TIMESTAMP
created_at        TIMESTAMP
```

### Migrations

Toutes les migrations sont dans `database/migrations/` :

```bash
# Exécuter toutes
php artisan migrate

# Rollback last
php artisan migrate:rollback

# Reset complet
php artisan migrate:refresh
```

---

## 🎬 Démarrage

### Lancer le serveur API

```bash
php artisan serve
```

**Résultat :**
```
Starting Laravel development server: http://127.0.0.1:8000
```

Accès :
- **API Root:** http://127.0.0.1:8000
- **Routes API:** http://127.0.0.1:8000/api/...

---

## 🔗 Routes API

**Documentation complète :** [docs/API.md](../Lerneuro/docs/API.md)

### Routes Publiques

```
POST   /api/register              — Inscription
POST   /api/login                 — Connexion
```

### Routes Protégées (Nécessitent token)

```
POST   /api/logout                — Déconnexion
GET    /api/me                    — Profil connecté
GET    /api/tests                 — List tous les tests
GET    /api/tests/{id}            — Détail test + questions
POST   /api/tests/{id}/submit     — Soumettre test
GET    /api/historique            — Historique sessions
POST   /api/results               — Enregistrer résultat
GET    /api/results               — List résultats user
GET    /api/results/evolution     — Evolution temporelle
```

**Pour chaque route :** voir docs/API.md du front (Lerneuro/)

---

## 👨‍💻 Développement

### Structure du Projet

```
lerneuro-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── TestController.php
│   │   │       └── ResultController.php
│   │   └── Requests/                    (Validation)
│   ├── Models/
│   │   ├── User.php
│   │   ├── Test.php
│   │   ├── Question.php
│   │   ├── Answer.php
│   │   ├── TestSession.php
│   │   ├── UserAnswer.php
│   │   ├── Result.php
│   │   └── Consent.php
│   └── Exceptions/
├── config/
│   ├── app.php
│   ├── database.php
│   ├── cors.php
│   └── sanctum.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── routes/
│   └── api.php                         (Les routes)
├── .env                                (Configuration)
├── .env.example
├── artisan                             (CLI Laravel)
├── composer.json
└── README.md
```

### Controllers

Tous dans `app/Http/Controllers/Api/` :

- **AuthController.php** — register, login, logout, me
- **TestController.php** — index, show, submit, historique
- **ResultController.php** — store, index, evolution

### Models

Tous dans `app/Models/` :

Chaque table SQL a un Model correspondant pour les relations ORM.

### Migrations

```bash
# Créer une migration
php artisan make:migration create_table_name

# Exécuter
php artisan migrate

# Rollback une
php artisan migrate:rollback
```

### Seeders

Pour remplir la DB avec données de test :

```bash
php artisan db:seed
```

---

## 🧪 Testing

### Test avec Postman

1. **Importe la collection** (à créer)
2. **Variable d'env :**
   ```
   {{base_url}} = http://127.0.0.1:8000
   {{token}} = (après login)
   ```
3. **Routes publiques** (pas besoin de token)
4. **Routes protégées** → Header `Authorization: Bearer {{token}}`

Voir **docs/API.md** pour exemples complets.

---

## 🔐 Sécurité

### Password Hashing

Laravel utilise **bcrypt** par défaut :

```php
$user->password = Hash::make('password');
```

### API Tokens (Sanctum)

```php
// Créer token (après login)
$token = $user->createToken('auth_token')->plainTextToken;

// Protéger une route
Route::middleware('auth:sanctum')->group(function () {
    // ...
});

// Récupérer l'user connecté
$user = auth('sanctum')->user();
```

### RPPS Validation

11 chiffres, regex :

```php
'rpps' => 'regex:/^[0-9]{11}$/'
```

---

## 📞 Troubleshooting

### "SQLSTATE[HY000] [2002] No such file or directory"

**Problème :** MySQL ne répond pas

**Solution :**
```bash
# Vérifier que MAMP est lancé
# Vérifier port : 8889 (pas 3306)
# Dans .env :
DB_PORT=8889
```

---

### "Class 'App\Models\User' not found"

**Problème :** Autoload Composer cassé

**Solution :**
```bash
composer dump-autoload
```

---

### "The CORS policy blocks this request"

**Problème :** Frontend ≠ Backend origin

**Solution :**
```env
# Dans .env backend
SANCTUM_STATEFUL_DOMAINS=localhost:5173

# Dans config/cors.php
'allowed_origins' => ['http://localhost:5173']
```

---

### Migrations ne s'exécutent pas

**Problème :** Table migrations existe pas

**Solution :**
```bash
# Réinitialise tout
php artisan migrate:fresh

# Ou simplement relance
php artisan migrate
```

---

## 📡 Déploiement

### Production Checklist

- [ ] `APP_DEBUG=false`
- [ ] `APP_ENV=production`
- [ ] `.env` sécurisé (pas en git)
- [ ] `composer install --no-dev`
- [ ] `php artisan config:cache`
- [ ] `php artisan route:cache`
- [ ] HTTPS activé (SSL)
- [ ] Rate limiting configuré
- [ ] Logs monitored

---

## 📚 Ressources

- **Laravel Docs:** https://laravel.com/docs
- **Sanctum API Auth:** https://laravel.com/docs/sanctum
- **Eloquent ORM:** https://laravel.com/docs/eloquent
- **API Documentation:** ../Lerneuro/docs/API.md

---

## 👥 Team

| Rôle | Personne |
|------|----------|
| Full-Stack | Eric Schmoelzlin|
| DevOps | CI/CD  |

---

## 📝 Version

- **v1.0** — Phase 1 complète
- **Last Updated:** 2026-07-09

---

**Projet EURL LerNumerique — Tous droits réservés** ⚖️

---

## 🚀 Next Steps

1. ✅ API fonctionnelle
2. 🔄 Frontend connecté (Lerneuro/)
3. ⏳ Tests unitaires (Phase 2)
4. ⏳ Documentation Swagger (Phase 2)
5. ⏳ Déploiement production (Phase 3)

**Questions ?** Consulte ce README ou la doc API (Lerneuro/docs/API.md).