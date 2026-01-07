<?php
require_once '../../config/db.php';

$id = $_GET['id'];
$achat = $pdo->query("SELECT * FROM achats WHERE id = $id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $designation = $_POST['designation'];
    $montant = $_POST['montant'];

    $stmt = $pdo->prepare(
        "UPDATE achats SET designation=?, montant=? WHERE id=?"
    );
    $stmt->execute([$designation, $montant, $id]);

    header('Location: list.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier achat</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">

<h2 class="text-xl font-bold mb-4">✏️ Modifier achat</h2>

<form method="post" class="bg-white p-4 rounded shadow w-96">
    <input name="designation" value="<?= $achat['designation'] ?>"
           class="border p-2 w-full mb-3">

    <input name="montant" value="<?= $achat['montant'] ?>"
           class="border p-2 w-full mb-3">

    <button class="bg-green-600 text-white px-4 py-2 rounded">
        Modifier
    </button>
</form>

</body>
</html>
