<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../../login.php');
require_once '../../config/db.php';
$user = $_SESSION['user']; // Utilisateur connecté

$error = '';

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = $_POST['description'] ?? '';
    $montant = $_POST['montant'] ?? 0;

    if(!empty($description) && !empty($montant)) {
        // Insertion avec liaison à l'utilisateur
        $stmt = $pdo->prepare("
            INSERT INTO depenses (description, montant, date_depense, user_id) 
            VALUES (:description, :montant, NOW(), :user_id)
        ");
        $stmt->execute([
            'description' => $description,
            'montant'     => $montant,
            'user_id'     => $user['id'] // ← ici on lie la dépense à l'utilisateur connecté
        ]);

        header('Location: list.php');
        exit;
    } else {
        $error = "Tous les champs sont requis !";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter une dépense - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] flex min-h-screen">

<!-- Sidebar -->
<?php include '../partials/sidebar.php'; ?>

<!-- Formulaire principal -->
<div class="flex-1 p-8 flex justify-center items-start">
    <div class="bg-white p-6 rounded-lg shadow w-full max-w-md">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">Ajouter une dépense</h2>

        <?php if(!empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="flex flex-col gap-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Nom / Description de la dépense</label>
                <input type="text" name="description" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#7C3AED]">
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-1">Montant (FCFA)</label>
                <input type="number" name="montant" required
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#EC4899]">
            </div>
            <button type="submit" class="bg-[#EC4899] text-white px-4 py-2 rounded hover:bg-[#D9267E]">
                Ajouter
            </button>
        </form>
    </div>
</div>

</body>
</html>
