<?php



header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 1); // À désactiver en production
error_reporting(E_ALL);


require_once 'config.php';

if (!empty($_GET['numero_article']) && !empty($_GET['year'])) {
    $numero_article = $_GET['numero_article'];
    $year = $_GET['year'];

    $sql = "SELECT * FROM properties WHERE numero_article = ? AND year = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Erreur préparation requête."]);
        $conn->close();
        exit;
    }
    $stmt->bind_param("ss", $numero_article, $year);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $property = $result->fetch_assoc();
        if ($property['is_paid']) {
            echo json_encode([
                "status" => "paid",
                "data" => $property
            ]);
        } else {
            echo json_encode([
                "status" => "unpaid",
                "message" => "Ce bien n'est pas encore payé."
            ]);
        }
    } else {
        echo json_encode([
            "status" => "not_found",
            "message" => "Aucun bien trouvé."
        ]);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Paramètres manquants."
    ]);
    $conn->close();
}
?>