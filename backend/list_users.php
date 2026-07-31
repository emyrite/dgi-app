<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';
$database = new Database();
$conn = $database->getConnection();

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
echo json_encode(["status" => "success", "data" => $users]);
$conn->close();
