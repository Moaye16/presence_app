# Gestion des présences

![Version](https://img.shields.io/badge/version-1.0-blue)

Application web de gestion des étudiants et de suivi des présences, développée avec Laravel.

## Présentation du projet

Gestion des présences est une application web destinée aux professeurs. Elle permet de gérer une liste d'étudiants, d'enregistrer leurs présences et de consulter leur historique.

Le projet est actuellement dans sa **version 1.0 (V1)**, qui constitue une première version fonctionnelle de l'application.

## Fonctionnalités de la V1

La version 1.0 propose les fonctionnalités suivantes :

### Authentification
- Création d'un compte professeur.
- Connexion et déconnexion.
- Protection des pages réservées aux utilisateurs connectés.

### Gestion des étudiants
- Ajouter un étudiant.
- Afficher la liste des étudiants.
- Consulter les informations d'un étudiant.
- Modifier les informations d'un étudiant.
- Supprimer un étudiant.
- Gestion des étudiants propre à chaque compte professeur.

### Gestion des présences
- Effectuer l'appel des étudiants.
- Enregistrer les présences par date.
- Définir le statut de chaque étudiant :
  - Présent
  - Absent
  - Retard
- Modifier un enregistrement de présence pour un étudiant et une date déjà enregistrés.

### Historique
- Rechercher les présences par date.
- Consulter les étudiants et leurs statuts pour la date sélectionnée.

## Technologies utilisées

- **Backend :** PHP 8.2, Laravel 12
- **Frontend :** Blade, Tailwind CSS
- **Base de données :** SQLite
- **Outils :** Visual Studio Code, Composer, Node.js et Git

## Installation

### 1. Cloner le projet

```bash
git clone URL_DU_DEPOT
```

### 2. Accéder au dossier

```bash
cd presence_app
```

### 3. Installer les dépendances PHP

```bash
composer install
```

### 4. Configurer l'environnement

```bash
copy .env.example .env
```

### 5. Générer la clé de l'application

```bash
php artisan key:generate
```

### 6. Configurer SQLite

Créer le fichier `database.sqlite` dans le dossier `database`, puis vérifier la configuration SQLite dans `.env`.

### 7. Exécuter les migrations

```bash
php artisan migrate
```

### 8. Installer les dépendances JavaScript

```bash
npm install
```

### 9. Compiler les fichiers frontend

```bash
npm run build
```

### 10. Lancer le serveur

```bash
php artisan serve
```

L'application sera accessible à l'adresse :

http://127.0.0.1:8000

## Évolutions futures

Les prochaines versions pourront intégrer de nouvelles fonctionnalités, notamment :

- Des statistiques sur les présences et les absences.
- Des exports des feuilles de présence en PDF ou Excel.
- Une gestion plus avancée des séances et des classes.
- Des filtres et recherches supplémentaires.

## Auteur

**Kadio Moaye Emmanuel**

Étudiant en 2ème année de Génie Informatique.
- GitHub : [Moaye16](https://github.com/Moaye16)

Développé dans le cadre d'un projet d'apprentissage de Laravel.
