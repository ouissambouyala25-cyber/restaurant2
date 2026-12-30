<?php
/**
 * D01 / E01 : Modèle de configuration de l'application Maison Sève.
 * Copier ce fichier en "config.php" et renseigner vos paramètres locaux ou InfinityFree.
 * IMPORTANT : ne jamais publier config.php dans Git (il est ignoré par .gitignore).
 */

return [
    // Informations du restaurant
    'app' => [
        'name'      => 'Maison Sève',
        'tagline'   => 'Cuisine de saison & table gastronomique',
        'email'     => 'contact@maisonseve.exemple',
        'phone'     => '+33 4 00 00 00 00',
        'address'   => '18 Rue des Lilas, 69002 Lyon',
        'currency'  => '€',
        // Laisser vide pour une détection automatique compatible XAMPP et InfinityFree
        'base_url'  => '',
        // Mettre false en production (InfinityFree)
        'debug'     => true,
        'timezone'  => 'Europe/Paris',
    ],

    // Connexion MySQL / MariaDB via PDO
    'db' => [
        'host'    => 'localhost',          // Sur InfinityFree : sqlXXX.infinityfree.com
        'port'    => '3306',
        'dbname'  => 'restaurant_db',      // Sur InfinityFree : if0_XXXXXXXX_restaurant
        'user'    => 'votre_utilisateur',  // Sur XAMPP en local : root
        'pass'    => 'votre_mot_de_passe', // Sur XAMPP en local : laisser vide ''
        'charset' => 'utf8mb4',
    ],

    // Configuration de l'envoi d'e-mails (D19)
    // Si mail() n'est pas disponible (ex. XAMPP local), l'application journalise l'e-mail
    // dans app/logs/emails.log sans jamais bloquer la réservation ni la commande.
    'mail' => [
        'enabled'    => true,
        'from_email' => 'noreply@maisonseve.exemple',
        'from_name'  => 'Maison Sève',
        'log_file'   => dirname(__DIR__) . '/app/logs/emails.log',
    ],

    // Sécurité de session (D01 / D21)
    'session' => [
        'name'     => 'maison_seve_sess',
        'lifetime' => 7200, // 2 heures
    ],
];
