<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupérer tous les articles avec stock disponible calculé
$articles = $pdo->query("
    SELECT a.id, a.nom,
           COALESCE(SUM(CASE WHEN s.type='entree' THEN s.quantity ELSE 0 END) -
                    SUM(CASE WHEN s.type='sortie' THEN s.quantity ELSE 0 END), 0) AS stock_disponible
    FROM articles a
    LEFT JOIN stock s ON a.id = s.article_id
    GROUP BY a.id
    ORDER BY a.nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'] ?? null;
    $type       = $_POST['type'] ?? null; // entree ou sortie
    $quantity   = (int)($_POST['quantity'] ?? 0);

    if (!$article_id || !$type || $quantity <= 0) {
        $error = "Tous les champs sont requis et la quantité doit être supérieure à 0.";
    } else {
        // Récupérer stock actuel pour l'article
        $stmt = $pdo->prepare("
            SELECT COALESCE(SUM(CASE WHEN type='entree' THEN quantity ELSE 0 END) -
                            SUM(CASE WHEN type='sortie' THEN quantity ELSE 0 END), 0) AS stock_disponible
            FROM stock
            WHERE article_id = ?
        ");
        $stmt->execute([$article_id]);
        $stock = (int)$stmt->fetchColumn();

        if ($type === 'sortie' && $quantity > $stock) {
            $error = "Stock insuffisant. Quantité disponible : $stock";
        } else {
            // Insérer le mouvement
            $stmtInsert = $pdo->prepare("
                INSERT INTO stock (article_id, type, quantity, date_mouvement)
                VALUES (?, ?, ?, NOW())
            ");
            $stmtInsert->execute([$article_id, $type, $quantity]);

            $success = "Mouvement enregistré avec succès !";

            // Recalculer le stock disponible pour l'affichage
            $articles = $pdo->query("
                SELECT a.id, a.nom,
                       COALESCE(SUM(CASE WHEN s.type='entree' THEN s.quantity ELSE 0 END) -
                                SUM(CASE WHEN s.type='sortie' THEN s.quantity ELSE 0 END), 0) AS stock_disponible
                FROM articles a
                LEFT JOIN stock s ON a.id = s.article_id
                GROUP BY a.id
                ORDER BY a.nom ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un mouvement de stock - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<div class="flex-1 p-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📦 Ajouter un mouvement de stock</h2>
        <div class="flex items-center gap-2 bg-[#F3F0FF] px-3 py-2 rounded">
            <span>👤</span>
            <span><?= htmlspecialchars($user['nom']) ?></span>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <!-- Formulaire -->
    <form method="POST" class="bg-white p-6 rounded-lg shadow max-w-md flex flex-col gap-4">

        <div>
            <label class="block font-semibold mb-1">Article</label>
            <select name="article_id" class="w-full border p-2 rounded" required>
                <option value="">-- Sélectionnez un article --</option>
                <?php foreach ($articles as $a): ?>
                    <option value="<?= $a['id'] ?>">
                        <?= htmlspecialchars($a['nom']) ?> (Stock actuel: <?= $a['stock_disponible'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Type de mouvement</label>
            <select name="type" class="w-full border p-2 rounded" required>
                <option value="">-- Sélectionnez le type --</option>
                <option value="entree">Entrée (achat)</option>
                <option value="sortie">Sortie (vente)</option>
            </select>
        </div>

        <div>
            <label class="block font-semibold mb-1">Quantité</label>
            <input type="number" name="quantity" min="1" class="w-full border p-2 rounded" required>
        </div>

        <button type="submit" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#5B21B6] transition">
            Enregistrer le mouvement
        </button>

    </form>

    <!-- Tableau stock -->
    <div class="bg-white shadow rounded-lg overflow-hidden mt-8">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 border">Article</th>
                    <th class="p-3 border">Type</th>
                    <th class="p-3 border">Quantité</th>
                    <th class="p-3 border">Stock après mouvement</th>
                    <th class="p-3 border">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Afficher tous les mouvements récents
                $mouvements = $pdo->query("
                    SELECT s.id, a.nom AS article_nom, s.type, s.quantity, s.date_mouvement,
                           COALESCE(SUM(CASE WHEN s2.type='entree' THEN s2.quantity ELSE 0 END) -
                                    SUM(CASE WHEN s2.type='sortie' THEN s2.quantity ELSE 0 END),0) AS stock_apres
                    FROM stock s
                    JOIN articles a ON a.id = s.article_id
                    LEFT JOIN stock s2 ON s.article_id = s2.article_id AND s2.date_mouvement <= s.date_mouvement
                    GROUP BY s.id
                    ORDER BY s.date_mouvement DESC
                ")->fetchAll(PDO::FETCH_ASSOC);

                if (!$mouvements) {
                    echo '<tr><td colspan="5" class="p-4 text-center text-gray-500">Aucun mouvement enregistré</td></tr>';
                } else {
                    foreach ($mouvements as $s): ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3"><?= htmlspecialchars($s['article_nom']) ?></td>
                            <td class="p-3">
                                <?php if ($s['type']==='entree'): ?>
                                    <span class="text-green-600 font-semibold">Entrée</span>
                                <?php else: ?>
                                    <span class="text-red-600 font-semibold">Sortie</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3"><?= (int)$s['quantity'] ?></td>
                            <td class="p-3"><?= (int)$s['stock_apres'] ?></td>
                            <td class="p-3"><?= date('d/m/Y H:i', strtotime($s['date_mouvement'])) ?></td>
                        </tr>
                    <?php endforeach;
                }
                ?>
            </tbody>
        </table>
    </div>

</div>
</body>
</html>
