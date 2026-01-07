<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];
if (is_string($user)) $user = ['nom' => $user];

// --- Statistiques globales ---
$ventes_total = (int)$pdo->query("SELECT COALESCE(SUM(prix_total),0) FROM ventes")->fetchColumn();
$depenses_total = (int)$pdo->query("SELECT COALESCE(SUM(montant),0) FROM depenses")->fetchColumn();
$achats_total = (int)$pdo->query("SELECT COALESCE(SUM(prix_total),0) FROM achats")->fetchColumn();
$stock_total = (int)$pdo->query("
    SELECT COALESCE(SUM(CASE WHEN type='entree' THEN quantity ELSE 0 END),0) -
           COALESCE(SUM(CASE WHEN type='sortie' THEN quantity ELSE 0 END),0)
    FROM stock
")->fetchColumn();

// --- Statistiques mensuelles ventes/dépenses ---
$ventes_mensuelles = $pdo->query("
    SELECT MONTH(date_vente) AS mois, COALESCE(SUM(prix_total),0) AS total
    FROM ventes
    GROUP BY mois
")->fetchAll(PDO::FETCH_KEY_PAIR);

$depenses_mensuelles = $pdo->query("
    SELECT MONTH(date_depense) AS mois, COALESCE(SUM(montant),0) AS total
    FROM depenses
    GROUP BY mois
")->fetchAll(PDO::FETCH_KEY_PAIR);

// Préparer les données pour 12 mois
$mois_labels = ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Août','Sep','Oct','Nov','Déc'];
$ventes = $depenses = $pertes = [];
for ($i=1; $i<=12; $i++) {
    $v = isset($ventes_mensuelles[$i]) ? (int)$ventes_mensuelles[$i] : 0;
    $d = isset($depenses_mensuelles[$i]) ? (int)$depenses_mensuelles[$i] : 0;
    $ventes[] = $v;
    $depenses[] = $d;
    $pertes[] = $d - $v; // positif = dépense > vente (perte)
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Statistiques - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<div class="flex-1 flex flex-col">

    <!-- Header -->
    <?php include '../partials/header.php'; ?>

    <div class="p-8">

        <!-- Cartes statistiques -->
        <div class="grid grid-cols-4 gap-6 mb-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-sm text-gray-500">Ventes</h3>
                <p class="text-2xl font-bold text-[#4C1D95]"><?= number_format($ventes_total,0,',',' ') ?> FCFA</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-sm text-gray-500">Dépenses</h3>
                <p class="text-2xl font-bold text-[#EC4899]"><?= number_format($depenses_total,0,',',' ') ?> FCFA</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-sm text-gray-500">Achats</h3>
                <p class="text-2xl font-bold text-[#7C3AED]"><?= number_format($achats_total,0,',',' ') ?> FCFA</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-sm text-gray-500">Stock</h3>
                <p class="text-2xl font-bold text-[#4C1D95]"><?= number_format($stock_total,0,',',' ') ?> FCFA</p>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div class="bg-white p-6 rounded-lg shadow max-h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Répartition des flux</h3>
                <canvas id="chartFlux"></canvas>
            </div>
            <div class="bg-white p-6 rounded-lg shadow max-h-[400px]">
                <h3 class="text-lg font-semibold mb-4">Ventes / Dépenses / Pertes par mois</h3>
                <canvas id="chartMensuel"></canvas>
            </div>
        </div>

    </div>
</div>

<script>
// Doughnut : Ventes / Dépenses / Achats
const ctxFlux = document.getElementById('chartFlux').getContext('2d');
new Chart(ctxFlux, {
    type: 'doughnut',
    data: {
        labels: ['Ventes','Dépenses','Achats'],
        datasets: [{ 
            data: [<?= $ventes_total ?>, <?= $depenses_total ?>, <?= $achats_total ?>],
            backgroundColor: ['#7C3AED','#EC4899','#A78BFA']
        }]
    },
    options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
});

// Bar chart : Ventes vs Dépenses vs Pertes
const ctxMensuel = document.getElementById('chartMensuel').getContext('2d');
new Chart(ctxMensuel, {
    type: 'bar',
    data: {
        labels: <?= json_encode($mois_labels) ?>,
        datasets: [
            { label:'Ventes', data: <?= json_encode($ventes) ?>, backgroundColor:'#7C3AED' },
            { label:'Dépenses', data: <?= json_encode($depenses) ?>, backgroundColor:'#EC4899' },
            { label:'Pertes', data: <?= json_encode($pertes) ?>, backgroundColor:'#F59E0B' }
        ]
    },
    options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
});
</script>

</body>
</html>
