<?php
require_once '../../config/db.php';

$id = $_GET['id'];
$stock = $pdo->query("SELECT * FROM stock WHERE id = $id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $article = $_POST['article'];
    $quantite = $_POST['quantite'];

    $stmt = $pdo->prepare(
        "UPDATE stock SET article=?, quantite=? WHERE id=?"
    );
    $stmt->execute([$article, $quantite, $id]);

    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier stock</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h2 class="text-xl font-bold mb-4">✏️ Modifier stock</h2>

<form method="post" class="bg-white p-4 rounded shadow w-96">
    <input name="article" value="<?= $stock['article'] ?>"
           class="border p-2 w-full mb-3">

    <input name="quantite" value="<?= $stock['quantite'] ?>"
           class="border p-2 w-full mb-3">

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Modifier
    </button>
</form>

</body>
</html>
