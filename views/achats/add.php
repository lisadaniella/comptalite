<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php'); // login.php dans la racine
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupérer les articles de l'utilisateur
$articles = $pdo->prepare("SELECT id, nom, quantity FROM articles WHERE user_id = :uid ORDER BY nom ASC");
$articles->execute(['uid' => $user['id']]);
$articles = $articles->fetchAll(PDO::FETCH_ASSOC);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article_id = $_POST['article_id'] ?? null;
    $quantity   = (int)($_POST['quantity'] ?? 0);

    if (!$article_id || $quantity <= 0) {
        $error = "Tous les champs sont requis et la quantité doit être supérieure à 0.";
    } else {
        try {
            $pdo->beginTransaction();

            // Ajouter l'achat
            $stmt_achat = $pdo->prepare("
                INSERT INTO achats (article_id, user_id, quantity, date_achat)
                VALUES (:article_id, :user_id, :quantity, NOW())
            ");
            $stmt_achat->execute([
                'article_id' => $article_id,
                'user_id'    => $user['id'],
                'quantity'   => $quantity
            ]);

            // Ajouter le mouvement dans stock
            $stmt_stock = $pdo->prepare("
                INSERT INTO stock (article_id, type, quantity, date_mouvement, user_id)
                VALUES (:article_id, 'entree', :quantity, NOW(), :user_id)
            ");
            $stmt_stock->execute([
                'article_id' => $article_id,
                'quantity'   => $quantity,
                'user_id'    => $user['id']
            ]);

            // Mettre à jour la quantité totale dans articles
            $update = $pdo->prepare("
                UPDATE articles
                SET quantity = quantity + :quantity
                WHERE id = :article_id AND user_id = :user_id
            ");
            $update->execute([
                'quantity'   => $quantity,
                'article_id' => $article_id,
                'user_id'    => $user['id']
            ]);

            $pdo->commit();

            // ✅ Redirection vers la liste des achats
            header('Location: list.php'); // Assurez-vous que list.php existe dans le même dossier
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Erreur lors de l'ajout de l'achat : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un achat - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<?php include '../partials/sidebar.php'; ?>

<div class="flex-1 p-8">
    <h2 class="text-2xl font-bold mb-6">📦 Ajouter un achat</h2>

    <?php if($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded-lg shadow max-w-md flex flex-col gap-4">

        <div>
            <label class="block mb-1 font-semibold text-gray-700">Article</label>
            <select name="article_id" class="w-full p-2 border rounded" required>
                <option value="">-- Sélectionnez un article --</option>
                <?php foreach($articles as $a): ?>
                    <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-semibold text-gray-700">Quantité</label>
            <input type="number" name="quantity" min="1" class="w-full p-2 border rounded" required>
        </div>

        <button type="submit" class="bg-[#22C55E] text-white px-4 py-2 rounded hover:bg-[#16A34A]">
            Enregistrer l'achat
        </button>
    </form>
</div>
</body>
</html>
