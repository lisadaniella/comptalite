<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupérer les ventes de l'utilisateur connecté avec nom de l'article
$ventesStmt = $pdo->prepare("
    SELECT ventes.id, articles.nom AS article_nom, ventes.quantity, ventes.prix_total, ventes.date_vente
    FROM ventes
    JOIN articles ON articles.id = ventes.article_id
    WHERE ventes.user_id = :uid
    ORDER BY ventes.id DESC
");
$ventesStmt->execute(['uid' => $user['id']]);
$ventes = $ventesStmt->fetchAll(PDO::FETCH_ASSOC);

// Gestion de la suppression
if (isset($_GET['delete'])) {
    $vente_id = (int)$_GET['delete'];

    // Vérifier que la vente appartient bien à l'utilisateur
    $stmtCheck = $pdo->prepare("SELECT article_id, quantity FROM ventes WHERE id = ? AND user_id = ?");
    $stmtCheck->execute([$vente_id, $user['id']]);
    $vente = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($vente) {
        // Remettre le stock
        $stmtStock = $pdo->prepare("UPDATE articles SET quantity = quantity + ? WHERE id = ?");
        $stmtStock->execute([$vente['quantity'], $vente['article_id']]);

        // Supprimer le mouvement stock correspondant
        $stmtStockMov = $pdo->prepare("
            DELETE FROM stock 
            WHERE article_id = ? AND type = 'sortie' AND quantity = ? 
            ORDER BY date_mouvement DESC LIMIT 1
        ");
        $stmtStockMov->execute([$vente['article_id'], $vente['quantity']]);

        // Supprimer la vente
        $stmtDel = $pdo->prepare("DELETE FROM ventes WHERE id = ?");
        $stmtDel->execute([$vente_id]);
    }

    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ventes - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<!-- Contenu principal -->
<div class="flex-1 p-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💲 Liste des ventes</h2>
        <a href="add.php" class="bg-[#EC4899] text-white px-4 py-2 rounded hover:bg-[#D9267E] transition">
            Nouvelle vente
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">Article</th>
                    <th class="p-3 border">Quantité</th>
                    <th class="p-3 border">Prix total (FCFA)</th>
                    <th class="p-3 border">Date</th>
                    <th class="p-3 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($ventes) === 0): ?>
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">Aucune vente enregistrée</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($ventes as $v): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3"><?= htmlspecialchars($v['article_nom']) ?></td>
                        <td class="p-3"><?= (int)$v['quantity'] ?></td>
                        <td class="p-3"><?= number_format($v['prix_total'], 0, ',', ' ') ?> FCFA</td>
                        <td class="p-3"><?= date('d/m/Y', strtotime($v['date_vente'])) ?></td>
                        <td class="p-3 flex gap-2">
                            <a href="edit.php?id=<?= $v['id'] ?>" class="text-blue-600 hover:underline">Modifier</a>
                            <a href="list.php?delete=<?= $v['id'] ?>" class="text-red-600 hover:underline"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette vente ?')">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
