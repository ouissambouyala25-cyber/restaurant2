# Répartition des tâches — Projet Restaurant « Maison Sève »

Binôme : **Bouyala** & **Benchinech**  
Architecture : **HTML5 / CSS3 / JavaScript vanilla / PHP 8 / MySQL (PDO) / MVC**  
Référence : planning officiel `docs/Gestion_projet_Bouyala_Benchinech.xlsx - planning (1).pdf` (dossier `docs/` ignoré par Git).

---

## 1. Synthèse par membre

| Membre | Tâches de projet & développement | Tâches de tests |
|---|---|---|
| **Bouyala** | A01, C01, C03, D01, D03, D06, D07, D10, D12, D14, D16, D18, D20, E01, G01, F01 | T02, T03, T06, T07, T10, T11, T14, T15, T17 |
| **Benchinech** | A02, C02, C04, D02, D04, D05, D08, D09, D11, D13, D15, D17, D19, D21, G02, F02 | T01, T04, T05, T08, T09, T12, T13, T16, T18 |

---

## 2. Correspondance exacte ID → Responsable → Fichiers

### Phase Analyse & Conception

| ID | Tâche | Responsable | Fichiers associés |
|---|---|---|---|
| **A01** | Rédaction de la spec fonctionnelle (partie 1) | Bouyala | `docs/Documentation_fonctionel_Bouyala_Benchinech.pdf` (hors Git) |
| **A02** | Rédaction de la spec fonctionnelle (partie 2) | Benchinech | `docs/Documentation_fonctionel_Bouyala_Benchinech.pdf`, `docs/Documentation_technique_Bouyala_Benchinech.pdf` (hors Git) |
| **C01** | Conception de la base de données (schéma relationnel) | Bouyala | `database/database.sql`, `database/.htaccess` |
| **C02** | Conception de la base de données (données de démo) | Benchinech | `database/seed.sql` |
| **C03** | Identification des interfaces et parcours utilisateurs (clients) | Bouyala | Parcours client documentés dans ce fichier (section 5) |
| **C04** | Identification des interfaces et parcours utilisateurs (admin) | Benchinech | Parcours admin documentés dans ce fichier (section 5) |

### Phase Développement

| ID | Tâche | Responsable | Fichiers exacts |
|---|---|---|---|
| **D01** | Socle commun (PDO, routeur frontal, layout, accueil, sécurité `.htaccess`) | Bouyala | `.gitignore`, `.htaccess`, `index.php`, `config/.htaccess`, `config/config.example.php`, `app/.htaccess`, `app/core/bootstrap.php`, `app/core/Database.php`, `app/core/Router.php`, `app/core/Controller.php`, `app/core/helpers.php`, `app/controllers/AccueilController.php`, `app/views/layouts/header.php`, `app/views/layouts/footer.php`, `app/views/accueil/index.php`, `app/views/errors/404.php`, `assets/css/base.css`, `assets/css/components.css`, `assets/js/app.js`, `assets/images/hero-restaurant.jpg` |
| **D02** | Préparation de l'environnement de développement (config locale & médias) | Benchinech | `config/config.php` *(ignoré par Git)*, `assets/images/uploads/.gitkeep`, `assets/images/uploads/.htaccess`, `assets/images/*.jpg` (photos des plats) |
| **D03** | Authentification (inscription, connexion, déconnexion) | Bouyala | `app/routes/auth.routes.php`, `app/models/UtilisateurModel.php`, `app/controllers/AuthController.php`, `app/views/auth/login.php`, `app/views/auth/register.php` |
| **D04** | Gestion du menu et des plats (CRUD) — **FRONT_END** & catalogue public | Benchinech | `app/controllers/MenuController.php`, `app/views/menu/index.php`, `app/views/menu/detail.php`, `app/views/admin/plats/index.php`, `app/views/admin/plats/form.php`, `assets/css/menu.css`, `assets/js/menu.js` |
| **D05** | Gestion du menu et des plats (CRUD) — **BACK_END** & catégories | Benchinech | `app/routes/menu.routes.php`, `app/models/CategorieModel.php`, `app/models/PlatModel.php`, `app/controllers/AdminPlatController.php` |
| **D06** | Gestion des tables du restaurant — **FRONT_END** | Bouyala | `app/views/admin/tables/index.php`, `app/views/admin/tables/form.php`, `assets/css/tables.css` |
| **D07** | Gestion des tables du restaurant — **BACK_END** | Bouyala | `app/routes/tables.routes.php`, `app/models/TableModel.php`, `app/controllers/AdminTableController.php` |
| **D08** | Gestion des horaires et des créneaux — **FRONT_END** | Benchinech | `app/views/admin/horaires/index.php`, `app/views/admin/horaires/form.php`, `assets/css/horaires.css` |
| **D09** | Gestion des horaires et des créneaux — **BACK_END** | Benchinech | `app/routes/horaires.routes.php`, `app/models/HoraireModel.php`, `app/controllers/AdminHoraireController.php` |
| **D10** | Réservation de tables (formulaire) | Bouyala | `app/views/reservations/form.php`, `assets/css/reservation.css`, `assets/js/reservation.js` *(partie interaction formulaire)* |
| **D11** | Vérification de la disponibilité des tables | Benchinech | `app/models/DisponibiliteModel.php`, endpoint `api-disponibilites` dans `app/routes/reservations.routes.php` & `app/controllers/ReservationController.php` |
| **D12** | Confirmation et annulation d'une réservation | Bouyala | `app/routes/reservations.routes.php`, `app/models/ReservationModel.php`, `app/controllers/ReservationController.php`, `app/views/reservations/confirmation.php`, `app/views/reservations/annulation.php` |
| **D13** | Panier de commande | Benchinech | `app/routes/panier.routes.php`, `app/models/PanierModel.php`, `app/controllers/PanierController.php`, `app/views/panier/index.php`, `assets/css/panier.css`, `assets/js/panier.js` |
| **D14** | Validation de la commande | Bouyala | `app/models/CommandeModel.php` *(création transactionnelle & paiement)*, `app/controllers/CommandeController.php`, `app/views/commandes/checkout.php`, `app/views/commandes/confirmation.php`, `app/routes/commandes.routes.php` *(routes checkout/submit/confirmation)* |
| **D15** | Suivi des statuts de commande (client + admin) | Benchinech | `app/controllers/SuiviCommandeController.php`, `app/views/commandes/suivi.php`, `app/views/admin/commandes/index.php`, `app/routes/commandes.routes.php` *(routes suivi/admin-commandes)* |
| **D16** | Gestion du profil client | Bouyala | `app/routes/profil.routes.php`, `app/controllers/ProfilController.php`, `app/views/profil/index.php`, `app/views/profil/edit.php` |
| **D17** | Espace administrateur : tableau de bord (ventes & recettes) | Benchinech | `app/routes/admin_dashboard.routes.php`, `app/models/StatistiqueModel.php`, `app/controllers/AdminDashboardController.php`, `app/views/layouts/admin_nav.php`, `app/views/admin/dashboard.php`, `assets/css/admin.css` |
| **D18** | Espace administrateur : gestion des réservations | Bouyala | `app/routes/admin_reservations.routes.php`, `app/controllers/AdminReservationController.php`, `app/views/admin/reservations/index.php` |
| **D19** | Notifications (e-mail de confirmation non bloquant) | Benchinech | `app/core/Mailer.php`, `app/logs/.htaccess` |
| **D20** | Interface responsive (HTML / CSS / JS mobile) | Bouyala | `assets/css/responsive.css`, ajustements menu burger dans `assets/js/app.js` |
| **D21** | Sécurité et validation des formulaires | Benchinech | `app/core/Csrf.php`, `app/core/Validator.php`, durcissement `.htaccess` (racine + sous-dossiers) |

### Phase Tests (T01 à T18)

| ID | Tâche | Responsable | Périmètre vérifié |
|---|---|---|---|
| **T01** | D03 — Test | Benchinech | Inscription, doublon e-mail, connexion, mauvais mot de passe, déconnexion |
| **T02** | D03 — Correction des anomalies | Bouyala | Correctifs sur `AuthController.php`, `UtilisateurModel.php` |
| **T03** | D04 — Test | Bouyala | Catalogue public, filtrage catégories, masquage plats indisponibles, page détail |
| **T04** | D04 — Correction des anomalies | Benchinech | Correctifs sur `MenuController.php`, `views/menu/*`, `views/admin/plats/*` |
| **T05** | D05 — Test | Benchinech | Création, modification, bascule disponibilité, suppression plat & catégorie |
| **T06** | D05 — Correction des anomalies | Bouyala | Correctifs éventuels sur `AdminPlatController.php`, `PlatModel.php` |
| **T07** | D06 — Test | Bouyala | Affichage grille tables, formulaire ajout/édition table |
| **T08** | D06 — Correction des anomalies | Benchinech | Correctifs éventuels sur `views/admin/tables/*`, `tables.css` |
| **T09** | D07 — Test | Benchinech | Unicité numéro table, validation capacité, statut maintenance |
| **T10** | D07 — Correction des anomalies | Bouyala | Correctifs éventuels sur `AdminTableController.php`, `TableModel.php` |
| **T11** | D08 — Test | Bouyala | Interface horaires hebdomadaires et grille créneaux |
| **T12** | D08 — Correction des anomalies | Benchinech | Correctifs éventuels sur `views/admin/horaires/*`, `horaires.css` |
| **T13** | D09 — Test | Benchinech | Validation cohérence ouverture/fermeture, ajout/activation/suppression créneau |
| **T14** | D09 — Correction des anomalies | Bouyala | Correctifs éventuels sur `AdminHoraireController.php`, `HoraireModel.php` |
| **T15** | Test d'intégration — Scénario 1 : **réservation d'une table** | Bouyala | Choix date/personnes → vérification dispo → création réservation → numéro + e-mail journalisé → créneau bloqué si plus de table |
| **T16** | Test d'intégration — Scénario 2 : **commande en ligne** | Benchinech | Ajout panier → MAJ quantité → retrait/livraison → validation commande + paiement en attente → numéro + suivi statut |
| **T17** | Test d'intégration — Scénario 3 : **annulation d'une réservation** | Bouyala | Recherche numéro + e-mail → annulation → statut `annulee` → table à nouveau disponible |
| **T18** | Test d'intégration — Scénario 4 : **gestion par l'administrateur** | Benchinech | Contrôle accès admin → CRUD plat/table/horaire → changement statut commande + paiement → mise à jour KPI recettes dashboard |

### Phase Déploiement, Gestion & Documentation

| ID | Tâche | Responsable | Fichiers associés |
|---|---|---|---|
| **E01** | Déploiement dans le cloud (InfinityFree) | Bouyala | `.htaccess`, `config/config.example.php`, `LIENS_PROJET.txt` *(modèle)* |
| **G01** | Planification et suivi de l'avancement | Bouyala | `REPARTITION.md` |
| **G02** | Planification et suivi de l'avancement | Benchinech | `REPARTITION.md` |
| **F01** | Présentation projet & guide d'installation | Bouyala | `README.md` |
| **F02** | Présentation projet & guide sécurité/tests | Benchinech | `README.md` |

---

## 3. Ordre recommandé des commits (respect des dépendances)

1. `C01` (Bouyala) : `database/database.sql`, `database/.htaccess`
2. `C02` (Benchinech) : `database/seed.sql`
3. `D01` (Bouyala) : socle commun (`index.php`, `app/core/*`, layouts, accueil, `base.css`, `components.css`, `.gitignore`, `.htaccess`, `config.example.php`)
4. `D02` (Benchinech) : médias locaux (`assets/images/*`, dossier `uploads/`)
5. `D21` (Benchinech) : `Csrf.php`, `Validator.php` *(requis avant tous les formulaires)*
6. `D19` (Benchinech) : `Mailer.php`, `app/logs/.htaccess`
7. `D03` (Bouyala) : authentification (`auth.routes.php`, `UtilisateurModel`, `AuthController`, `views/auth/*`)
8. `D05` (Benchinech) : back-end menu & catégories (`CategorieModel`, `PlatModel`, `AdminPlatController`, `menu.routes.php`)
9. `D04` (Benchinech) : front-end menu public & admin plats (`MenuController`, `views/menu/*`, `views/admin/plats/*`, `menu.css`, `menu.js`)
10. `D07` (Bouyala) : back-end tables (`TableModel`, `AdminTableController`, `tables.routes.php`)
11. `D06` (Bouyala) : front-end tables (`views/admin/tables/*`, `tables.css`)
12. `D09` (Benchinech) : back-end horaires & créneaux (`HoraireModel`, `AdminHoraireController`, `horaires.routes.php`)
13. `D08` (Benchinech) : front-end horaires & créneaux (`views/admin/horaires/*`, `horaires.css`)
14. `D11` (Benchinech) : disponibilité des tables (`DisponibiliteModel`)
15. `D10` & `D12` (Bouyala) : réservation, confirmation & annulation (`ReservationModel`, `ReservationController`, `reservations.routes.php`, `views/reservations/*`, `reservation.css`, `reservation.js`)
16. `D13` (Benchinech) : panier (`PanierModel`, `PanierController`, `panier.routes.php`, `views/panier/*`, `panier.css`, `panier.js`)
17. `D14` (Bouyala) : validation commande (`CommandeModel`, `CommandeController`, `views/commandes/checkout.php`, `views/commandes/confirmation.php`)
18. `D15` (Benchinech) : suivi & admin commandes (`SuiviCommandeController`, `views/commandes/suivi.php`, `views/admin/commandes/index.php`)
19. `D16` (Bouyala) : profil client (`ProfilController`, `profil.routes.php`, `views/profil/*`)
20. `D17` (Benchinech) : tableau de bord admin (`StatistiqueModel`, `AdminDashboardController`, `admin_dashboard.routes.php`, `admin_nav.php`, `dashboard.php`, `admin.css`)
21. `D18` (Bouyala) : gestion admin réservations (`AdminReservationController`, `admin_reservations.routes.php`, `views/admin/reservations/index.php`)
22. `D20` (Bouyala) : finalisation responsive (`assets/css/responsive.css`, `assets/js/app.js`)
23. `T01`–`T18` : tests croisés et corrections sur les branches de test
24. `F01`, `F02`, `G01`, `G02`, `E01` : `README.md`, `REPARTITION.md`, `LIENS_PROJET.txt` et déploiement InfinityFree

---

## 4. Fichiers partagés (à coordonner avant édition)

- `index.php` : charge automatiquement tous les `app/routes/*.routes.php` pour éviter les conflits Git.
- `app/routes/reservations.routes.php` : partagé entre D10/D12 (Bouyala) et D11 (Benchinech).
- `app/routes/commandes.routes.php` : partagé entre D14 (Bouyala) et D15 (Benchinech).
- `app/models/CommandeModel.php` : utilisé par D14 (création) et D15 (statuts).
- `app/controllers/ReservationController.php` : utilisé par D10/D12 (formulaire/annulation) et D11 (`checkDisponibilite`).
- `app/views/layouts/header.php` & `footer.php` : socle D01 commun à toutes les vues.
- `README.md` & `REPARTITION.md` : mis à jour conjointement (F01/F02 et G01/G02).

---

## 5. Parcours utilisateurs principaux (C03 / C04)

- **Visiteur / Client (C03)** :
  - Accueil → La Carte (filtrage catégories + recherche) → Détail plat → Panier → Validation (retrait/livraison, paiement sur place) → Confirmation (`CMD-...`) → Suivi de statut.
  - Accueil → Réserver une table (date + convives + créneau dispo temps réel) → Confirmation (`RES-...`) → Consultation / Annulation.
  - Inscription / Connexion → Profil client (modification infos, mot de passe, historique commandes & réservations).
- **Administrateur (C04)** :
  - Connexion (rôle `admin`) → Tableau de bord KPIs / recettes → Gestion des commandes (statuts & paiements) → Gestion des réservations (statuts & attribution table) → CRUD Plats & Catégories → CRUD Tables → Gestion Horaires & Créneaux.
