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

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
if (!$user_id) {
    echo "<p>Utilisateur non spécifié.</p>";
    exit;
}

// Fetch user info
$user = null;
$user_sql = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_sql);
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
if ($user_result && $user_result->num_rows > 0) {
    $user = $user_result->fetch_assoc();
} else {
    echo "<p>Utilisateur introuvable.</p>";
    exit;
}
$user_stmt->close();

// Fetch properties for user
$properties = [];
$prop_sql = "SELECT * FROM properties WHERE user_id = ?";
$prop_stmt = $conn->prepare($prop_sql);
$prop_stmt->bind_param("i", $user_id);
$prop_stmt->execute();
$prop_result = $prop_stmt->get_result();
if ($prop_result) {
    while ($row = $prop_result->fetch_assoc()) {
        $properties[] = $row;
    }
}
$prop_stmt->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Propriétés de l'utilisateur</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body { font-family: 'Montserrat', Arial, sans-serif; background: #f5f7fa; margin: 0; }
        .container { max-width: 1100px; margin: 40px auto; background: #fff; border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.12); padding: 2.5rem 2rem; }
        h2, h3 { color: #1a2956; margin-bottom: 1.2rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { padding: 0.8rem 0.6rem; border: 1px solid #e5e7eb; text-align: center; }
        th { background: #222; color: #fff; }
        tr:nth-child(even) { background: #f3f4f6; }
        .sit-btn { background: #0077b6; color: #fff; border: none; border-radius: 0.4rem; padding: 0.5rem 1rem; cursor: pointer; font-weight: 600; transition: background 0.2s; }
        .sit-btn:hover { background: #023e8a; }
        .back-link { display: inline-block; margin-bottom: 1.5rem; color: #0077b6; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <a class="back-link" href="admin_users_properties.php">&larr; Retour aux utilisateurs</a>
        <h2>Propriétés de <?= htmlspecialchars($user['first_name']) ?> <?= htmlspecialchars($user['last_name']) ?></h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>CIN</th>
                    <th>Numéro d'article</th>
                    <th>Adresse</th>
                    <th>Situations</th>
                    <th>Créée le</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($properties as $prop): ?>
                <tr>
                    <td><?= htmlspecialchars($prop['id']) ?></td>
                    <td><?= htmlspecialchars($prop['user_id']) ?></td>
                    <td><?= htmlspecialchars($prop['users_cin']) ?></td>
                    <td><?= htmlspecialchars($prop['numero_article']) ?></td>
                    <td><?= htmlspecialchars($prop['adresse']) ?></td>
                    <td>
                        <a class="sit-btn" href="admin_property_situations.php?property_id=<?= urlencode($prop['id']) ?>&created_at=<?= urlencode($prop['created_at']) ?>">Voir les situations</a>
                    </td>
                    <td><?= htmlspecialchars($prop['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
