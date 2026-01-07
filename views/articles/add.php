<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../../config/db.php';
$user = $_SESSION['user']; // Utilisateur connecté

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;

    // Insertion dans la table articles avec liaison à l'utilisateur
    $stmt = $pdo->prepare("
        INSERT INTO articles (nom, description, prix, created_at, user_id) 
        VALUES (:nom, :description, :prix, NOW(), :user_id)
    ");
    $stmt->execute([
        'nom' => $nom,
        'description' => $description,
        'prix' => $prix,
        'user_id' => $user['id'] // ← ici on lie l'article à l'utilisateur connecté
    ]);

    // Redirection vers la liste des articles
    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un article - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F8F5FF] flex min-h-screen">

    <!-- Sidebar -->
    <?php include '../partials/sidebar.php'; ?>

    <!-- Contenu principal -->
    <div class="flex-1 p-6">

        <h2 class="text-2xl font-bold text-gray-800 mb-6"> Ajouter un article</h2>

        <div class="bg-white p-6 rounded-lg shadow max-w-md">
            <form method="POST" class="flex flex-col gap-4">

                <!-- Nom -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Nom</label>
                    <input type="text" name="nom" placeholder="Ex : Jus d’orange"
                           required
                           class="w-full border border-gray-300 rounded px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-[#7C3AED]">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Description</label>
                    <textarea name="description" placeholder="Ex : Jus naturel pressé" rows="3"
                              class="w-full border border-gray-300 rounded px-3 py-2
                                     focus:outline-none focus:ring-2 focus:ring-[#7C3AED]"></textarea>
                </div>

                <!-- Prix -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-1">Prix (FCFA)</label>
                    <input type="number" name="prix" placeholder="Ex : 1500"
                           required
                           class="w-full border border-gray-300 rounded px-3 py-2
                                  focus:outline-none focus:ring-2 focus:ring-[#7C3AED]">
                </div>

                <!-- Bouton -->
                <button type="submit"
                        class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#5B21B6] transition">
                    Enregistrer
                </button>

            </form>
        </div>

    </div>

</body>
</html>
