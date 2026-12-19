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

## Paiements Stripe en mode test

Ajoutez les clés du mode test dans votre fichier `.env` local (jamais dans GitHub) :

```dotenv
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

Les utilisateurs connectés peuvent réserver 1 à 10 billets d’un événement publié. Le paiement passe par Stripe Checkout en MAD. Les places sont réservées pendant 30 minutes et la confirmation est vérifiée côté serveur auprès de Stripe. Après avoir ajouté la configuration, exécutez `php artisan migrate` pour créer les tables de réservation. Le projet local doit être accessible via l’URL indiquée dans `APP_URL`.

> Chaque membre crée son propre `.env` local. Ne partagez pas ce fichier et ne mettez jamais de clés Stripe dans GitHub. Les clés de test sont des secrets liés au compte qui les a créées.

## Espace organisateur

Créer un compte depuis **Créer un compte**, choisir **Organisateur**, puis ouvrir **Mon espace organisateur**. Le formulaire permet de proposer un événement, ajouter ses informations et définir plusieurs types de billets. Les propositions sont enregistrées avec le statut `pending` pour validation.

## Espace administration

L’administration est accessible à un compte dont le rôle est `admin`. Les deux administratrices doivent d’abord créer chacune un compte normal, puis une personne qui gère le projet leur attribue ce rôle dans le terminal :

```powershell
php artisan tinker
```

Dans Tinker, exécutez une commande par adresse e-mail :

```php
$user = App\Models\User::where('email', 'admin1@example.com')->firstOrFail();
$user->is_admin = true;
$user->save();
$user = App\Models\User::where('email', 'admin2@example.com')->firstOrFail();
$user->is_admin = true;
$user->save();
exit
```

Remplacez les adresses d’exemple par celles des deux comptes. Ensuite, elles se connectent normalement et ouvrent **Administration** depuis l’accueil. L’inscription publique ne permet pas de choisir le rôle admin.

## État actuel

- Page d’accueil responsive et pages de création de compte / connexion.
- Création de compte et authentification Laravel.
- Espace organisateur avec formulaire de proposition d’événement, affiche, tarifs et quantités.
- Enregistrement des événements en attente de validation.
- Paiement Stripe Checkout en mode test, sous réserve de configurer les clés et d’exécuter les migrations.
- Espace d’administration protégé pour accepter ou refuser les événements en attente.
- QR unique pour chaque billet payé, page « Mes billets » et scanner pour marquer chaque billet comme utilisé une seule fois.

Le scanner est accessible aux comptes administrateurs et aux organisateurs. La caméra du navigateur demande une origine sécurisée; sinon, le code peut être lu avec une application QR puis saisi dans le formulaire du scanner.
