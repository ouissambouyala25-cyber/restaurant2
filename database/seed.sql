-- ============================================================================
-- C02 (Benchinech) : Données de démonstration - Restaurant "Maison Sève"
-- À importer APRÈS database/database.sql
-- IMPORTANT SÉCURITÉ : Aucun mot de passe ni compte administrateur en clair
-- n'est inséré dans ce fichier. Consultez README.md pour créer un compte admin.
-- ============================================================================

SET NAMES utf8mb4;

-- Paramètres généraux du restaurant
INSERT INTO `parametres` (`cle`, `valeur`) VALUES
('nom_restaurant', 'Maison Sève'),
('livraison_active', '1'),
('frais_livraison', '3.50'),
('duree_reservation_min', '90'),
('email_notification', 'contact@maisonseve.exemple')
ON DUPLICATE KEY UPDATE `valeur` = VALUES(`valeur`);

-- Catégories de la carte (4 catégories demandées par la doc fonctionnelle)
INSERT INTO `categories` (`id`, `nom`, `slug`, `description`, `ordre`, `active`) VALUES
(1, 'Entrées', 'entrees', 'Des ouvertures délicates et de saison pour éveiller les papilles.', 1, 1),
(2, 'Plats principaux', 'plats-principaux', 'L''expression de notre terroir, cuissons justes et jus réduits.', 2, 1),
(3, 'Desserts', 'desserts', 'Des créations sucrées légères, préparées chaque matin en pâtisserie.', 3, 1),
(4, 'Boissons', 'boissons', 'Élixirs maison, boissons botaniques et cafés de spécialité.', 4, 1)
ON DUPLICATE KEY UPDATE `nom` = VALUES(`nom`), `description` = VALUES(`description`), `ordre` = VALUES(`ordre`);

-- Plats de la carte (les plats non disponibles restent masqués du menu public)
INSERT INTO `plats`
(`categorie_id`, `nom`, `slug`, `description_courte`, `description`, `prix`, `image`, `allergenes`, `est_signature`, `disponible`)
VALUES
-- Entrées
(1, 'Velouté de butternut rôti', 'veloute-de-butternut-roti',
 'Crème de châtaigne, noisettes torréfiées et sauge croustillante.',
 'Courge butternut rôtie lentement au four avec du thym frais, travaillée en velouté soyeux. Servie avec une émulsion de châtaigne d''Ardèche, éclats de noisettes torréfiées, huile d''olive vierge et feuille de sauge.',
 13.50, 'assets/images/entree-veloute.jpg', 'Fruits à coque (noisettes)', 1, 1),

(1, 'Burrata crémeuse des Pouilles', 'burrata-cremeuse-des-pouilles',
 'Tomates anciennes confites, basilic frais et pain au levain grillé.',
 'Burrata artisanale au cœur coulant, accompagnée de tomates anciennes confites à l''huile d''olive et à l''ail doux, balsamique vieilli, basilic frais du jardin et tartine de pain au levain maison.',
 15.00, 'assets/images/entree-burrata.jpg', 'Lait, gluten', 0, 1),

(1, 'Tartare de thon aux agrumes', 'tartare-de-thon-aux-agrumes',
 'Avocat fondant, câpres, herbes fraîches et huile citronnée.',
 'Thon rouge taillé au couteau, assaisonné minute avec jus d''agrumes pressés, brunoise d''avocat fondant, câpres fines et émulsion d''huile d''olive vierge.',
 16.50, 'assets/images/entree-tartare.jpg', 'Poisson', 1, 1),

-- Plats principaux
(2, 'Filet de bar de ligne grillé', 'filet-de-bar-de-ligne-grille',
 'Risotto crémeux au safran, fenouil glacé et huile d''herbes.',
 'Filet de bar de ligne saisi côté peau pour un croustillant délicat. Dressé sur un risotto carnaroli infusé au safran, fenouil et courgette bio glacés, rehaussé d''une huile verte au persil plat.',
 29.00, 'assets/images/plat-bar.jpg', 'Poisson, lait', 1, 1),

(2, 'Risotto aux cèpes sauvages', 'risotto-aux-cepes-sauvages',
 'Tuile de parmesan affiné, éclats de truffe noire et thym frais.',
 'Riz carnaroli cuit doucement au bouillon de légumes rôtis, garni de cèpes poêlés au beurre noisette, couronné d''une tuile de parmesan 24 mois et de copeaux de truffe noire de saison.',
 25.50, 'assets/images/plat-risotto.jpg', 'Lait', 1, 1),

(2, 'Filet de bœuf sauce poivre vert', 'filet-de-boeuf-sauce-poivre-vert',
 'Gratin dauphinois fondant, échalote confite et jus court.',
 'Médaillon de filet de bœuf grillé selon votre cuisson, accompagné d''une sauce crémeuse au poivre vert de Madagascar, d''un gratin dauphinois doré et d''épinards sautés.',
 34.00, 'assets/images/plat-filet.jpg', 'Lait', 0, 1),

-- Exemple de plat indisponible (ne doit PAS apparaître dans le menu public)
(2, 'Saint-Jacques rôties (hors saison)', 'saint-jacques-roties-hors-saison',
 'Plat saisonnier actuellement indisponible.',
 'Noix de Saint-Jacques poêlées, crème de topinambour et huile de noisette. Proposé uniquement en pleine saison de pêche.',
 31.00, 'assets/images/plat-bar.jpg', 'Mollusques, lait, fruits à coque', 0, 0),

-- Desserts
(3, 'Panna cotta à la fleur d''oranger', 'panna-cotta-fleur-doranger',
 'Coulis de framboises fraîches et éclats de pistaches torréfiées.',
 'Crème légère infusée à l''eau de fleur d''oranger artisanale, prise délicatement et servie avec un coulis acidulé de framboises rouges, pistaches concassées et feuille de menthe fraîche.',
 10.50, 'assets/images/dessert-panna.jpg', 'Lait, fruits à coque (pistaches)', 1, 1),

(3, 'Fondant au chocolat noir 70 %', 'fondant-au-chocolat-noir',
 'Cœur coulant tiède, glace vanille bourbon et crumble cacao.',
 'Gâteau au chocolat grand cru cuit minute pour préserver un cœur fondant, accompagné d''une quenelle de glace artisanale à la vanille bourbon de Madagascar et d''un crumble légèrement salé.',
 11.50, 'assets/images/dessert-fondant.jpg', 'Lait, œufs, gluten', 0, 1),

(3, 'Tartelette fine aux poires et figues', 'tartelette-fine-aux-poires',
 'Crème d''amande légère, figues fraîches et noix torréfiées.',
 'Pâte sablée pur beurre finement dorée, garnie d''une crème d''amande moelleuse, lamelles de poires rôties, quartiers de figues fraîches et éclats de noix.',
 10.00, 'assets/images/dessert-tarte.jpg', 'Gluten, lait, œufs, fruits à coque', 0, 1),

-- Boissons
(4, 'Citronnade maison au romarin', 'citronnade-maison-au-romarin',
 'Citrons bio pressés, miel artisanal et brin de romarin frais.',
 'Boisson désaltérante préparée chaque jour avec du jus de citrons jaunes non traités, une touche de miel de fleurs, de l''eau fraîche pétillante et un brin de romarin infusé.',
 6.00, 'assets/images/boisson-citronnade.jpg', NULL, 0, 1),

(4, 'Espresso de spécialité', 'espresso-specialite',
 'Café torréfié artisanalement aux notes de noisette et de cacao.',
 'Espresso équilibré à la crème onctueuse, torréfaction artisanale française en grains fraîchement moulus et extrait minute.',
 4.50, 'assets/images/boisson-cafe.jpg', NULL, 0, 1)
ON DUPLICATE KEY UPDATE `nom` = VALUES(`nom`), `prix` = VALUES(`prix`), `disponible` = VALUES(`disponible`), `image` = VALUES(`image`);

-- Tables du restaurant (8 tables variées : salle, terrasse, salon)
INSERT INTO `tables_restaurant` (`numero`, `nom`, `capacite`, `zone`, `statut`, `description`) VALUES
('T01', 'Table Fenêtre', 2, 'salle', 'active', 'Table intimiste près de la verrière.'),
('T02', 'Table Olivier', 2, 'salle', 'active', 'Idéale pour un dîner en duo.'),
('T03', 'Table Lin', 4, 'salle', 'active', 'Au cœur de la salle principale.'),
('T04', 'Table Argile', 4, 'salle', 'active', 'Banquette confortable en velours vert.'),
('T05', 'Table Terrasse 1', 4, 'terrasse', 'active', 'Cour intérieure ombragée.'),
('T06', 'Table Terrasse 2', 6, 'terrasse', 'active', 'Grande table conviviale en terrasse.'),
('T07', 'Salon Botanique', 8, 'salon', 'active', 'Espace semi-privatif pour repas de groupe.'),
('T08', 'Table Comptoir', 2, 'salle', 'maintenance', 'Temporairement indisponible pour entretien.')
ON DUPLICATE KEY UPDATE `nom` = VALUES(`nom`), `capacite` = VALUES(`capacite`), `statut` = VALUES(`statut`);

-- Horaires d'ouverture (1 = lundi ... 7 = dimanche)
INSERT INTO `horaires_ouverture` (`jour_semaine`, `est_ferme`, `midi_ouverture`, `midi_fermeture`, `soir_ouverture`, `soir_fermeture`) VALUES
(1, 1, NULL, NULL, NULL, NULL),                  -- Lundi : fermé
(2, 0, '12:00:00', '14:30:00', '19:00:00', '22:30:00'), -- Mardi
(3, 0, '12:00:00', '14:30:00', '19:00:00', '22:30:00'), -- Mercredi
(4, 0, '12:00:00', '14:30:00', '19:00:00', '22:30:00'), -- Jeudi
(5, 0, '12:00:00', '14:30:00', '19:00:00', '23:00:00'), -- Vendredi
(6, 0, '12:00:00', '15:00:00', '19:00:00', '23:00:00'), -- Samedi
(7, 0, '12:00:00', '15:00:00', NULL, NULL)              -- Dimanche : midi uniquement
ON DUPLICATE KEY UPDATE
    `est_ferme` = VALUES(`est_ferme`),
    `midi_ouverture` = VALUES(`midi_ouverture`),
    `midi_fermeture` = VALUES(`midi_fermeture`),
    `soir_ouverture` = VALUES(`soir_ouverture`),
    `soir_fermeture` = VALUES(`soir_fermeture`);

-- Créneaux de réservation disponibles
INSERT INTO `creneaux` (`service`, `heure`, `actif`) VALUES
('midi', '12:00:00', 1),
('midi', '12:30:00', 1),
('midi', '13:00:00', 1),
('midi', '13:30:00', 1),
('midi', '14:00:00', 1),
('soir', '19:00:00', 1),
('soir', '19:30:00', 1),
('soir', '20:00:00', 1),
('soir', '20:30:00', 1),
('soir', '21:00:00', 1),
('soir', '21:30:00', 1)
ON DUPLICATE KEY UPDATE `actif` = VALUES(`actif`);
