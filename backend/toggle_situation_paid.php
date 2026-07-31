<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

if (!isset($_POST['situation_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing situation_id"]);
    exit;
}
$situation_id = intval($_POST['situation_id']);

// Fetch current status
$sql = "SELECT statut FROM situations WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $situation_id);
$stmt->execute();
$stmt->bind_result($statut);
if ($stmt->fetch()) {
    $new_statut = ($statut == 'paid') ? 'unpaid' : 'paid';
    $stmt->close();
    $update = $conn->prepare("UPDATE situations SET statut = ? WHERE id = ?");
    $update->bind_param("si", $new_statut, $situation_id);
    if ($update->execute()) {
        echo json_encode(["status" => "success", "new_statut" => $new_statut]);
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed"]);
    }
    $update->close();
} else {
    echo json_encode(["status" => "error", "message" => "Situation not found"]);
}
$conn->close();
