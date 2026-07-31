<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login_verif.html');
    exit;
}
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'backend/config.php';
$database = new Database();
$conn = $database->getConnection();

$result_message = '';
$show_pdf_link = false;
$numero_article = $cin = $year = '';
$details = [];
if (isset($_GET['numero_article'], $_GET['cin'], $_GET['annee'])) {
    $numero_article = $_GET['numero_article'];
    $cin = $_GET['cin'];
    $year = $_GET['annee'];
    $stmt = $conn->prepare("SELECT p.*, u.first_name, u.last_name, u.CIN, u.address, u.first_name_ar, u.last_name_ar, s.montant, s.paid_at 
        FROM properties p 
        JOIN users u ON p.user_id = u.id 
        JOIN situations s ON s.properties_id = p.id 
        WHERE p.numero_article = ? AND u.cin = ? AND s.annee = ? AND s.statut = 1");
    $stmt->bind_param("ssi", $numero_article, $cin, $year);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $details = [
            'Nom' => $row['first_name'] . ' ' . $row['last_name'],
            'CIN' => $row['CIN'],
            'Année' => $year,
            "Numéro d'article" => $numero_article,
            'Montant payé' => $row['montant'] . ' DH',
            'Date de paiement' => $row['paid_at'],
        ];
        $result_message = '<div style="color:green;font-weight:bold;">Paiement trouvé :</div>';
        $show_pdf_link = true;
    } else {
        $result_message = '<span style="color:red;font-weight:bold;">Aucun paiement trouvé ❌</span>';
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérifier un paiement</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(180deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Montserrat', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .header-logos {
            width: 100%;
            max-width: 500px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }
        .logo-dgi {
            width: 200px;
            height: auto;
        }
        .logo-dgi.clickable-logo {
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .logo-dgi.clickable-logo:hover {
            opacity: 0.7;
        }
        .logo-maroc {
            width: 110px;
            height: auto;
        }
        .verif-title {
            text-align: center;
            width: 100%;
            margin-bottom: 1.5rem;
        }
        .details-table {
            margin: 18px auto 0 auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            min-width: 320px;
        }
        .details-table td {
            padding: 10px 18px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 1.08rem;
        }
        .details-table tr:last-child td {
            border-bottom: none;
        }
        .details-table td.label {
            font-weight: 600;
            color: #1a2956;
            background: #f5f7fa;
            width: 160px;
        }
        .details-table td.value {
            color: #222;
        }
    </style>
</head>
<body>
    <div class="header-logos">
        <a href="logout_user.php" style="display:inline-block;"><img src="assets/logo3.png" alt="Logo DGI" class="logo-dgi clickable-logo"></a>
        <img src="assets/LOGOmaroc.svg.png" alt="Logo Maroc" class="logo-maroc">
    </div>
    <div class="verif-title">
        <h2>Vérifier un paiement foncier</h2>
    </div>
    <form class="verif-container" method="get" action="">
        <label>Année</label>
        <input type="text" name="annee" required value="<?php echo htmlspecialchars($year); ?>">
        <label>Numéro d'article</label>
        <input type="text" name="numero_article" required value="<?php echo htmlspecialchars($numero_article); ?>">
        <label>CIN</label>
        <input type="text" name="cin" required value="<?php echo htmlspecialchars($cin); ?>">
        <button type="submit">Vérifier</button>
        <div style="margin-top:18px; font-size:1.1rem; width:100%; text-align:center;">
            <?php if ($result_message) echo $result_message; ?>
            <?php if (!empty($details)): ?>
                <table class="details-table">
                    <?php foreach ($details as $label => $value): ?>
                        <tr><td class="label"><?php echo htmlspecialchars($label); ?></td><td class="value"><?php echo htmlspecialchars($value); ?></td></tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
            <?php if ($show_pdf_link): ?>
                <br><a href="backend/generate_pdf.php?numero_article=<?php echo urlencode($numero_article); ?>&year=<?php echo urlencode($year); ?>" target="_blank" style="display:inline-block;margin-top:14px;padding:10px 18px;background:#0077b6;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;">Télécharger le reçu PDF</a>
            <?php endif; ?>
        </div>
    </form>
</body>
</html> 