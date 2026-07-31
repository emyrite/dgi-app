<?php
// Initialisation DGI App
session_start();
require_once __DIR__ . '/config.php';

try {
    $database = new Database();
    $conn = $database->getConnection();
    if (!$conn) {
        throw new Exception("Impossible de se connecter à la base de données");
    }
    echo "<h1>✅ Connexion à la base de données DGI réussie</h1>";

    // Création de la table users si besoin
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        last_name VARCHAR(100) NOT NULL,
        last_name_ar VARCHAR(100) NOT NULL,
        first_name VARCHAR(100) NOT NULL,
        first_name_ar VARCHAR(100) NOT NULL,
        CIN VARCHAR(15) NOT NULL,
        address TEXT NOT NULL,
        phone VARCHAR(20) NOT NULL,
        email_user VARCHAR(100) NOT NULL,
        password_user VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    if ($conn->query($sql) === TRUE) {
        echo "<p>✅ Table 'users' vérifiée/créée avec succès</p>";
    } else {
        throw new Exception("Erreur lors de la création de la table users: " . $conn->error);
    }
    
    echo "<h2>🎉 Initialisation DGI terminée !</h2>";
    $conn->close();
} catch (Exception $e) {
    echo "<div style='color:red;'><strong>Erreur :</strong> " . htmlspecialchars($e->getMessage()) . "</div>";
}
?> 