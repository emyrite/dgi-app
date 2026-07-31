<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /dgi-app/admin_login.html');
    exit;
}
require_once 'backend/config.php';
$database = new Database();
$conn = $database->getConnection();

$success = $error = '';
// Debug: Log POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = trim($_POST['user_id'] ?? '');
    $numero_article = trim($_POST['numero_article'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    if (!$user_id || !$numero_article || !$adresse) {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        // Vérifier si l'utilisateur existe
        $checkUserStmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
        if ($checkUserStmt) {
            $checkUserStmt->bind_param("i", $user_id);
            $checkUserStmt->execute();
            $checkUserStmt->store_result();
            if ($checkUserStmt->num_rows === 0) {
                $error = "Aucun utilisateur trouvé avec cet ID.";
            } else {
                // Récupérer le CIN de l'utilisateur
                $cin = null;
                $getCinStmt = $conn->prepare("SELECT cin FROM users WHERE id = ?");
                if ($getCinStmt) {
                    $getCinStmt->bind_param("i", $user_id);
                    $getCinStmt->execute();
                    $getCinStmt->bind_result($cin);
                    $getCinStmt->fetch();
                    $getCinStmt->close();
                }
                if (!$cin) {
                    $error = "Impossible de récupérer le CIN de l'utilisateur.";
                } else {
                    // Utilisateur trouvé, procéder à l'insertion avec users_cin
                    $stmt = $conn->prepare("INSERT INTO properties (user_id, users_cin, numero_article, adresse) VALUES (?, ?, ?, ?)");
                    if ($stmt) {
                        $stmt->bind_param("isss", $user_id, $cin, $numero_article, $adresse);
                        try {
                            if ($stmt->execute()) {
                                $success = 'Propriété ajoutée avec succès !';
                            } else {
                                $error = 'Erreur lors de l\'ajout : ' . $stmt->error;
                            }
                        } catch (mysqli_sql_exception $e) {
                            if ($e->getCode() == 1062) {
                                $error = "Il existe déjà une propriété avec ce numéro d'article.";
                            } else {
                                $error = 'Erreur lors de l\'ajout : ' . $e->getMessage();
                            }
                        }
                        $stmt->close();
                    } else {
                        $error = 'Erreur de préparation SQL : ' . $conn->error;
                    }
                }
            }
            $checkUserStmt->close();
        } else {
            $error = 'Erreur de préparation SQL lors de la vérification de l\'utilisateur : ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une propriété</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        .form-container { max-width: 500px; margin: 40px auto; background: #fff; border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.12); padding: 2.5rem 2rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { font-weight: 500; }
        .success-message { color: #16a34a; margin-bottom: 1rem; font-size: 1.1rem; text-align: center; }
        .error-message { color: #ef4444; margin-bottom: 1rem; font-size: 1.1rem; text-align: center; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Ajouter une propriété</h2>
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>ID Utilisateur (user_id)</label>
                <input type="number" name="user_id" required>
            </div>
            <div class="form-group">
                <label>Numéro d'article</label>
                <input type="text" name="numero_article" required>
            </div>

            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" required>
            </div>

            <button type="submit">Ajouter</button>
        </form>
        <div style="margin-top:1.5rem; text-align:center;">
            <a href="admin_panel.php">Retour au menu admin</a>
        </div>
    </div>
</body>
</html> 