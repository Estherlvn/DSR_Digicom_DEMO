# DIGICOM DSR — Laravel Web Platform
**DIGICOM DSR** est une plateforme web permettant à une entreprise de gérer des projets et de soumettre des profils de candidats à ses clients via des propositions.  
Les clients peuvent consulter les propositions, donner un retour, et suivre l'avancement du processus.

## 📦 Stack technique

BACK-END
- **Laravel 12** : Framework PHP
- **Laravel Breeze** : Starter Kit d'authentification
- **MySQL** : Bases de données
- **PHP 8+** : Version PHP
  
FRONT-END  

- **Vite** : Build front
- **Node.js / NPM** : Outils de gestion des dépendances frontend
- **Alpine.js** : Librairie JS légère
- **Tailwind CSS** : Framework CSS



## Modèle Conceptuel de Données (MCD)

Le projet repose sur 6 entités principales, avec leurs attributs essentiels et les éventuelles clés étrangères :

---

### USER

| Champ         | Type     | Détail                                        |
|---------------|----------|-----------------------------------------------|
| `id_user`     | bigint   | Clé primaire (auto-incrémentée)               |
| `name`        | string   | Nom du compte utilisateur                     |
| `email`       | string   | Adresse e-mail (unique)                       |
| `password`    | string   | Mot de passe sécurisé                         |
| `role`        | enum     | Rôle : `admin` ou `client`                    |
| `contactName` | string   | Nom du contact (nullable — client uniquement) |
| `contactEmail`| string   | Email du contact (nullable — client uniquement) |

---

### PROJECT

| Champ              | Type     | Détail                              |
|--------------------|----------|-------------------------------------|
| `id_project`       | bigint   | Clé primaire                        |
| `projectName`      | string   | Nom du projet                       |
| `projectDate`      | date     | Date prévue de démarrage            |
| `projectDescription` | text   | Description détaillée               |
| `projectStatus`    | boolean  | Projet actif (`true`) ou non (`false`) |
| `created_by`       | foreign  | Référence vers `user.id_user` (admin) |
| `assigned_to`      | foreign  | Référence vers `user.id_user` (client) |

---

### NEED

| Champ       | Type   | Détail                                 |
|-------------|--------|----------------------------------------|
| `id_need`   | bigint | Clé primaire                           |
| `needName`  | string | Nom du besoin (ex : "Développeur PHP") |

---

### PROPOSAL

| Champ            | Type     | Détail                                     |
|------------------|----------|--------------------------------------------|
| `id_proposal`    | bigint   | Clé primaire                               |
| `proposalDate`   | date     | Date de soumission                         |
| `proposalStatus` | string   | `en attente`, `accepté`, `refusé`          |
| `proposalLink`   | string   | Lien d’accès à la proposition (si besoin)  |
| `project_id`     | foreign  | Projet concerné                            |
| `candidate_id`   | foreign  | Candidat proposé                           |
| `reviewed_by`    | foreign  | Client (user) qui examine la proposition   |
| `submitted_by`   | foreign  | Admin (user) qui soumet la proposition     |
| `need_id`        | foreign  | Besoin concerné                            |

---

### CANDIDATE

| Champ           | Type     | Détail                                 |
|------------------|----------|----------------------------------------|
| `id_candidate`   | bigint   | Clé primaire                           |
| `profileName`    | string   | Nom complet                            |
| `profileLocation`| string   | Localisation géographique               |
| `expertise`      | string   | Domaine d’expertise principal          |
| `skill`          | string   | Compétence(s) spécifique(s)            |
| `availability`   | date/bool| Date ou disponibilité immédiate        |
| `TJM`            | decimal  | Taux Journalier Moyen (€)              |
| `resume`         | string   | Fichier CV (PDF) stocké dans le système|

---

### FEEDBACK

| Champ           | Type    | Détail                                      |
|------------------|---------|---------------------------------------------|
| `id_feedback`    | bigint  | Clé primaire                                |
| `feedbackDate`   | date    | Date de soumission du retour                |
| `feedbackChoice` | string  | Nature du retour (`refusé`, `autre`, etc.)  |
| `comment`        | text    | Commentaire libre (obligatoire si refus)    |
| `proposal_id`    | foreign | Lié à la proposition concernée (unique)     |

---

**Relations principales résumées :**

- Un **admin** crée des **projets**
- Un **client** est assigné à des **projets**
- Un **projet** contient des **besoins**
- Un **besoin** peut recevoir plusieurs **propositions**
- Une **proposition** contient un **candidat**
- Une **proposition** peut être **acceptée ou refusée**, avec un **feedback** s’il y a refus

---

## Structure des rôles

| Rôle   | Accès                                                             |
|--------|-------------------------------------------------------------------|
| `admin`  | Créer projets, besoins, candidats, soumettre des propositions   |
| `client` | Consulter ses projets, voir les propositions, accepter/refuser  |

La séparation des interfaces est assurée via des **middlewares** personnalisés (`CheckRole`).

---

## Authentification

**Le projet utilise Laravel Breeze :**
- Page de login et inscription
- Gestion de profil utilisateur
- Redirection vers l’interface en fonction du rôle (admin ou client)
- Sécurisation des routes via middleware (auth, verified, role) dans web.php

---

## Convention de nommage

- Les **vues Blade** sont rangées par dossier admin/, client/, shared/
- Les **composants Blade** sont placés dans resources/views/components
- Les **contrôleurs** sont dans App\Http\Controllers\Admin et Client
- Les **migrations** suivent la structure du MCD
- Utilisation de **FormRequest** pour chaque entité

## 🗂️ Arborescence du projet  

DIGICOM-DSR/  
├── app/  
│   └── Http/  
│       ├── Controllers/  
│       │   ├── Admin/  
│       │   ├── Auth/  
│       │   ├── Client/  
│       │   └── Controller.php  
│       ├── Middleware/  
│       │   └── CheckRole.php  
│       └── Requests/  
├── bootstrap/  
├── config/  
├── database/  
├── lang/  
├── node_modules/  
├── public/  
├── resources/  
│   ├── css/  
│   ├── js/  
│   └── views/  
│       ├── admin/  
│       ├── auth/  
│       ├── client/  
│       ├── components/  
│       ├── layouts/  
│       ├── profile/  
│       ├── shared/  
│       └── dashboard.blade.php  
├── routes/  
│   ├── auth.php  
│   ├── console.php  
│   └── web.php  
├── storage/  


### Authentification

- Laravel Breeze (stack Blade)
- Middleware `auth` en place

### Interface utilisateur

- Page d'Inscription/Connexion
- Dashboard protégé (accessible uniquement après login)


## ⚙️ Lancer le projet

#### Cloner le dépôt
```bash
git clone https://github.com/Estherlvn/Digicom_DSR.git
```
```bash
cd Digicom_DSR
```
#### Installer les dépendances backend
```bash
composer install
```
#### Installer les dépendances frontend
```bash
npm install
```
#### Générer une clé de chiffrement unique pour l'application Laravel
```bash
php artisan key:generate
```
#### Lancer les migrations de la base de données (nécessite que la BDD soit configurée dans .env)
```bash
php artisan migrate
```
#### Compiler les assets front (JS/CSS) avec Vite
```bash
npm run dev
```
#### Lancer le serveur Laravel
```bash
php artisan serve
```
