<?php
// Configuration minimale pour DGI App

// Nom de l'application
define('APP_NAME', 'DGI App');

// Configuration de la base de données
// (à adapter selon ton environnement)
define('DB_HOST', 'localhost');
define('DB_NAME', 'dgi_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// URL de l'application
// (à adapter si besoin)
define('APP_URL', 'http://localhost/dgi-app');

// Sécurité
ini_set('display_errors', 1);
    error_reporting(E_ALL);

// Timezone
date_default_timezone_set('Europe/Paris');

// (Ajoute ici d'autres constantes utiles à DGI si besoin)
?> 