<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: /dgi-app/admin_login.html');
    exit;
}
require_once 'backend/config.php';
$database = new Database();
$conn = $database->getConnection();

$property_id = isset($_GET['property_id']) ? intval($_GET['property_id']) : 0;
$created_at = isset($_GET['created_at']) ? $_GET['created_at'] : '';
if (!$property_id || !$created_at) {
    echo "<p>Propriété non spécifiée.</p>";
    exit;
}

// Get year from created_at
$created_year = date('Y', strtotime($created_at));
$current_year = date('Y');
$years = range($created_year, $current_year);

// Handle form submit for editing/adding a situation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_year'])) {
    $edit_year = intval($_POST['edit_year']);
    $montant = floatval($_POST['montant']);
    $statut = isset($_POST['statut']) ? 1 : 0;
    $paid_at = isset($_POST['paid_at']) && $_POST['paid_at'] !== '' ? $_POST['paid_at'] : null;

    // Check if a situation already exists
    $check = $conn->prepare("SELECT id FROM situations WHERE properties_id = ? AND annee = ?");
    $check->bind_param("ii", $property_id, $edit_year);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        // Update
        $update = $conn->prepare("UPDATE situations SET montant = ?, statut = ?, paid_at = ? WHERE properties_id = ? AND annee = ?");
        $update->bind_param("dissi", $montant, $statut, $paid_at, $property_id, $edit_year);
        $update->execute();
        $update->close();
    } else {
        // Insert
        $insert = $conn->prepare("INSERT INTO situations (properties_id, annee, montant, statut, paid_at) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("iidis", $property_id, $edit_year, $montant, $statut, $paid_at);
        $insert->execute();
        $insert->close();
    }
    $check->close();
    // Refresh to avoid resubmission
    header("Location: admin_property_situations.php?property_id=$property_id&created_at=$created_at");
    exit;
}

// Fetch all situations for this property, indexed by year
$situations = [];
$sitres = $conn->prepare("SELECT * FROM situations WHERE properties_id = ?");
$sitres->bind_param("i", $property_id);
$sitres->execute();
$sit_result = $sitres->get_result();
while ($row = $sit_result->fetch_assoc()) {
    $situations[$row['annee']] = $row;
}
$sitres->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Situations de la propriété</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <style>
        body { font-family: 'Montserrat', Arial, sans-serif; background: #f5f7fa; margin: 0; }
        .container { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.12); padding: 2.5rem 2rem; }
        h2 { color: #1a2956; margin-bottom: 2rem; }
        ul { list-style: none; padding: 0; }
        li { padding: 0.7rem 1rem; border-bottom: 1px solid #e5e7eb; font-size: 1.1rem; display: flex; justify-content: space-between; align-items: center; }
        li:last-child { border-bottom: none; }
        .back-link { display: inline-block; margin-bottom: 1.5rem; color: #0077b6; text-decoration: none; font-weight: 600; }
        .year-label { font-weight: 600; color: #1a2956; min-width: 110px; display: inline-block; }
.situation-form { display: flex; align-items: center; gap: 0.7rem; margin-left: 1.5rem; }
.situation-form input[type='number'] { width: 80px; padding: 0.25rem 0.5rem; font-size: 1rem; border-radius: 0.3rem; border: 1px solid #ccc; }
.situation-form label { display: flex; align-items: center; font-size: 1rem; margin: 0; }
.situation-form input[type='checkbox'] { margin-right: 0.3rem; }
.situation-form input[type='date'] {
    padding: 0.5rem 1.2rem;
    font-size: 1.15rem;
    border-radius: 0.4rem;
    border: 2px solid #0077b6;
    background: #e0f4ff;
    transition: box-shadow 0.3s, border 0.3s, background 0.3s, opacity 0.3s;
    opacity: 1;
    min-width: 170px;
    height: 2.3rem;
}
.situation-form input[type='date'].highlight {
    box-shadow: 0 0 0 3px #90e0ef;
    border: 2.5px solid #0077b6;
    background: #caf0f8;
    opacity: 1;
    animation: fadeInDate 0.3s;
}
@keyframes fadeInDate {
    from { opacity: 0; }
    to { opacity: 1; }
}
.situation-form button { padding: 0.3rem 1rem; font-size: 1rem; border-radius: 0.4rem; border: none; background: #222; color: #fff; font-weight: 600; cursor: pointer; transition: background 0.2s; }
.situation-form button:hover { background: #0077b6; }
    </style>
</head>
<body>
    <div class="container">
        <a class="back-link" href="javascript:history.back()">&larr; Retour aux propriétés</a>
        <h2>Années de situation pour la propriété #<?= htmlspecialchars($property_id) ?></h2>
        <ul>
            <?php foreach ($years as $year): ?>
            <li>
                <span class="year-label">Année <?= htmlspecialchars($year) ?></span>
                <form method="post" class="situation-form">
                    <?php $sit = $situations[$year] ?? null; ?>
                    <input type="hidden" name="edit_year" value="<?= $year ?>">
                    <input type="number" name="montant" step="0.01" placeholder="Montant" value="<?= $sit ? htmlspecialchars($sit['montant']) : '' ?>" required>
                    <label>
                        <input type="checkbox" name="statut" value="1" <?= ($sit && $sit['statut']) ? 'checked' : '' ?>> Payée
                    </label>
                    <input type="date" name="paid_at" class="paid-date" value="<?= $sit && $sit['paid_at'] ? htmlspecialchars(date('Y-m-d', strtotime($sit['paid_at']))) : '' ?>" <?= ($sit && $sit['statut']) ? '' : 'style="display:none;"' ?> >
                    <button type="submit">Enregistrer</button>
                </form>
            </li>
            <?php endforeach; ?>
        <script>
        // Show/hide date input based on paid checkbox
        document.querySelectorAll('form').forEach(form => {
            const checkbox = form.querySelector('input[type="checkbox"][name="statut"]');
            const dateInput = form.querySelector('input[type="date"][name="paid_at"]');
            if (!checkbox || !dateInput) return;
            function toggleDate() {
                if (checkbox.checked) {
                    dateInput.style.display = '';
                    dateInput.required = true;
                    dateInput.classList.add('highlight');
                    setTimeout(() => dateInput.classList.remove('highlight'), 600);
                } else {
                    dateInput.style.display = 'none';
                    dateInput.required = false;
                    dateInput.value = '';
                    dateInput.classList.remove('highlight');
                }
            }
            checkbox.addEventListener('change', toggleDate);
            toggleDate();
        });
        </script>
        </ul>
    </div>
</body>
</html>
