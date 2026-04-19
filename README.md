# 🏋️ GymPro — Mini-Système de Gestion de Salle de Sport

Application web développée avec **Symfony 6**, **Doctrine ORM**, **Twig** et **Bootstrap 5**.

---

## 📋 Fonctionnalités

| Module | Fonctionnalités |
|---|---|
| **Membres** | Lister, Ajouter, Modifier, Voir détails, Supprimer |
| **Abonnements** | Lister, Créer, Modifier, Voir détails, Supprimer |
| **Coachs** | Lister, Ajouter, Modifier, Voir détails, Supprimer |
| **Tableau de bord** | Statistiques générales + derniers inscrits |

### Relations
- Un **Membre** peut avoir un **Abonnement** (OneToOne)
- Un **Coach** encadre plusieurs **Membres** (OneToMany)

---

## ⚙️ Prérequis

- **PHP** >= 8.1
- **Composer** >= 2.x
- **MySQL** >= 5.7 ou **MariaDB** >= 10.3
- **Symfony CLI** (optionnel, recommandé)

---

## 🚀 Installation

### 1. Extraire le projet

```bash
unzip gym_management.zip -d gym_management
cd gym_management
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer la base de données

Éditez le fichier **`.env`** à la racine et ajustez la ligne `DATABASE_URL` :

```env
# Format MySQL :
DATABASE_URL="mysql://VOTRE_USER:VOTRE_MOT_DE_PASSE@127.0.0.1:3306/gym_management?serverVersion=8.0&charset=utf8mb4"

# Exemple avec root sans mot de passe (développement local) :
DATABASE_URL="mysql://root:@127.0.0.1:3306/gym_management?serverVersion=8.0&charset=utf8mb4"
```

### 4. Créer la base de données

```bash
php bin/console doctrine:database:create
```

### 5. Exécuter les migrations

```bash
php bin/console doctrine:migrations:migrate
```

Confirmez avec `yes` lorsque demandé.

### 6. (Optionnel) Charger les données de démonstration

> Nécessite d'installer le bundle fixtures :
> ```bash
> composer require --dev doctrine/doctrine-fixtures-bundle
> ```

```bash
php bin/console doctrine:fixtures:load
```

Cela crée : 3 coachs, 6 abonnements et 6 membres avec des données réalistes.

---

## ▶️ Lancer le serveur

### Avec Symfony CLI (recommandé)

```bash
symfony serve
```

Accédez à : **http://127.0.0.1:8000**

### Avec le serveur PHP intégré

```bash
php -S 127.0.0.1:8000 -t public/
```

---

## 🗂️ Structure du projet

```
gym_management/
├── config/
│   ├── bundles.php
│   ├── routes.yaml
│   ├── services.yaml
│   └── packages/
│       ├── doctrine.yaml
│       ├── doctrine_migrations.yaml
│       ├── framework.yaml
│       ├── monolog.yaml
│       ├── twig.yaml
│       └── validator.yaml
├── migrations/
│   └── Version20240101000000.php   ← Migration initiale
├── public/
│   └── index.php                   ← Point d'entrée
├── src/
│   ├── Controller/
│   │   ├── HomeController.php      ← Tableau de bord
│   │   ├── MembreController.php    ← CRUD Membres
│   │   ├── AbonnementController.php← CRUD Abonnements
│   │   └── CoachController.php     ← CRUD Coachs
│   ├── DataFixtures/
│   │   └── AppFixtures.php         ← Données de démo
│   ├── Entity/
│   │   ├── Membre.php
│   │   ├── Abonnement.php
│   │   └── Coach.php
│   ├── Form/
│   │   ├── MembreType.php
│   │   ├── AbonnementType.php
│   │   └── CoachType.php
│   ├── Repository/
│   │   ├── MembreRepository.php
│   │   ├── AbonnementRepository.php
│   │   └── CoachRepository.php
│   └── Kernel.php
├── templates/
│   ├── base.html.twig              ← Layout principal avec navbar
│   ├── home/
│   │   └── index.html.twig         ← Tableau de bord
│   ├── membre/
│   │   ├── index.html.twig         ← Liste des membres
│   │   ├── new.html.twig           ← Formulaire d'ajout
│   │   ├── edit.html.twig          ← Formulaire de modification
│   │   └── show.html.twig          ← Détail d'un membre
│   ├── abonnement/
│   │   ├── index.html.twig
│   │   ├── new.html.twig
│   │   ├── edit.html.twig
│   │   └── show.html.twig
│   └── coach/
│       ├── index.html.twig
│       ├── new.html.twig
│       ├── edit.html.twig
│       └── show.html.twig
├── .env                            ← Variables d'environnement
├── .gitignore
└── composer.json
```

---

## 🛣️ Routes disponibles

| URL | Nom | Description |
|---|---|---|
| `/` | `app_home` | Tableau de bord |
| `/membre/` | `membre_index` | Liste des membres |
| `/membre/new` | `membre_new` | Ajouter un membre |
| `/membre/{id}` | `membre_show` | Détails d'un membre |
| `/membre/{id}/edit` | `membre_edit` | Modifier un membre |
| `/membre/{id}/delete` | `membre_delete` | Supprimer un membre (POST) |
| `/abonnement/` | `abonnement_index` | Liste des abonnements |
| `/abonnement/new` | `abonnement_new` | Créer un abonnement |
| `/abonnement/{id}` | `abonnement_show` | Détails d'un abonnement |
| `/abonnement/{id}/edit` | `abonnement_edit` | Modifier un abonnement |
| `/abonnement/{id}/delete` | `abonnement_delete` | Supprimer un abonnement (POST) |
| `/coach/` | `coach_index` | Liste des coachs |
| `/coach/new` | `coach_new` | Ajouter un coach |
| `/coach/{id}` | `coach_show` | Détails d'un coach |
| `/coach/{id}/edit` | `coach_edit` | Modifier un coach |
| `/coach/{id}/delete` | `coach_delete` | Supprimer un coach (POST) |

---

## 🛠️ Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Voir toutes les routes
php bin/console debug:router

# Créer une nouvelle migration après modification d'entité
php bin/console make:migration

# Appliquer les migrations
php bin/console doctrine:migrations:migrate

# Vérifier le mapping Doctrine
php bin/console doctrine:schema:validate

# Voir les services disponibles
php bin/console debug:container
```

---

## 🎨 Technologies utilisées

| Technologie | Version | Rôle |
|---|---|---|
| PHP | >= 8.1 | Langage serveur |
| Symfony | 6.3 | Framework principal |
| Doctrine ORM | 2.x | Gestion base de données |
| Twig | 3.x | Moteur de templates |
| Bootstrap | 5.3 | Interface utilisateur |
| Bootstrap Icons | 1.11 | Icônes |
| MySQL / MariaDB | 5.7+ | Base de données |

---

## 📝 Notes de développement

- Les **suppressions** utilisent des tokens CSRF pour la sécurité
- La suppression d'un **coach** désassigne automatiquement ses membres
- La suppression d'un **abonnement** désassigne automatiquement le membre lié
- Les **abonnements expirés** sont affichés en rouge dans les listes
- Le tableau de bord affiche les 5 derniers membres inscrits
- La validation des formulaires est gérée côté serveur (Symfony Validator)

---

## 👤 Auteur

Projet généré avec **Symfony 6** pour la gestion d'une salle de sport.
