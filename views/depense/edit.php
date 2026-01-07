<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../../login.php');
$user = $_SESSION['user'];
require_once '../../config/db.php';

$id = $_GET['id'] ?? null;
if(!$id) header('Location: list.php');

// Récupérer la dépense
$stmt = $pdo->prepare("SELECT * FROM depenses WHERE id = ?");
$stmt->execute([$id]);
$depense = $stmt->fetch(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';
    $montant = $_POST['montant'] ?? 0;

    $stmt = $pdo->prepare("UPDATE depenses SET description = ?, montant = ? WHERE id = ?");
    $stmt->execute([$description, $montant, $id]);

    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier dépense - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<!-- Main content -->
<div class="flex-1 p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Modifier une dépense</h2>
        <div class="flex items-center gap-2 bg-[#F3F0FF] px-3 py-2 rounded">
            <span>👤</span>
            <span><?= htmlspecialchars(is_array($user) ? $user['nom'] : $user) ?></span>

        </div>
    </div>

    <!-- Formulaire -->
    <div class="bg-white p-6 rounded-lg shadow max-w-md">
        <form method="POST" class="flex flex-col gap-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Description</label>
                <input type="text" name="description" value="<?= htmlspecialchars($depense['description'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#7C3AED]">
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Montant (FCFA)</label>
                <input type="number" name="montant" value="<?= htmlspecialchars($depense['montant'] ?? '') ?>" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
            </div>
            <button type="submit" class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500">Modifier</button>
        </form>
    </div>
</div>

</body>
</html>
