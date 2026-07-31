<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /dgi-app/admin_login.html');
    exit;
}
require_once 'backend/config.php';
$database = new Database();
$conn = $database->getConnection();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$sql = "SELECT p.*, u.* FROM properties p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des propriétés</title>
</head>
<body>
    <h1>Liste des propriétés</h1>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th><th>Nom</th><th>Nom (ar)</th><th>Prénom</th><th>Prénom (ar)</th><th>CIN</th><th>Adresse</th><th>Téléphone</th><th>Email</th><th>Créé le</th><th>Modifié le</th><th>Numéro article</th><th>Année</th><th>Adresse propriété</th><th>Payée ?</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['last_name']) ?></td>
<td><?= htmlspecialchars($row['last_name_ar']) ?></td>
<td><?= htmlspecialchars($row['first_name']) ?></td>
<td><?= htmlspecialchars($row['first_name_ar']) ?></td>
<td><?= htmlspecialchars($row['CIN']) ?></td>
<td><?= htmlspecialchars($row['address']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['email_user']) ?></td>
<td><?= htmlspecialchars($row['created_at']) ?></td>
<td><?= htmlspecialchars($row['updated_at']) ?></td>
<td><?= htmlspecialchars($row['numero_article']) ?></td>
<td><?= htmlspecialchars($row['year']) ?></td>
<td><?= htmlspecialchars($row['adresse']) ?></td>
<td><?= $row['is_paid'] ? 'Oui' : 'Non' ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="admin_panel.php">Retour au menu admin</a>
</body>
</html>

