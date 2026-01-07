<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupérer les articles de l'utilisateur avec stock calculé depuis achats et ventes
$stmt = $pdo->prepare("
    SELECT 
        a.id,
        a.nom,
        a.prix,
        COALESCE((SELECT SUM(quantity) FROM achats WHERE article_id = a.id AND user_id = :uid1), 0) AS total_achat,
        COALESCE((SELECT SUM(quantity) FROM ventes WHERE article_id = a.id AND user_id = :uid2), 0) AS total_vente,
        COALESCE((SELECT SUM(quantity) FROM achats WHERE article_id = a.id AND user_id = :uid3), 0) -
        COALESCE((SELECT SUM(quantity) FROM ventes WHERE article_id = a.id AND user_id = :uid4), 0) AS stock_disponible
    FROM articles a
    WHERE a.user_id = :uid5
    ORDER BY a.nom ASC
");
$stmt->execute([
    'uid1' => $user['id'],
    'uid2' => $user['id'],
    'uid3' => $user['id'],
    'uid4' => $user['id'],
    'uid5' => $user['id']
]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'] ?? null;
    $quantity   = (int)($_POST['quantity'] ?? 0);

    if (!$article_id || $quantity <= 0) {
        $error = "Tous les champs sont requis et la quantité doit être > 0.";
    } else {
        // Vérifier le stock réel
        $stmt = $pdo->prepare("
            SELECT COALESCE((SELECT SUM(quantity) FROM achats WHERE article_id = ? AND user_id = ?),0) -
                   COALESCE((SELECT SUM(quantity) FROM ventes WHERE article_id = ? AND user_id = ?),0) AS stock_disponible
        ");
        $stmt->execute([$article_id, $user['id'], $article_id, $user['id']]);
        $stock = (int)$stmt->fetchColumn();

        if ($quantity > $stock) {
            $error = "Stock insuffisant. Quantité disponible : $stock";
        } else {
            // Récupérer le prix
            $stmt = $pdo->prepare("SELECT prix FROM articles WHERE id = ? AND user_id = ?");
            $stmt->execute([$article_id, $user['id']]);
            $prix = $stmt->fetchColumn();

            $prix_total = $prix * $quantity;

            // Enregistrer la vente avec l'ID de l'utilisateur
            $stmt = $pdo->prepare("
                INSERT INTO ventes (article_id, quantity, prix_total, date_vente, user_id)
                VALUES (?, ?, ?, NOW(), ?)
            ");
            $stmt->execute([$article_id, $quantity, $prix_total, $user['id']]);

            header('Location: list.php'); // redirection vers la liste des ventes
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une vente - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

    <!-- Sidebar -->
    <?php include '../partials/sidebar.php'; ?>

    <!-- Contenu principal -->
    <div class="flex-1 p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">💲 Ajouter une vente</h2>
            <div class="flex items-center gap-2 bg-[#F3F0FF] px-3 py-2 rounded">
                <span>👤</span>
                <span><?= htmlspecialchars($user['nom']) ?></span>
            </div>
        </div>

        <!-- Message d'erreur -->
        <?php if($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Formulaire de vente -->
        <form method="POST" class="bg-white p-6 rounded-lg shadow max-w-md flex flex-col gap-4">

            <!-- Article -->
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Article</label>
                <select name="article_id" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#7C3AED]" required>
                    <option value="">-- Sélectionnez un article --</option>
                    <?php foreach($articles as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= $a['stock_disponible'] <= 0 ? 'disabled class="text-gray-400"' : '' ?>>
                            <?= htmlspecialchars($a['nom']) ?> (Stock dispo: <?= $a['stock_disponible'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Quantité -->
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Quantité</label>
                <input type="number" name="quantity" min="1" class="w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#7C3AED]" required>
            </div>

            <!-- Bouton -->
            <button type="submit" class="bg-[#EC4899] text-white px-4 py-2 rounded hover:bg-[#D9267E] transition">
                Enregistrer la vente
            </button>

        </form>
    </div>

</body>
</html>
