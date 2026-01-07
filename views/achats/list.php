<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupérer tous les achats, même si l'article a été supprimé
$achats = $pdo->prepare("
    SELECT 
        achats.id,
        articles.nom AS article_nom,
        achats.quantity,
        achats.prix_total,
        achats.date_achat
    FROM achats
    LEFT JOIN articles ON articles.id = achats.article_id
    WHERE achats.user_id = :uid
    ORDER BY achats.id DESC
");
$achats->execute(['uid' => $user['id']]);
$achats = $achats->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Achats - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<?php include '../partials/sidebar.php'; ?>

<div class="flex-1 p-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🛒 Liste des achats</h2>
        <a href="add.php" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#5B21B6]">
    Nouvel achat
     </a>

    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-[#F3F0FF]">
                <tr>
                    <th class="p-3">Article</th>
                    <th class="p-3">Quantité</th>
                    <th class="p-3">Prix total (FCFA)</th>
                    <th class="p-3">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($achats) === 0): ?>
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Aucun achat enregistré
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($achats as $a): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 font-medium">
                            <?= htmlspecialchars($a['article_nom'] ?? 'Article supprimé') ?>
                        </td>
                        <td class="p-3"><?= $a['quantity'] ?></td>
                        <td class="p-3 font-semibold">
                            <?= number_format($a['prix_total'], 0, ',', ' ') ?> FCFA
                        </td>
                        <td class="p-3"><?= date('d/m/Y', strtotime($a['date_achat'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
