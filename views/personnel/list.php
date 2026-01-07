<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../../login.php');

require_once __DIR__ . '/../../config/db.php';

$stmt = $pdo->query("SELECT * FROM employes ORDER BY id DESC");
$employes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste Employés - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Liste des employés</h2>
    <a href="add.php" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#6D28D9] mb-4 inline-block">Ajouter un employé</a>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-[#F3F0FF]">
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Nom</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Rôle</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($employes as $emp): ?>
            <tr>
                <td class="p-2 border"><?= $emp['id'] ?></td>
                <td class="p-2 border"><?= htmlspecialchars($emp['nom']) ?></td>
                <td class="p-2 border"><?= htmlspecialchars($emp['email']) ?></td>
                <td class="p-2 border"><?= $emp['role'] ?></td>
                <td class="p-2 border flex gap-2">
                    <a href="edit.php?id=<?= $emp['id'] ?>" class="text-[#4C1D95] hover:underline">Modifier</a>
                    <a href="delete.php?id=<?= $emp['id'] ?>" class="text-red-600 hover:underline">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
