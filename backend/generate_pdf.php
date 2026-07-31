<?php
ini_set('display_errors', 1); // À désactiver en production
error_reporting(E_ALL);
require_once 'config.php';
$database = new Database();
$conn = $database->getConnection();
if (!$conn) {
    die("Erreur de connexion à la base de données");
}
require_once __DIR__ . '/../vendor/autoload.php';

if (!isset($_GET['numero_article']) || !isset($_GET['year'])) {
    $conn->close();
    die("Paramètres manquants.");
}

$numero_article = $_GET['numero_article'];
$year = $_GET['year'];

$stmt = $conn->prepare("SELECT p.*, u.first_name, u.last_name, u.CIN, u.address, u.first_name_ar, u.last_name_ar, s.montant, s.paid_at 
                        FROM properties p 
                        JOIN users u ON p.user_id = u.id 
                        JOIN situations s ON s.properties_id = p.id 
                        WHERE p.numero_article = ? AND s.annee = ? AND s.statut = 1");
if (!$stmt) {
    $conn->close();
    die("Erreur préparation requête : " . $conn->error);
}
$stmt->bind_param("si", $numero_article, $year);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $conn->close();
    die("Aucun bien payé trouvé.");
}

$data = $result->fetch_assoc();
$conn->close();

// Variables dynamiques
$nom_fr = $data['first_name'] . ' ' . $data['last_name'];
$nom_ar = $data['first_name_ar'] . ' ' . $data['last_name_ar'];
$cin = $data['CIN'];
$article = $data['numero_article'];
$adresse = $data['address'];
$titre_foncier = rand(10000000, 99999999);
$date = date('d-m-Y');
$code = "184d7dffb540e231";

// Création du dossier temporaire si besoin
$tmpDir = __DIR__ . '/../../tmp';
if (!file_exists($tmpDir)) {
    mkdir($tmpDir, 0777, true);
}

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'dejavusans',
    'tempDir' => '/tmp',
    'setAutoTopMargin' => 'stretch',
    'setAutoBottomMargin' => 'stretch'
]);

$html = '
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: "Roboto", Arial, sans-serif; background: #fff; margin: 0; padding: 0; }
    .pdf-container { max-width: 700px; margin: 0 auto; padding: 32px 32px 24px 32px; }
    .logo { display: block; margin: 0 auto 18px auto; width: 90px; }
    .title { text-align: center; font-size: 1.2em; font-weight: bold; color: #1a2956; margin-bottom: 10px; }
    .subtitle { text-align: center; font-size: 1em; color: #333; margin-bottom: 18px; }
    .bilingual-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px; }
    .fr, .ar { width: 48%; font-size: 10pt; line-height: 1.5; }
    .ar { font-family: "dejavusans", "Amiri", serif; direction: rtl; text-align: right; }
    .fr { text-align: left; }
    .label { font-weight: bold; }
    .value { font-weight: normal; }
    .footer { border-top: 1px solid #e0e0e0; margin-top: 18px; padding-top: 8px; font-size: 9pt; color: #888; text-align: center; }
    .verification { font-size: 10pt; color: #222; font-weight: 500; margin-top: 6px; letter-spacing: 1px; }
  </style>
</head>
<body>
  <div class="pdf-container">
    <img src="../assets/logo3.png" class="logo" alt="Logo DGI" />
    <div class="title">
      بطاقة المعلومات المتعلقة بأداء الضرائب و الرسوم التي تتكلف بها المديرية العامة للضرائب<br>
      Fiche de renseignements relative au paiement des impôts et taxes pris en charge par la Direction Générale des Impôts grevant l\'immeuble
    </div>
    <div class="subtitle">
      Fiche N° : '.$code.' &nbsp; | &nbsp; رقم البطاقة : '.$code.'
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">Nom et Prénom(s) / Raison Sociale :</span> <span class="value">'.$nom_fr.'</span></div>
      <div class="ar"><span class="label">الاسم العائلي والشخصي أو العنوان التجاري :</span> <span class="value">'.$nom_ar.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">Adresse :</span> <span class="value">'.$adresse.'</span></div>
      <div class="ar"><span class="label">العنوان :</span> <span class="value">'.$adresse.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">N° CNIE :</span> <span class="value">'.$cin.'</span></div>
      <div class="ar"><span class="label">رقم البطاقة الوطنية :</span> <span class="value">'.$cin.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">N° d\'article :</span> <span class="value">'.$article.'</span></div>
      <div class="ar"><span class="label">رقم الجدول :</span> <span class="value">'.$article.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">Année :</span> <span class="value">'.$year.'</span></div>
      <div class="ar"><span class="label">السنة :</span> <span class="value">'.$year.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">Montant total :</span> <span class="value">'.$titre_foncier.'</span></div>
      <div class="ar"><span class="label">المبلغ الإجمالي :</span> <span class="value">'.$titre_foncier.'</span></div>
    </div>
    <div class="bilingual-row">
      <div class="fr"><span class="label">Date :</span> <span class="value">'.$date.'</span></div>
      <div class="ar"><span class="label">التاريخ :</span> <span class="value">'.$date.'</span></div>
    </div>
    <div class="footer">
      <div class="verification">
        Code de vérification : <strong>'.$code.'</strong>
      </div>
      <div>
        Vérifiez l\'authenticité sur : <a href="https://www.tax.gov.ma" style="color:#457b9d;">www.tax.gov.ma</a>
      </div>
      <div style="margin-top:6px;">&copy; Direction Générale des Impôts - Royaume du Maroc</div>
    </div>
  </div>
</body>
</html>
';

$mpdf->WriteHTML($html);
$mpdf->Output('confirmation_paiement.pdf', 'I');