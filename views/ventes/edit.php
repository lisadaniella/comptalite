<?php
require_once '../../config/db.php';

$id = $_GET['id'];
$vente = $pdo->query("SELECT * FROM ventes WHERE id=$id")->fetch();

if ($_POST) {
    $pdo->prepare(
        "UPDATE ventes SET article=?, quantite=?, total=? WHERE id=?"
    )->execute([$_POST['article'], $_POST['quantite'], $_POST['total'], $id]);

    header('Location: list.php');
}
?>

<form method="post" class="p-6 bg-white w-96 shadow rounded">
    <input name="article" value="<?= $vente['article'] ?>" class="border p-2 w-full mb-3">
    <input name="quantite" value="<?= $vente['quantite'] ?>" class="border p-2 w-full mb-3">
    <input name="total" value="<?= $vente['total'] ?>" class="border p-2 w-full mb-3">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Modifier</button>
</form>
