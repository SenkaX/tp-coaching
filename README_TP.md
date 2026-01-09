# TP Symfony - Coaching
## 📁 Structure du Projet

```
src/
├── Controller/
│   ├── AdminController.php      # Dashboard admin
│   ├── CoachController.php      # CRUD Coach
│   ├── HomeController.php       # Page d'accueil
│   ├── LoginController.php      # Authentification
│   ├── ProgrammeController.php  # CRUD Programme
│   ├── SessionController.php    # CRUD Session
│   └── UserController.php       # Profil utilisateur
├── Entity/
│   ├── Coach.php
│   ├── Programme.php
│   ├── Review.php
│   ├── Session.php
│   └── User.php
├── EventListener/
│   └── BannedUserListener.php   # Bloque les utilisateurs bannis
├── Form/
│   ├── CoachType.php
│   ├── ProgrammeType.php
│   └── SessionType.php
├── Repository/
│   ├── CoachRepository.php
│   ├── ProgrammeRepository.php
│   ├── ReviewRepository.php
│   ├── SessionRepository.php
│   └── UserRepository.php
└── DataFixtures/
    └── AppFixtures.php          # Données de test
```

---

## 🚀 Installation et Lancement

### 1. Installation des dépendances
```bash
composer install
```

### 2. Configuration de la base de données
```bash
# Base SQLite (déjà configurée)
php bin/console doctrine:migrations:migrate
```

### 3. Charger les fixtures
```bash
php bin/console doctrine:fixtures:load
```

### 4. Lancer le serveur
```bash
symfony server:start -d
# OU
php -S localhost:8000 -t public/
```

### 5. Accéder au site
Ouvrir : http://localhost:8000

---

## 🔐 Comptes de Test

| Rôle | Email | Mot de passe | Accès |
|------|-------|--------------|-------|
| ADMIN | admin@tpcoaching.com | admin123 | Tout le site + administration |
| USER | marie@example.com | password | Réservation de séances, profil |
| COACH | jean.dupuis@tpcoaching.com | coach123 | Dashboard coach + droits user |
| BANNED | banned@example.com | password | Bloqué sur toutes les pages |

---

## ✨ Fonctionnalités Principales

### Page d'Accueil
- Présentation des meilleurs coachs
- Liste des programmes disponibles
- Avis clients récents
- Call-to-action selon l'état de connexion

### Espace Utilisateur
- Profil personnel avec statistiques
- Réservation de séances
- Historique des séances (passées/à venir)
- Consultation des coachs et programmes

### Espace Admin
- Dashboard avec statistiques globales
- Gestion complète des coachs (CRUD)
- Gestion complète des programmes (CRUD)
- Vue d'ensemble des séances

### Espace Coach
- Dashboard personnel
- Statistiques de performance
- Liste des séances programmées
- Avis clients reçus

### Sécurité
- Utilisateurs bannis bloqués automatiquement
- Routes protégées par rôle
- Formulaires sécurisés avec CSRF
- Messages d'erreur et de succès

---