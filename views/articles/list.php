<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupération de la recherche
$search = $_GET['search'] ?? '';

// Préparer la requête avec recherche et filtrage par utilisateur
if ($search) {
    $stmt = $pdo->prepare("
        SELECT id, nom, description, prix, created_at
        FROM articles
        WHERE user_id = :uid AND (nom LIKE :search OR description LIKE :search)
        ORDER BY id DESC
    ");
    $stmt->execute([
        'uid' => $user['id'],
        'search' => "%$search%"
    ]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("
        SELECT id, nom, description, prix, created_at
        FROM articles
        WHERE user_id = :uid
        ORDER BY id DESC
    ");
    $stmt->execute(['uid' => $user['id']]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Articles - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<!-- Contenu principal -->
<div class="flex-1 p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">📄 Liste des articles</h1>
        <a href="add.php" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#5B21B6]">
            Ajouter un article
        </a>
    </div>

    <!-- Barre de recherche -->
    <form method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Rechercher un article..."
               value="<?= htmlspecialchars($search) ?>"
               class="flex-1 p-2 border rounded focus:outline-none focus:ring-2 focus:ring-[#7C3AED]">
        <button type="submit" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#5B21B6]">
            🔍 Rechercher
        </button>
    </form>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3">Nom</th>
                    <th class="p-3">Description</th>
                    <th class="p-3">Prix (FCFA)</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($articles) === 0): ?>
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Aucun article trouvé
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($articles as $a): ?>
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 font-semibold"><?= htmlspecialchars($a['nom']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($a['description'] ?? '-') ?></td>
                        <td class="p-3"><?= number_format($a['prix'], 0, ',', ' ') ?> FCFA</td>
                        <td class="p-3">
                            <a href="edit.php?id=<?= $a['id'] ?>" class="text-blue-600 hover:underline">
                                Modifier
                            </a>
                            |
                            <a href="delete.php?id=<?= $a['id'] ?>"
                               class="text-red-600 hover:underline"
                               onclick="return confirm('Voulez-vous vraiment supprimer cet article ?');">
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
