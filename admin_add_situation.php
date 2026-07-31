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
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $properties_id = trim($_POST['properties_id'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $montant = trim($_POST['montant'] ?? '');
    $statut = isset($_POST['statut']) ? 1 : 0;
    $paid_at = trim($_POST['paid_at'] ?? '');

    if (!$properties_id || !$annee || !$montant) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif ($statut && !$paid_at) {
        $error = 'Veuillez renseigner la date de paiement.';
    }
    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO situations (properties_id, annee, montant, statut, paid_at) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            // Si non payée, mettre paid_at à NULL
            $paid_at_db = ($statut && $paid_at) ? $paid_at : NULL;
            $stmt->bind_param("isdss", $properties_id, $annee, $montant, $statut, $paid_at_db);
            if ($stmt->execute()) {
                $success = 'Situation ajoutée avec succès !';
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
    <title>Ajouter une situation</title>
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
        <h2>Ajouter une situation</h2>
        <?php if ($success): ?>
            <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label>ID Propriété (properties_id)</label>
                <input type="number" name="properties_id" required>
            </div>
            <div class="form-group">
                <label>Année</label>
                <input type="text" name="annee" required>
            </div>
            <div class="form-group">
                <label>Montant</label>
                <input type="number" step="0.01" name="montant" required>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="statut"> Situation payée ?</label>
            </div>
            <div class="form-group" id="paid_at_group" style="display:none;">
                <label>Date de paiement (YYYY-MM-DD)</label>
                <input type="date" name="paid_at" id="paid_at">
            </div>
            <script>
            // JS: Show/hide paid_at field only if statut is checked
            const statutCheckbox = document.querySelector('input[name="statut"]');
            const paidAtGroup = document.getElementById('paid_at_group');
            const paidAtInput = document.getElementById('paid_at');
            function togglePaidAtField() {
                if (statutCheckbox.checked) {
                    paidAtGroup.style.display = '';
                    paidAtInput.required = true;
                } else {
                    paidAtGroup.style.display = 'none';
                    paidAtInput.required = false;
                    paidAtInput.value = '';
                }
            }
            statutCheckbox.addEventListener('change', togglePaidAtField);
            // Initial state
            togglePaidAtField();
            </script>
            <button type="submit">Ajouter</button>
        </form>
        <div style="margin-top:1.5rem; text-align:center;">
            <a href="admin_panel.php">Retour au menu admin</a>
        </div>
    </div>
</body>
</html> 