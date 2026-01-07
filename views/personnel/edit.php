<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: ../../login.php');

require_once __DIR__ . '/../../config/db.php';


if(!isset($_GET['id'])) { header('Location: list.php'); exit; }
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM employes WHERE id=?");
$stmt->execute([$id]);
$employe = $stmt->fetch(PDO::FETCH_ASSOC);

$message = '';
if(isset($_POST['submit'])){
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    if(!empty($_POST['password'])){
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE employes SET nom=?, email=?, role=?, password=? WHERE id=?");
        $stmt->execute([$nom,$email,$role,$password,$id]);
    } else {
        $stmt = $pdo->prepare("UPDATE employes SET nom=?, email=?, role=? WHERE id=?");
        $stmt->execute([$nom,$email,$role,$id]);
    }
    $message = "Employé modifié avec succès !";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier Employé - ComptaLite</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F8F5FF] p-8">

<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Modifier un employé</h2>
    <?php if($message) echo "<p class='mb-4 text-green-600'>$message</p>"; ?>
    <form method="POST" class="flex flex-col gap-4">
        <input type="text" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>" required class="p-2 border rounded">
        <input type="email" name="email" value="<?= htmlspecialchars($employe['email']) ?>" required class="p-2 border rounded">
        <select name="role" required class="p-2 border rounded">
            <option value="Vente" <?= $employe['role']=='Vente'?'selected':'' ?>>Vente</option>
            <option value="Stock" <?= $employe['role']=='Stock'?'selected':'' ?>>Stock</option>
            <option value="Admin" <?= $employe['role']=='Admin'?'selected':'' ?>>Admin</option>
        </select>
        <input type="password" name="password" placeholder="Laissez vide pour garder l'ancien mot de passe" class="p-2 border rounded">
        <button type="submit" name="submit" class="bg-[#7C3AED] text-white px-4 py-2 rounded hover:bg-[#6D28D9]">Modifier</button>
    </form>
    <a href="list.php" class="text-[#4C1D95] mt-4 inline-block">← Retour à la liste</a>
</div>

</body>
</html>
