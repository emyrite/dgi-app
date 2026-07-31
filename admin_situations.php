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
    <title>Gestion des situations</title>
    <link rel="stylesheet" href="assets/admin_table.css">
</head>
<body>
<div class="admin-container">
    <h1>Gestion des situations</h1>
    <button class="refresh-btn" onclick="fetchSituations()">Rafraîchir</button>
    <table id="situations-table" class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Propriétaire</th>
                <th>Numéro article</th>
                <th>Année</th>
                <th>Adresse</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="7" class="empty-message">Chargement...</td></tr>
        </tbody>
    </table>
    <a href="admin_panel.php">Retour au menu admin</a>
</div>
<script>
function fetchSituations() {
    fetch('backend/list_situations.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#situations-table tbody');
            tbody.innerHTML = '';
            if (data.status === 'success' && data.data.length > 0) {
                data.data.forEach(row => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${row.id}</td>
                        <td>${row.first_name} ${row.last_name}</td>
                        <td>${row.numero_article}</td>
                        <td>${row.year}</td>
                        <td>${row.adresse}</td>
                        <td id="statut-${row.id}">${row.statut === 'paid' ? 'Payée' : 'Non payée'}</td>
                        <td><button onclick="togglePaid(${row.id})" class="refresh-btn" style="padding:6px 14px;font-size:0.98em;">${row.statut === 'paid' ? 'Marquer non payée' : 'Marquer payée'}</button></td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="7" class="empty-message">Aucune situation trouvée.</td></tr>';
            }
        })
        .catch(() => {
            document.querySelector('#situations-table tbody').innerHTML = '<tr><td colspan="7" class="empty-message">Erreur de chargement.</td></tr>';
        });
}
function togglePaid(id) {
    const formData = new FormData();
    formData.append('situation_id', id);
    fetch('backend/toggle_situation_paid.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            fetchSituations();
        } else {
            alert('Erreur lors de la mise à jour du statut.');
        }
    });
}
document.addEventListener('DOMContentLoaded', fetchSituations);
</script>