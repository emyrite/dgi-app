<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /dgi-app/admin_login.html');
    exit;
}
require_once 'backend/config.php';
$database = new Database();
$conn = $database->getConnection();

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $first_name_ar = trim($_POST['first_name_ar'] ?? '');
    $last_name_ar = trim($_POST['last_name_ar'] ?? '');
    $cin = strtoupper(trim($_POST['cin'] ?? ''));
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email_user = trim($_POST['email_user'] ?? '');
    $password_user = $_POST['password_user'] ?? '';

    if (!$first_name || !$last_name || !$first_name_ar || !$last_name_ar || !$cin || !$address || !$phone || !$email_user || !$password_user) {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        $hashed_password = password_hash($password_user, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, first_name_ar, last_name_ar, CIN, address, phone, email_user, password_user) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssssssss", $first_name, $last_name, $first_name_ar, $last_name_ar, $cin, $address, $phone, $email_user, $hashed_password);
            if ($stmt->execute()) {
                $success = 'Utilisateur ajouté avec succès !';
            } else {
                $error = 'Erreur lors de l\'ajout : ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = 'Erreur de préparation SQL : ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur</title>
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
        <h2>Ajouter un utilisateur</h2>
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>Nom (français)</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Prénom (français)</label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Nom (arabe)</label>
                <input type="text" name="first_name_ar" required>
            </div>
            <div class="form-group">
                <label>Prénom (arabe)</label>
                <input type="text" name="last_name_ar" required>
            </div>
            <div class="form-group">
                <label>CIN</label>
                <input type="text" name="cin" required maxlength="15">
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="address" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" required maxlength="20">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email_user" required maxlength="100">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password_user" required>
            </div>
            <button type="submit">Ajouter</button>
        </form>
        <div style="margin-top:1.5rem; text-align:center;">
            <a href="admin_panel.php">Retour au menu admin</a>
        </div>
    </div>
</body>
</html> 