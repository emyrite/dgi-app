<?php
ini_set('display_errors', 1); // À désactiver en production
error_reporting(E_ALL);
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    // CAPTCHA check
    $captcha = trim($_POST['captcha'] ?? '');
    if ($captcha === '' || !isset($_SESSION['captcha_code']) || strcasecmp($captcha, $_SESSION['captcha_code']) !== 0) {
        header('Location: /dgi-app/user_login.html?error=captcha');
        exit;
    }

    $stmt = $conn->prepare("SELECT id, email, password, CIN FROM users WHERE email = ? LIMIT 1");
    if (!$stmt) {
        header('Location: /dgi-app/user_login.html?error=stmt');
        exit;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_cin'] = $user['CIN'];
            $conn->close();
            header('Location: /dgi-app/verifier_paiement.php');
            exit;
        }
    }
    $conn->close();
    header('Location: /dgi-app/user_login.html?error=1');
    exit;
}
$conn->close();
header('Location: /dgi-app/user_login.html');
exit; 