# Guerre en Iran - Site d'Information

Site web d'information sur le conflit en Iran avec FrontOffice et BackOffice.

## Stack Technique

- **Backend** : PHP 8.2 natif + PDO
- **Base de données** : PostgreSQL 15
- **Serveur Web** : Apache 2.4
- **Conteneurisation** : Docker + Docker Compose

## Lancement rapide

```bash
# Cloner et se placer dans le dossier
cd guerre-iran

# Lancer les containers
docker-compose up -d --build

# Le site est accessible sur :
# - FrontOffice : http://localhost:8080
# - BackOffice  : http://localhost:8080/admin
# - Adminer     : http://localhost:8081
```

## Accès BackOffice

| Identifiant | Mot de passe |
|-------------|--------------|
| admin       | admin        |

## Accès Base de Données (Adminer)

- **Système** : PostgreSQL
- **Serveur** : db
- **Utilisateur** : postgres
- **Mot de passe** : secret
- **Base** : guerre_iran

## Commandes Docker utiles

```bash
# Démarrer
docker-compose up -d

# Arrêter
docker-compose down

# Voir les logs
docker-compose logs -f web

# Reconstruire
docker-compose up -d --build

# Supprimer tout (avec volumes)
docker-compose down -v
```

## Structure des URLs

| URL | Description |
|-----|-------------|
| `/` | Page d'accueil |
| `/article/slug-article` | Article individuel |
| `/categorie/slug-categorie` | Articles par catégorie |
| `/admin` | Dashboard admin |
| `/admin/articles` | Gestion articles |
