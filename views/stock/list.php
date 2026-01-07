<?php
// Démarrage de la session pour accéder aux données utilisateur
session_start();

// Vérification de l'authentification :
// si aucun utilisateur n'est stocké en session,
// on redirige vers la page de connexion
if (!isset($_SESSION['user'])) {
    header('Location: ../../login.php');
    exit; // arrêt total du script pour des raisons de sécurité
}

// Inclusion du fichier de connexion à la base de données (PDO)
require_once '../../config/db.php';

// Récupération des informations de l'utilisateur connecté
$user = $_SESSION['user'];

/*
|--------------------------------------------------------------------------
| Récupération des articles avec calcul automatique du stock
|--------------------------------------------------------------------------
| Cette requête :
| - récupère les informations de base des articles
| - calcule le total des achats
| - calcule le total des ventes
| - déduit automatiquement le stock disponible
|
| Chaque paramètre `user_id` a été renommé pour éviter l'erreur PDO HY093
| due à la réutilisation du même nom de paramètre plusieurs fois.
| COALESCE permet d'éviter les valeurs NULL en les remplaçant par 0.
*/
$stmt = $pdo->prepare("
    SELECT 
        a.id,
        a.nom,
        a.description,
        a.prix,

        -- Total des quantités achetées pour cet utilisateur
        COALESCE((SELECT SUM(quantity) FROM achats WHERE article_id = a.id AND user_id = :uid1), 0) AS total_achat,

        -- Total des quantités vendues pour cet utilisateur
        COALESCE((SELECT SUM(quantity) FROM ventes WHERE article_id = a.id AND user_id = :uid2), 0) AS total_vente,

        -- Calcul automatique du stock disponible
        COALESCE((SELECT SUM(quantity) FROM achats WHERE article_id = a.id AND user_id = :uid3), 0) -
        COALESCE((SELECT SUM(quantity) FROM ventes WHERE article_id = a.id AND user_id = :uid4), 0) AS stock_disponible

    FROM articles a
    WHERE a.user_id = :uid5
    ORDER BY a.nom ASC
");

// On exécute la requête en liant l'ID de l'utilisateur pour chaque paramètre
$stmt->execute([
    'uid1' => $user['id'],
    'uid2' => $user['id'],
    'uid3' => $user['id'],
    'uid4' => $user['id'],
    'uid5' => $user['id']
]);

// Résultat sous forme de tableau associatif
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Stock des articles - ComptaLite</title>

    <!-- Import de Tailwind CSS pour le design -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F8F5FF] flex min-h-screen">

    <!-- Inclusion de la sidebar (menu de navigation) -->
    <?php include '../partials/sidebar.php'; ?>

    <!-- Contenu principal de la page -->
    <div class="flex-1 p-8">

        <!-- En-tête de la page -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                📦 Liste du stock
            </h2>

            <!-- Affichage de l'utilisateur connecté -->
            <div class="flex items-center gap-2 bg-[#F3F0FF] px-3 py-2 rounded">
                <span>👤</span>
                <!-- htmlspecialchars protège contre les failles XSS -->
                <span><?= htmlspecialchars($user['nom']) ?></span>
            </div>
        </div>

        <!-- Tableau des articles -->
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">

                <!-- En-tête du tableau -->
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border">Nom</th>
                        <th class="p-3 border">Description</th>
                        <th class="p-3 border">Prix (FCFA)</th>
                        <th class="p-3 border">Total Achats</th>
                        <th class="p-3 border">Total Ventes</th>
                        <th class="p-3 border">Stock Disponible</th>
                        <th class="p-3 border">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Message affiché si aucun article n'existe -->
                    <?php if(count($articles) === 0): ?>
                        <tr>
                            <td colspan="7" class="p-4 text-center text-gray-500">
                                Aucun article enregistré
                            </td>
                        </tr>
                    <?php endif; ?>

                    <!-- Boucle d'affichage des articles -->
                    <?php foreach($articles as $a): ?>
                        <tr class="border-t hover:bg-gray-50">

                            <!-- Nom de l'article -->
                            <td class="p-3 font-semibold">
                                <?= htmlspecialchars($a['nom']) ?>
                            </td>

                            <!-- Description (ou tiret si vide) -->
                            <td class="p-3">
                                <?= htmlspecialchars($a['description'] ?? '-') ?>
                            </td>

                            <!-- Prix formaté en FCFA -->
                            <td class="p-3">
                                <?= number_format($a['prix'], 0, ',', ' ') ?> FCFA
                            </td>

                            <!-- Quantité totale achetée -->
                            <td class="p-3">
                                <?= (int)$a['total_achat'] ?>
                            </td>

                            <!-- Quantité totale vendue -->
                            <td class="p-3">
                                <?= (int)$a['total_vente'] ?>
                            </td>

                            <!-- Stock disponible avec code couleur -->
                            <td class="p-3">
                                <?php if($a['stock_disponible'] > 0): ?>
                                    <span class="text-green-600 font-semibold">
                                        <?= (int)$a['stock_disponible'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-red-600 font-semibold">
                                        0
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions possibles sur l'article -->
                            <td class="p-3">
                                <!-- Lien de modification -->
                                <!-- <a href="edit.php?id=<?= $a['id'] ?>" 
                                   class="text-blue-600 hover:underline">
                                   Modifier
                                </a> -->
                                |
                                <!-- Lien de suppression avec confirmation -->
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
