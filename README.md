# Billet.ma

Plateforme de billetterie pour découvrir des événements et permettre aux organisateurs de proposer leurs événements à l’administration pour validation.

## Prérequis

- PHP 8.3 ou plus récent
- Composer
- SQLite (extension PHP `pdo_sqlite` activée)
- Node.js et npm sont facultatifs pour la version actuelle de l’interface

## Installation pour les membres du groupe

Depuis le dossier du projet :

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Sur PowerShell, si `copy` ne fonctionne pas :

```powershell
Copy-Item .env.example .env
```

Créer le fichier SQLite et les tables :

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate
php artisan storage:link
```

Lancer le serveur local :

```bash
php artisan serve
```

Puis ouvrir <http://127.0.0.1:8000>.

> Chaque membre crée son propre `.env` local. Ne partagez pas ce fichier et ne mettez jamais de clés Stripe dans GitHub. Les clés de test sont des secrets liés au compte qui les a créées.

## Espace organisateur

Créer un compte depuis **Créer un compte**, choisir **Organisateur**, puis ouvrir **Mon espace organisateur**. Le formulaire permet de proposer un événement, ajouter ses informations et définir plusieurs types de billets. Les propositions sont enregistrées avec le statut `pending` pour validation.

## État actuel

- Page d’accueil responsive et pages de création de compte / connexion.
- Création de compte et authentification Laravel.
- Espace organisateur avec formulaire de proposition d’événement, affiche, tarifs et quantités.
- Enregistrement des événements en attente de validation.

La modération par l’administration, la réservation, le paiement Stripe et les QR codes restent à développer.
