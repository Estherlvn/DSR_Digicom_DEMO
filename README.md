# Digicom DSR — Digital Sales Room

Application web Laravel qui permet aux commerciaux d'une ESN de **proposer des profils de consultants à leurs clients**, et aux clients d'**y répondre en ligne** : accepter un profil en fixant un rendez-vous avec le commercial, ou le refuser en indiquant la raison.

> 🎯 **Démo en ligne :**  https://dsr-platform-demo.alwaysdata.net/
> Connexion en un clic, sans identifiant : « Je suis commercial » ou « Je suis client ».

---

## Contexte

Projet réalisé en 2025 lors de mon stage chez **Digicom**, une ESN, pour le titre professionnel *Développeur web full stack*.
En 2026, je l'ai repris pour mon portfolio : corrections de sécurité, refonte de plusieurs écrans, données fictives et **mode démo** pour pouvoir l'exposer publiquement.

## Fonctionnalités

### Espace commercial
- **Tableau de bord** avec les statistiques des propositions
- Gestion des **clients** (bannière, contact), des **projets** et des **candidats** (CV, TJM, disponibilité)
- Création de **propositions** : un candidat proposé à un client pour un besoin précis
- Gestion des **réclames**, des encarts promotionnels affichés aux clients

### Espace client
- Liste des propositions reçues, regroupées par projet et par besoin, avec un résumé par statut
- Détail d'une proposition : consultation et téléchargement du CV
- **Accepter** un profil en choisissant un rendez-vous avec le commercial, ou le **refuser** avec une raison

### Lien public
- Chaque proposition peut être envoyée au client par un **lien unique**, consultable sans compte
- Le token est stocké **haché (SHA-256)** en base, et l'accès demande la saisie d'une adresse e-mail

## Mode démo

Activé avec `DEMO_MODE=true` dans le fichier `.env`, il permet d'exposer l'application sans risque :

- **Connexion en un clic** au compte commercial, ou à l'un des clients au choix
- **Lecture seule** : tous les écrans restent visibles, mais les formulaires sont désactivés et le serveur refuse toute écriture
- **Réponses simulées** : un visiteur peut accepter ou refuser une proposition. Sa réponse est gardée dans sa session uniquement (`App\Support\DemoSimulation`), la base ne change jamais
- **Données entièrement fictives** : entreprises, contacts et candidats inventés
- Un test automatique appelle **chaque route d'écriture** de l'application et vérifie que la base reste identique

## Stack technique

| Côté | Technologies |
|---|---|
| Back-end | PHP 8.2+, **Laravel 12**, Laravel Breeze (authentification), Livewire |
| Base de données | MySQL / MariaDB |
| Front-end | Blade, **Tailwind CSS**, Alpine.js, Vite |
| Tests | **Pest** : 42 tests (sécurité, rôles, mode démo) |

## Sécurité et bonnes pratiques

- **Rôles** `admin` (commercial) et `client`, séparés par un middleware (`CheckRole`)
- **Policy** (`ProposalPolicy`) : un client ne voit et ne traite que ses propres propositions, une seule fois
- Validation des formulaires par des **FormRequest**
- Inscription publique désactivée : les comptes clients sont créés par le commercial
- URL en français (`/admin/propositions/creer`), noms de routes inchangés dans le code

## Modèle de données

```mermaid
erDiagram
    USERS ||--o{ PROJECTS : "crée (admin)"
    USERS ||--o{ PROJECTS : "est assigné (client)"
    PROJECTS ||--o{ PROPOSALS : contient
    CANDIDATES ||--o{ PROPOSALS : "est proposé dans"
    USERS ||--o{ PROPOSALS : "soumet (admin) / examine (client)"
    PROPOSALS ||--o| FEEDBACKS : "reçoit si refus"
    PROPOSALS ||--o{ PROPOSAL_VISITS : "est consultée via le lien public"

    USERS {
        bigint id
        string name
        string email
        string role "admin ou client"
        string contactName
        string contactEmail
        string banner
    }
    PROJECTS {
        bigint id
        string projectName
        date projectDate
        text projectDescription
        boolean projectStatus
    }
    CANDIDATES {
        bigint id
        string profileName
        string profileLocation
        string expertise
        string skill
        decimal TJM
        string resume "CV en PDF"
    }
    PROPOSALS {
        bigint id
        string need "besoin du client"
        date proposalDate
        string proposalStatus "en attente, accepté, refusé"
        datetime appointment
        string proposalToken "haché SHA-256"
    }
    FEEDBACKS {
        bigint id
        string feedbackChoice
        text comment
        date feedbackDate
    }
    PROPOSAL_VISITS {
        bigint id
        string visitEmail
        datetime visitDate
    }
```

La table `reclames` (image, lien, étiquette) est indépendante.

## Installer le projet en local

Prérequis : PHP 8.2+, Composer, Node.js et MySQL (par exemple avec [Laragon](https://laragon.org) sous Windows).

```bash
git clone https://github.com/Estherlvn/DSR_Digicom_DEMO.git
cd DSR_Digicom_DEMO
composer install
npm install
cp .env.example .env          # sous Windows : copy .env.example .env
php artisan key:generate
```

Créez une base `digicom_dsr` (voir `.env`), puis :

```bash
php artisan migrate --seed    # tables + données de démo
php artisan storage:link
npm run dev                   # dans un premier terminal
php artisan serve             # dans un second terminal
```

Ouvrez ensuite http://127.0.0.1:8000.

**Comptes de démo** (mot de passe : `password`) : `admin@digicom.test` pour le commercial, `client@digicom.test` pour le client.
Pour activer le mode démo, ajoutez `DEMO_MODE=true` au fichier `.env`. Pour revenir aux données d'origine : `php artisan demo:reset`.

Lancer les tests :

```bash
php artisan test
```

---

Réalisé par **Esther LedLev**, UI designer et développeuse full stack.
