<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$sql = "SELECT s.*, u.first_name, u.last_name, p.numero_article, p.year, p.adresse FROM situations s JOIN users u ON s.user_id = u.id JOIN properties p ON s.property_id = p.id ORDER BY s.id DESC";
$result = $conn->query($sql);

$situations = [];
while ($row = $result->fetch_assoc()) {
    $situations[] = $row;
}
echo json_encode(["status" => "success", "data" => $situations]);
$conn->close();
