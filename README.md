# Gestion des Étudiants - Application Laravel

Une application web moderne pour la gestion des étudiants avec authentification Firebase, upload de photos et interface utilisateur intuitive.

## Fonctionnalités

- **Authentification sécurisée** avec Firebase
- **CRUD complet** des étudiants
- **Upload de photos de profil**
- **Interface moderne** avec Tailwind CSS
- **Design responsive** (mobile/desktop)
- **Pagination** des listes d'étudiants
- **Statistiques** en temps réel
- **Sécurité** avec validation Laravel
- **Réinitialisation de mot de passe** via Firebase

## Technologies Utilisées

- **Backend** : Laravel 10, PHP 8.1+
- **Frontend** : Tailwind CSS, Alpine.js
- **Base de données** : MySQL
- **Authentification** : Firebase Authentication
- **Stockage fichiers** : Laravel Filesystem
- **Développement** : Vite, npm

## Installation

### Prérequis

- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js 18+
- npm ou yarn
- Un projet Firebase configuré

### 1. Cloner le projet
```bash
git clone [url-du-projet]
cd gestion-etudiants
```

### 2. Installer les dépendances PHP
```bash
composer install
```

### 3. Installer les dépendances JavaScript
```bash
npm install
```

### 4. Configurer l'environnement
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configurer la base de données
Dans `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_etudiants
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Configurer Firebase
1. Créez un projet sur [Firebase Console](https://console.firebase.google.com/)
2. Activez l'authentification Email/Password
3. Générez une clé de service
4. Placez le fichier `firebase-credentials.json` à la racine du projet
5. Configurez dans `.env` :
```env
FIREBASE_CREDENTIALS=firebase-credentials.json
FIREBASE_PROJECT_ID=votre-project-id
```

### 7. Migrations et données de test
```bash
php artisan migrate
php artisan db:seed
```

### 8. Lier le stockage
```bash
php artisan storage:link
```

### 9. Compiler les assets
```bash
npm run build
# Ou pour le développement :
npm run dev
```

### 10. Lancer le serveur
```bash
php artisan serve
```

Accédez à : http://localhost:8000

## Configuration Firebase

### Étapes détaillées :
1. **Créer un projet Firebase** :
   - Allez sur [Firebase Console](https://console.firebase.google.com/)
   - Cliquez sur "Ajouter un projet"
   - Suivez les étapes d'assistant

2. **Activer l'authentification** :
   - Dans le menu gauche : Build → Authentication
   - Cliquez sur "Get started"
   - Onglet "Sign-in method"
   - Activez "Email/Password"

3. **Obtenir les credentials** :
   - Project settings → Service accounts
   - Cliquez sur "Generate new private key"
   - Téléchargez le fichier JSON
   - Renommez-le en `firebase-credentials.json`
   - Placez-le à la racine du projet

## Structure du Projet

```
gestion-etudiants/
├── app/
│   ├── Http/Controllers/
│   │   ├── EtudiantController.php     # CRUD étudiants
│   │   └── Auth/
│   │       ├── ForgotPasswordController.php
│   │       └── ResetPasswordController.php
│   ├── Models/
│   │   └── Etudiant.php               # Modèle étudiant
│   └── Services/
│       └── FirebaseService.php         # Service Firebase
├── config/
│   └── firebase.php                   # Configuration Firebase
├── database/
│   ├── migrations/                    # Migrations
│   └── seeders/                       # Données de test
├── public/
│   └── storage/                       # Fichiers uploadés
├── resources/
│   └── views/
│       ├── etudiants/                 # Vues étudiants
│       │   ├── index.blade.php        # Liste
│       │   ├── create.blade.php       # Création
│       │   └── edit.blade.php         # Édition
│       └── auth/                      # Vues authentification
│           ├── forgot-password.blade.php
│           └── reset-password.blade.php
└── routes/
    └── web.php                        # Routes principales
```

## Interface Utilisateur

### Pages principales :
1. **Login** (`/login`) - Connexion utilisateur
2. **Liste étudiants** (`/etudiants`) - Tableau avec pagination
3. **Ajouter étudiant** (`/etudiants/create`) - Formulaire avec upload photo
4. **Modifier étudiant** (`/etudiants/{id}/edit`) - Formulaire d'édition
5. **Mot de passe oublié** (`/forgot-password`) - Demande de réinitialisation

## Sécurité

### Mesures implémentées :
- Authentification requise pour toutes les routes
- Validation des formulaires côté serveur
- Protection CSRF
- Hash des mots de passe (Firebase)
- Sécurité des fichiers uploadés
- Tokens de session régénérés

### Rôles et permissions :
- **Administrateur** : Accès complet CRUD
- **Utilisateur authentifié** : Accès aux fonctionnalités

## Utilisation

### 1. Connexion
1. Accédez à `http://localhost:8000`
2. Connectez-vous avec vos identifiants
3. Redirection vers la liste des étudiants

### 2. Gestion des étudiants
#### Ajouter un étudiant :
1. Cliquez sur "Ajouter un étudiant"
2. Remplissez le formulaire
3. Upload d'une photo (optionnel)
4. Cliquez sur "Ajouter l'étudiant"

#### Modifier un étudiant :
1. Dans la liste, cliquez sur "Modifier"
2. Modifiez les informations
3. Changez la photo si nécessaire
4. Cliquez sur "Mettre à jour"

#### Supprimer un étudiant :
1. Dans la liste, cliquez sur "Supprimer"
2. Confirmez la suppression

### 3. Réinitialisation mot de passe
1. Sur la page login, cliquez sur "Mot de passe oublié"
2. Entrez votre email
3. Recevez le lien par email
4. Créez un nouveau mot de passe

## Commandes Artisan

```bash
# Migrations
php artisan migrate
php artisan migrate:refresh --seed

# Cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Serveur de développement
php artisan serve

# Générer des données de test
php artisan db:seed
```

## Tests

```bash
# Exécuter les tests
php artisan test

# Tests spécifiques
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## Base de données

### Tables :
- **users** : Utilisateurs de l'application
- **etudiants** : Informations des étudiants
- **password_resets** : Réinitialisation de mots de passe
- **sessions** : Sessions utilisateurs
- **cache** : Cache de l'application

### Champs étudiants :
```sql
- id (primary key)
- appoge (unique)
- nom
- prenom
- email (unique)
- tel
- profile_photo (nullable)
- created_at
- updated_at
```

## Workflow de développement

### 1. Créer une branche
```bash
git checkout -b feature/nouvelle-fonctionnalite
```

### 2. Développer
```bash
# Activer le mode développement
npm run dev

# Lancer le serveur
php artisan serve
```

### 3. Tester
```bash
php artisan test
npm run build
```

### 4. Commit et push
```bash
git add .
git commit -m "Description des changements"
git push origin feature/nouvelle-fonctionnalite
```

## Bonnes pratiques implémentées

### Code :
- MVC architecture
- Service layer pattern
- Repository pattern (prêt pour extension)
- Form request validation
- Dependency injection

### Sécurité :
- Protection XSS
- Protection CSRF
- Input sanitization
- File upload validation
- Secure session management

### Performance :
- Pagination pour les grandes listes
- Lazy loading des images
- Cache configuration
- Optimized assets

## Contribution

1. Fork le projet
2. Créez votre branche (`git checkout -b feature/amazing-feature`)
3. Commit vos changements (`git commit -m 'Add amazing feature'`)
4. Push vers la branche (`git push origin feature/amazing-feature`)
5. Ouvrez une Pull Request