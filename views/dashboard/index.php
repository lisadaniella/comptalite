<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];
$userId = $user['id'];

// Sécurisation du nom pour affichage
if (is_string($user)) $user = ['nom' => $user];

// -----------------------------
// CARTES DYNAMIQUES (indicateurs)
// -----------------------------
$stmt = $pdo->prepare("SELECT COALESCE(SUM(prix_total),0) FROM ventes WHERE user_id = ?");
$stmt->execute([$userId]);
$ventes_total = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(montant),0) FROM depenses WHERE user_id = ?");
$stmt->execute([$userId]);
$depenses_total = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(prix_total),0) FROM achats WHERE user_id = ?");
$stmt->execute([$userId]);
$achats_total = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(CASE WHEN type='entree' THEN quantity ELSE 0 END),0) -
           COALESCE(SUM(CASE WHEN type='sortie' THEN quantity ELSE 0 END),0)
    FROM stock WHERE user_id = ?
");
$stmt->execute([$userId]);
$stock_total = (int)$stmt->fetchColumn();

// -----------------------------
// DERNIERES VENTES
// -----------------------------
$stmt = $pdo->prepare("
    SELECT v.date_vente, a.nom AS article_nom, v.prix_total 
    FROM ventes v 
    JOIN articles a ON a.id = v.article_id 
    WHERE v.user_id = ? 
    ORDER BY v.date_vente DESC 
    LIMIT 5
");
$stmt->execute([$userId]);
$dernieres_ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// -----------------------------
// GRAPHIQUES : Revenus vs Pertes par mois
// -----------------------------
$mois_labels = ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Août','Sep','Oct','Nov','Déc'];
$revenus_par_mois = [];
$pertes_par_mois = [];

foreach(range(1,12) as $m){
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(prix_total),0) FROM ventes WHERE user_id = ? AND MONTH(date_vente) = ?");
    $stmt->execute([$userId, $m]);
    $revenus_par_mois[] = (int)$stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COALESCE(SUM(montant),0) FROM depenses WHERE user_id = ? AND MONTH(date_depense) = ?");
    $stmt->execute([$userId, $m]);
    $pertes_par_mois[] = (int)$stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard - ComptaLite</title>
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

        <!-- Cartes dynamiques -->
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
                <p class="text-2xl font-bold text-[#4C1D95]"><?= number_format($stock_total,0,',',' ') ?></p>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div class="bg-white p-6 rounded-lg shadow max-h-[400px]">
                <canvas id="chartFlux"></canvas>
            </div>
            <div class="bg-white p-6 rounded-lg shadow max-h-[400px]">
                <canvas id="chartRevenusPertes"></canvas>
            </div>
        </div>

        <!-- Tableau des dernières ventes -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-semibold mb-4">Dernières ventes</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F3F0FF]">
                        <th class="p-2 border">Date</th>
                        <th class="p-2 border">Article</th>
                        <th class="p-2 border">Montant (FCFA)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($dernieres_ventes) === 0): ?>
                        <tr>
                            <td colspan="3" class="p-2 text-center text-gray-500">Aucune vente</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($dernieres_ventes as $v): ?>
                        <tr>
                            <td class="p-2 border"><?= date('d/m/Y H:i', strtotime($v['date_vente'])) ?></td>
                            <td class="p-2 border"><?= htmlspecialchars($v['article_nom']) ?></td>
                            <td class="p-2 border"><?= number_format($v['prix_total'],0,',',' ') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
// Graphique Doughnut : Flux
const ctxFlux = document.getElementById('chartFlux').getContext('2d');
new Chart(ctxFlux, {
    type: 'doughnut',
    data: {
        labels: ['Ventes', 'Dépenses', 'Achats'],
        datasets: [{
            data: [<?= $ventes_total ?>, <?= $depenses_total ?>, <?= $achats_total ?>],
            backgroundColor: ['#7C3AED','#EC4899','#A78BFA']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// Graphique Bar : Revenus / Pertes
const ctxRevenusPertes = document.getElementById('chartRevenusPertes').getContext('2d');
new Chart(ctxRevenusPertes, {
    type: 'bar',
    data: {
        labels: <?= json_encode($mois_labels) ?>,
        datasets: [
            { label: 'Revenus', data: <?= json_encode($revenus_par_mois) ?>, backgroundColor: '#7C3AED' },
            { label: 'Pertes', data: <?= json_encode($pertes_par_mois) ?>, backgroundColor: '#EC4899' }
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>

</body>
</html>
