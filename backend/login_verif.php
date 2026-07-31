<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'config.php';

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, email_user, password_user, CIN FROM users WHERE email_user = ? LIMIT 1");
    if (!$stmt) {
        header('Location: ../login_verif.html?error=stmt');
        exit;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password_user'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email_user'];
            $_SESSION['user_cin'] = $user['CIN'];
            $conn->close();
            header('Location: ../verifier_paiement.php');
            exit;
        }
    }
    $conn->close();
    header('Location: ../login_verif.html?error=1');
    exit;
} else {
    header('Location: ../login_verif.html');
    exit;
} 