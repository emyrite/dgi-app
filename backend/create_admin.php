<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $nom = $_POST['nom'] ?? '';

    if (!$email || !$password) {
        echo 'Email et mot de passe requis.';
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (email, password, nom) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo 'Erreur préparation requête : ' . $conn->error;
        $conn->close();
        exit;
    }
    $stmt->bind_param("sss", $email, $hashed_password, $nom);
    if ($stmt->execute()) {
        echo 'Admin créé avec succès !';
    } else {
        echo 'Erreur lors de la création de l\'admin : ' . $conn->error;
    }
    $stmt->close();
    $conn->close();
} else {
    // Formulaire simple pour créer un admin
    echo '<form method="post">';
    echo '<label>Email : <input type="email" name="email" required></label><br><br>';
    echo '<label>Nom : <input type="text" name="nom"></label><br><br>';
    echo '<label>Mot de passe : <input type="password" name="password" required></label><br><br>';
    echo '<button type="submit">Créer l\'admin</button>';
    echo '</form>';
} 