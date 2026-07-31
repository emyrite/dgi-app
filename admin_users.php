<?php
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
    <title>Gestion des utilisateurs</title>
    <link rel="stylesheet" href="assets/admin_table.css">
</head>
<body>
<div class="admin-container">
    <h1>Gestion des utilisateurs</h1>
    <button class="refresh-btn" onclick="fetchUsers()">Rafraîchir</button>
    <table id="users-table" class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="4" class="empty-message">Chargement...</td></tr>
        </tbody>
    </table>
    <a href="admin_panel.php">Retour au menu admin</a>
</div>
<script>
function fetchUsers() {
    fetch('backend/list_users.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#users-table tbody');
            tbody.innerHTML = '';
            if (data.status === 'success' && data.data.length > 0) {
                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.id}</td>
                        <td>${row.first_name || ''}</td>
                        <td>${row.last_name || ''}</td>
                        <td>${row.email || ''}</td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="4" class="empty-message">Aucun utilisateur trouvé.</td></tr>';
            }
        })
        .catch(() => {
            document.querySelector('#users-table tbody').innerHTML = '<tr><td colspan="4" class="empty-message">Erreur de chargement.</td></tr>';
        });
}
document.addEventListener('DOMContentLoaded', fetchUsers);
</script>