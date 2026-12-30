# Maison Sève — Réservation de tables & commande en ligne

Application web complète pour un restaurant gastronomique moderne, développée en binôme (**Bouyala & Benchinech**) en **PHP 8**, **MySQL (PDO)**, **HTML5**, **CSS3** et **JavaScript sans framework**, selon une architecture **MVC** légère.

Compatible directement avec **XAMPP** en local et **InfinityFree** en hébergement mutualisé : **aucun Node.js, aucun Composer, aucune étape de build**.

---

## Fonctionnalités principales

### Espace client & visiteur
- **Accueil gastronomique** : présentation de la maison, plats signatures, horaires et appels à l'action (*Réserver une table*, *Commander*).
- **Menu par catégories** (*Entrées, Plats principaux, Desserts, Boissons*) : seuls les plats **disponibles** apparaissent, filtrage par catégorie, recherche rapide et **page de détail** (allergènes, description complète, suggestions).
- **Panier de commande** : ajout, modification des quantités (`-` / `+`), suppression, vidage et calcul automatique des sous-totaux et du total (recalculé côté serveur depuis la base de données).
- **Validation de commande** : choix **retrait sur place** ou **livraison** (avec frais configurables), **paiement sur place / à la réception**, récapitulatif complet, **numéro de confirmation** (`CMD-...`) et **page de suivi du statut**.
- **Réservation de tables** : sélection de la date, du nombre de convives et d'un **créneau disponible en temps réel**, coordonnées, vérification de disponibilité côté serveur, attribution automatique de la plus petite table adaptée, récapitulatif, numéro (`RES-...`) et **annulation** (qui libère immédiatement la table).
- **Compte client** : inscription, connexion, déconnexion, modification du profil, changement de mot de passe et historique des commandes et réservations.
- **E-mail de confirmation non bloquant** : tentative d'envoi via `mail()` et journalisation automatique dans `app/logs/emails.log` si le serveur SMTP local n'est pas configuré.

### Espace administrateur
- **Tableau de bord** : recettes encaissées, chiffre d'affaires commandes, ventes du jour, graphique CSS des 7 derniers jours, plats les plus commandés, dernières commandes et prochaines réservations.
- **Gestion des commandes** : filtrage par statut, détail des articles, mise à jour du statut de préparation et du statut de paiement (`en_attente` / `paye` / `annule`).
- **Gestion des réservations** : filtrage par statut/date/recherche, changement de statut et attribution manuelle d'une table.
- **CRUD Plats & Catégories** : ajout, édition, bascule disponible/indisponible, suppression et téléversement sécurisé d'image (JPG/PNG/WEBP ≤ 3 Mo).
- **CRUD Tables du restaurant** : numéro unique, capacité, zone (*salle, terrasse, salon*), statut (*active / maintenance*).
- **Horaires & Créneaux** : horaires d'ouverture jour par jour et activation/ajout/suppression des créneaux midi et soir.

---

## Structure du projet

```text
restaurant/
├── index.php                  # Routeur frontal unique (?page=...)
├── .htaccess                  # Protection globale & en-têtes HTTP de sécurité
├── .gitignore                 # Ignore docs/, config/config.php, logs, uploads locaux
├── config/
│   ├── config.example.php     # Modèle de configuration (sans mot de passe)
│   └── config.php             # Configuration locale (ignorée par Git)
├── database/
│   ├── database.sql           # Schéma MySQL complet (11 tables, clés étrangères, index)
│   └── seed.sql               # Données de démonstration (sans mot de passe admin)
├── app/
│   ├── core/                  # Bootstrap, Database (PDO), Router, Controller, helpers, Csrf, Validator, Mailer
│   ├── routes/                # Un fichier *.routes.php par module/tâche
│   ├── models/                # Accès aux données PDO (requêtes préparées)
│   ├── controllers/           # Logique métier & contrôle d'accès
│   ├── views/                 # Templates PHP échappés via e()
│   └── logs/                  # Journaux d'e-mails locaux (protégés par .htaccess)
├── assets/
│   ├── css/                   # Feuilles CSS modulaires + responsive.css
│   ├── js/                    # JS vanilla (app.js, menu.js, reservation.js, panier.js)
│   └── images/                # Photographies locales libres de droits + uploads/
├── REPARTITION.md             # Détail complet ID → fichiers → responsable → ordre des commits
└── README.md                  # Ce guide
```

---

## Installation en local avec XAMPP

1. **Copier le projet** dans `C:\xampp\htdocs\restaurant`.
2. **Démarrer Apache et MySQL** depuis le panneau de contrôle XAMPP.
3. **Créer la base de données** :
   - Ouvrir `http://localhost/phpmyadmin`.
   - Créer une base nommée `restaurant_db` (interclassement `utf8mb4_unicode_ci`).
   - Importer d'abord `database/database.sql`.
   - Importer ensuite `database/seed.sql`.
4. **Configurer l'application** :
   - Copier `config/config.example.php` vers `config/config.php`.
   - Renseigner les paramètres locaux standard XAMPP :
     ```php
     'host'   => '127.0.0.1',
     'dbname' => 'restaurant_db',
     'user'   => 'root',
     'pass'   => '',
     ```
5. **Ouvrir le site** : `http://localhost/restaurant/index.php`.

> **Note sur les e-mails en local** : XAMPP n'a pas de serveur SMTP actif par défaut. Chaque confirmation de commande ou de réservation est automatiquement enregistrée dans `app/logs/emails.log` sans bloquer l'utilisateur.

---

## Création d'un compte administrateur

Aucun compte administrateur ni mot de passe n'est écrit en dur dans le code source ni dans `seed.sql`.

1. Rendez-vous sur `http://localhost/restaurant/index.php?page=register` et créez votre compte avec votre adresse e-mail et un mot de passe fort (8 caractères minimum, haché via `password_hash`).
2. Dans **phpMyAdmin** (onglet **SQL** sur `restaurant_db`), exécutez :
   ```sql
   UPDATE utilisateurs
   SET role = 'admin'
   WHERE email = 'votre.email@domaine.fr';
   ```
3. Déconnectez-vous puis reconnectez-vous : l'onglet **Admin** apparaît dans la barre de navigation et vous donne accès au tableau de bord (`index.php?page=admin-dashboard`).

---

## Déploiement sur InfinityFree (E01)

1. Créer un compte et un site sur **InfinityFree**, puis noter les accès **MySQL** et **FTP** depuis le panneau de contrôle.
2. Dans **MySQL Databases**, créer une base (nom de type `if0_XXXXXXXX_restaurant`).
3. Ouvrir **phpMyAdmin** depuis InfinityFree et importer :
   - `database/database.sql`
   - `database/seed.sql`
4. Préparer `config/config.php` pour la production (ne pas le pousser sur GitHub) :
   - `'debug' => false`
   - `'host' => 'sqlXXX.infinityfree.com'`
   - `'dbname' => 'if0_XXXXXXXX_restaurant'`
   - `'user' => 'if0_XXXXXXXX'`
   - `'pass' => 'MOT_DE_PASSE_MYSQL_INFINITYFREE'`
5. Transférer tous les fichiers du projet dans le dossier `htdocs/` de l'hébergement via FTP (FileZilla), **en excluant `docs/`**.
6. Vérifier que :
   - la page d'accueil s'affiche correctement ;
   - `config/config.php`, `app/` et `database/` renvoient une erreur **403 Forbidden** ;
   - le compte administrateur est créé puis promu via phpMyAdmin.
7. Compléter `LIENS_PROJET.txt` à la racine du ZIP de rendu (lien GitHub, URL publique, nom de la plateforme cloud). **Ne jamais inclure de mot de passe dans le ZIP ni dans Git.**

---

## Mesures de sécurité appliquées (D21)

- Hachage des mots de passe avec `password_hash()` / `password_verify()` (`PASSWORD_DEFAULT`).
- Requêtes SQL 100 % préparées via PDO (`ATTR_EMULATE_PREPARES => false`).
- Jeton **CSRF** unique vérifié automatiquement sur chaque requête `POST` par le routeur.
- Échappement systématique des sorties HTML via `e()` (`htmlspecialchars`).
- Validation serveur centralisée dans `app/core/Validator.php`.
- Recalcul des prix et des totaux depuis la base de données (impossible de falsifier le montant côté client).
- Contrôle d'accès serveur (`requireAuth()` / `requireAdmin()`) sur toutes les routes privées et admin.
- Régénération d'identifiant de session à la connexion (`HttpOnly`, `SameSite=Lax`).
- Protection `.htaccess` des dossiers `app/`, `config/`, `database/`, `app/logs/` et interdiction d'exécuter du PHP dans `assets/images/uploads/`.
- Validation stricte MIME et taille (≤ 3 Mo) des images téléversées.

---

## Scénarios de tests d'intégration (T15 à T18)

- **T15 (Bouyala)** : réservation d'une table (vérification disponibilité → création → numéro `RES-...` → créneau mis à jour).
- **T16 (Benchinech)** : commande en ligne (ajout panier → quantités → retrait/livraison → confirmation `CMD-...` → suivi).
- **T17 (Bouyala)** : annulation d'une réservation (recherche numéro + e-mail → annulation → table libérée).
- **T18 (Benchinech)** : gestion administrateur (accès sécurisé → CRUD plats/tables/horaires → MAJ statut commande & paiement → KPI recettes mis à jour).

Voir [REPARTITION.md](REPARTITION.md) pour la liste exhaustive des tests T01 à T18 et des fichiers associés.
