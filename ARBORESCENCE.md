# Arborescence du Projet "Guerre en Iran"

Structure séparée **FrontOffice** / **BackOffice**

```
guerre-iran/
│
├── docker-compose.yml          # Orchestration Docker
├── Dockerfile                  # Image PHP/Apache
├── README.md                   # Documentation
│
├── config/
│   ├── config.php              # Configuration générale
│   └── database.php            # Configuration PostgreSQL
│
├── database/
│   └── init.sql                # Script d'initialisation BDD
│
├── src/                        # Code source partagé
│   ├── Database.php            # Connexion PDO Singleton
│   ├── Router.php              # Routeur PHP natif
│   ├── helpers.php             # Fonctions utilitaires
│   │
│   └── Models/
│       ├── Article.php         # CRUD Articles
│       ├── Category.php        # Gestion Catégories
│       └── User.php            # Authentification
│
├── frontoffice/                # ===== SITE PUBLIC =====
│   ├── public/
│   │   ├── index.php           # Front Controller
│   │   ├── .htaccess           # URL Rewriting
│   │   │
│   │   ├── assets/
│   │   │   ├── css/style.css
│   │   │   ├── js/main.js
│   │   │   └── images/
│   │   │
│   │   └── uploads/            # Images articles
│   │
│   └── templates/
│       ├── partials/
│       │   ├── header.php
│       │   ├── footer.php
│       │   └── article_card.php
│       │
│       └── pages/
│           ├── home.php
│           ├── article.php
│           ├── category.php
│           └── 404.php
│
└── backoffice/                 # ===== ADMINISTRATION =====
    ├── public/
    │   ├── index.php           # Dashboard
    │   ├── login.php           # Connexion
    │   ├── logout.php          # Déconnexion
    │   │
    │   ├── articles/
    │   │   ├── index.php       # Liste articles
    │   │   ├── create.php      # Créer
    │   │   ├── edit.php        # Modifier
    │   │   └── delete.php      # Supprimer
    │   │
    │   └── assets/
    │       └── css/admin.css
    │
    └── templates/
```

## Stack Technique

| Composant | Technologie |
|-----------|-------------|
| Backend | PHP 8.2 natif + PDO |
| Base de données | PostgreSQL 15 |
| Serveur Web | Apache 2.4 + mod_rewrite |
| Conteneurisation | Docker + Docker Compose |

## URLs

| URL | Description |
|-----|-------------|
| http://localhost:8080 | FrontOffice (site public) |
| http://localhost:8080/admin | BackOffice (administration) |
| http://localhost:8082 | Adminer (gestion BDD) |

## Identifiants BackOffice

- **Login** : `admin`
- **Mot de passe** : `admin`

## Lancement

```bash
docker-compose down -v
docker-compose up -d --build
```
