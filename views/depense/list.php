<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user'];

// Récupération des dépenses de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT * FROM depenses WHERE user_id = :uid ORDER BY id DESC");
$stmt->execute(['uid' => $user['id']]);
$depenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dépenses - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<!-- Main content -->
<div class="flex-1 p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">⏱ Dépenses</h2>
        <a href="add.php" class="bg-[#EC4899] text-white px-4 py-2 rounded hover:bg-[#D9267E]"> Ajouter une dépense</a>
    </div>

    <!-- Tableau des dépenses -->
    <div class="bg-white p-6 rounded-lg shadow">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#F3F0FF]">
                    <th class="p-2 border">Description</th>
                    <th class="p-2 border">Montant</th>
                    <th class="p-2 border">Date</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($depenses) === 0): ?>
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500">
                            Aucune dépense enregistrée
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($depenses as $depense): ?>
                <tr>
                    <td class="p-2 border"><?= htmlspecialchars($depense['description'] ?? '') ?></td>
                    <td class="p-2 border"><?= number_format($depense['montant'], 0, ',', ' ') ?> FCFA</td>
                    <td class="p-2 border"><?= date('d/m/Y', strtotime($depense['date_depense'])) ?></td>
                    <td class="p-2 border flex gap-2">
                        <a href="edit.php?id=<?= $depense['id'] ?>" class="bg-yellow-400 px-2 py-1 rounded hover:bg-yellow-500 text-white">Modifier</a>
                        <a href="delete.php?id=<?= $depense['id'] ?>" class="bg-red-600 px-2 py-1 rounded hover:bg-red-700 text-white" onclick="return confirm('Voulez-vous vraiment supprimer cette dépense ?')">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
