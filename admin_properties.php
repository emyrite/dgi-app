<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: backend/admin_login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des propriétés</title>
    <link rel="stylesheet" href="assets/admin_table.css">
</head>
<body>
<div class="admin-container">
    <h1>Gestion des propriétés</h1>
    <button class="refresh-btn" onclick="fetchProperties()">Rafraîchir</button>
    <table id="properties-table" class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Propriétaire</th>
                <th>Numéro article</th>
                <th>Année</th>
                <th>Adresse</th>
                <th>Payée ?</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="6" class="empty-message">Chargement...</td></tr>
        </tbody>
    </table>
    <a href="admin_panel.php">Retour au menu admin</a>
</div>
<script>
function fetchProperties() {
    fetch('backend/list_properties.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#properties-table tbody');
            tbody.innerHTML = '';
            if (data.status === 'success' && data.data.length > 0) {
                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.id}</td>
                        <td>${row.first_name || ''} ${row.last_name || ''}</td>
                        <td>${row.numero_article || ''}</td>
                        <td>${row.year || ''}</td>
                        <td>${row.adresse || ''}</td>
                        <td>${row.is_paid == 1 ? 'Oui' : 'Non'}</td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="6" class="empty-message">Aucune propriété trouvée.</td></tr>';
            }
        })
        .catch(() => {
            document.querySelector('#properties-table tbody').innerHTML = '<tr><td colspan="6" class="empty-message">Erreur de chargement.</td></tr>';
        });
}
document.addEventListener('DOMContentLoaded', fetchProperties);
</script>