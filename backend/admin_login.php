<?php
ini_set('display_errors', 1); // À désactiver en production
error_reporting(E_ALL);
session_start();
require_once 'config.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) {
    // Erreur de connexion à la base
    header('Location: /dgi-app/admin_login.html?error=db');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Vérification des champs
    if ($id === '' || $email === '' || $password === '') {
        header('Location: /dgi-app/admin_login.html?error=empty');
        exit;
    }
    // CAPTCHA check
    $captcha = trim($_POST['captcha'] ?? '');
    if ($captcha === '' || !isset($_SESSION['captcha_code']) || strcasecmp($captcha, $_SESSION['captcha_code']) !== 0) {
        header('Location: /dgi-app/admin_login.html?error=captcha');
        exit;
    }

    // Recherche de l'admin par id et email
    $stmt = $conn->prepare("SELECT id, email, password, nom FROM admins WHERE id = ? AND email = ? LIMIT 1");
    if (!$stmt) {
        header('Location: /dgi-app/admin_login.html?error=stmt');
        exit;
    }
    $stmt->bind_param("is", $id, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_nom'] = $admin['nom'];
            $conn->close();
            header('Location: /dgi-app/admin_panel.php');
            exit;
        } else {
            $conn->close();
            header('Location: /dgi-app/admin_login.html?error=wrongpass');
            exit;
        }
    } else {
        $conn->close();
        header('Location: /dgi-app/admin_login.html?error=notfound');
        exit;
    }
} else {
    header('Location: /dgi-app/admin_login.html');
    exit;
} 