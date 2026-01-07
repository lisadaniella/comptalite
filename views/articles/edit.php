<?php
require_once '../../config/db.php';

$id = $_GET['id'];
$article = $pdo->query("SELECT * FROM articles WHERE id=$id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];

    $stmt = $pdo->prepare("UPDATE articles SET nom=?, prix=? WHERE id=?");
    $stmt->execute([$nom, $prix, $id]);

    header('Location: list.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier article</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h2 class="text-xl font-bold mb-4">✏️ Modifier article</h2>

<form method="post" class="bg-white p-4 rounded shadow w-96">
    <input name="nom" value="<?= $article['nom'] ?>" class="border p-2 w-full mb-3">
    <input name="prix" value="<?= $article['prix'] ?>" class="border p-2 w-full mb-3">

    <button class="bg-green-600 text-white px-4 py-2 rounded">Modifier</button>
</form>

</body>
</html>
