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

// Fetch all users
$users = [];
$sql = "SELECT id, last_name, last_name_ar, first_name, first_name_ar, cin, address, phone, email_user FROM users";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Table des utilisateurs et propriétés</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body { font-family: 'Montserrat', Arial, sans-serif; background: #f5f7fa; margin: 0; }
        .container { max-width: 1100px; margin: 40px auto; background: #fff; border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.12); padding: 2.5rem 2rem; }
        h2 { color: #1a2956; margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { padding: 0.8rem 0.6rem; border: 1px solid #e5e7eb; text-align: center; }
        th { background: #222; color: #fff; }
        tr:nth-child(even) { background: #f3f4f6; }
        .prop-btn { background: #0077b6; color: #fff; border: none; border-radius: 0.4rem; padding: 0.5rem 1rem; cursor: pointer; font-weight: 600; transition: background 0.2s; }
        .prop-btn:hover { background: #023e8a; }
        .back-link { display: inline-block; margin-bottom: 1.5rem; color: #0077b6; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <a class="back-link" href="admin_panel.php">&larr; Retour au menu admin</a>
        <h2>Utilisateurs</h2>
        <input type="text" id="searchInput" placeholder="Rechercher un utilisateur..." style="width: 300px; padding: 0.5rem 1rem; margin-bottom: 1.5rem; border-radius: 0.4rem; border: 1px solid #ccc; font-size: 1rem;">
        <table id="userTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Nom (arabe)</th>
                    <th>Prénom</th>
                    <th>Prénom (arabe)</th>
                    <th>CIN</th>
                    <th>Adresse</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Propriétés</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['last_name']) ?></td>
                    <td><?= htmlspecialchars($user['last_name_ar']) ?></td>
                    <td><?= htmlspecialchars($user['first_name']) ?></td>
                    <td><?= htmlspecialchars($user['first_name_ar']) ?></td>
                    <td><?= htmlspecialchars($user['cin']) ?></td>
                    <td><?= htmlspecialchars($user['address']) ?></td>
                    <td><?= htmlspecialchars($user['phone']) ?></td>
                    <td><?= htmlspecialchars($user['email_user']) ?></td>
                    <td style="padding: 0.4rem 0;">
                        <a class="prop-btn" style="margin: 0.2rem 0; min-width: 120px; display: inline-block;" href="admin_user_properties.php?user_id=<?= urlencode($user['id']) ?>">Voir propriétés</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <script>
        // Simple client-side search for table
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('userTable');
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            for (const row of table.tBodies[0].rows) {
                let txt = row.textContent.toLowerCase();
                row.style.display = txt.indexOf(filter) > -1 ? '' : 'none';
            }
        });
        </script>
    </div>
</body>
</html>
