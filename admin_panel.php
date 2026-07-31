<?php
ini_set('session.cookie_path', '/');
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /dgi-app/admin_login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration DGI</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e0e7ff 0%, #f5f7fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .admin-container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 12px 40px rgba(0,0,0,0.13);
            padding: 2.8rem 2.2rem 2.2rem 2.2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .profile-badge {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.8rem;
        }
        .profile-icon {
            background: linear-gradient(135deg, #2563eb 40%, #60a5fa 100%);
            color: #fff;
            border-radius: 50%;
            width: 56px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 2px 12px #c7d2fe;
        }
        .profile-name {
            font-size: 1.23rem;
            font-weight: 700;
            color: #1a2956;
        }
        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            width: 100%;
            margin-top: 1.2rem;
        }
        .admin-card-link {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            background: linear-gradient(90deg, #f1f5f9 70%, #e0e7ff 100%);
            border-radius: 1rem;
            box-shadow: 0 2px 10px #e0e7ff;
            padding: 1.1rem 1.2rem;
            font-size: 1.12rem;
            font-weight: 600;
            color: #1a2956;
            text-decoration: none;
            transition: transform 0.14s, box-shadow 0.14s;
        }
        .admin-card-link:hover {
            transform: translateY(-3px) scale(1.025);
            box-shadow: 0 8px 24px #c7d2fe;
            background: linear-gradient(90deg, #e0e7ff 60%, #f1f5f9 100%);
            color: #2563eb;
        }
        .admin-card-link i {
            font-size: 1.5rem;
            color: #2563eb;
        }
        .logout-btn {
            background: #ef4444;
            margin-top: 2rem;
            width: 100%;
            font-size: 1.08rem;
        }
        .logout-btn:hover {
            background: #b91c1c;
        }
        .admin-options-grid {
            display: flex;
            gap: 1.4rem;
            margin-bottom: 2.1rem;
            width: 100%;
            justify-content: center;
            flex-wrap: wrap;
        }
        .admin-option-card {
            flex: 1 1 220px;
            max-width: 260px;
            min-width: 200px;
            background: linear-gradient(120deg, #f1f5f9 70%, #e0e7ff 100%);
            border-radius: 1.1rem;
            box-shadow: 0 2px 16px #e0e7ff;
            padding: 1.3rem 1.1rem 1.1rem 1.1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: #1a2956;
            transition: box-shadow 0.16s, transform 0.16s, background 0.18s;
            position: relative;
            border: 2px solid #f1f5f9;
        }
        .admin-option-card:hover {
            box-shadow: 0 8px 32px #c7d2fe;
            background: linear-gradient(120deg, #e0e7ff 70%, #f1f5f9 100%);
            transform: translateY(-4px) scale(1.025);
            border-color: #2563eb44;
        }
        .admin-option-card .card-icon {
            font-size: 2.4rem;
            margin-bottom: 1rem;
            width: 54px; height: 54px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            background: #e0e7ff;
            box-shadow: 0 1px 7px #c7d2fe44;
        }
        .admin-option-card .card-icon.user { background: linear-gradient(135deg, #60a5fa 60%, #dbeafe 100%); color: #2563eb; }
        .admin-option-card .card-icon.property { background: linear-gradient(135deg, #facc15 65%, #fef9c3 100%); color: #b45309; }
        .admin-option-card .card-icon.table { background: linear-gradient(135deg, #34d399 60%, #d1fae5 100%); color: #047857; }
        .admin-option-card .card-title {
            font-size: 1.13rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
            text-align: center;
        }
        .admin-option-card .card-desc {
            font-size: 0.98rem;
            color: #64748b;
            text-align: center;
        }
        @media (max-width: 900px) {
            .admin-options-grid { flex-direction: column; align-items: stretch; gap: 1.2rem; }
            .admin-option-card { max-width: 100%; min-width: 0; }
        }
        @media (max-width: 600px) {
            .admin-container { padding: 1.2rem 0.4rem; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="profile-badge">
            <div class="profile-icon"><i class="fa-solid fa-user-shield"></i></div>
            <div class="profile-name">Bienvenue, <?php echo htmlspecialchars($_SESSION['admin_nom']); ?> !</div>
        </div>
        <div style="font-size:1.07rem;color:#64748b;margin-bottom:1.9rem;">Tableau de bord administrateur</div>
        <div class="admin-options-grid">
            <a class="admin-option-card" href="admin_add_user.php">
                <div class="card-icon user"><i class="fa-solid fa-user-plus"></i></div>
                <div class="card-title">Ajouter un utilisateur</div>
                <div class="card-desc">Créer un nouveau compte utilisateur avec toutes ses informations.</div>
            </a>
            <a class="admin-option-card" href="admin_add_property.php">
                <div class="card-icon property"><i class="fa-solid fa-house-circle-check"></i></div>
                <div class="card-title">Ajouter une propriété</div>
                <div class="card-desc">Enregistrer une nouvelle propriété immobilière dans la base.</div>
            </a>
            <a class="admin-option-card" href="admin_users_properties.php">
                <div class="card-icon table"><i class="fa-solid fa-table-list"></i></div>
                <div class="card-title">Voir table utilisateurs & propriétés</div>
                <div class="card-desc">Consulter, filtrer et gérer tous les utilisateurs et leurs propriétés.</div>
            </a>
        </div>
        <form method="post" action="backend/admin_logout.php" style="margin:0;">
            <button type="submit" class="admin-btn logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</button>
        </form>
    </div>
</body>
</html> 