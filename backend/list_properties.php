<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$sql = "SELECT p.*, u.first_name, u.last_name FROM properties p JOIN users u ON p.user_id = u.id ORDER BY p.id DESC";
$result = $conn->query($sql);

$properties = [];
while ($row = $result->fetch_assoc()) {
    $properties[] = $row;
}
echo json_encode(["status" => "success", "data" => $properties]);
$conn->close();
