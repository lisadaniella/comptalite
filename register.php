<?php
session_start();
require_once __DIR__ . '/config/db.php';

$message = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($nom) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = 'Tous les champs sont obligatoires.';
    } elseif ($password !== $confirm_password) {
        $message = 'Les mots de passe ne correspondent pas.';
    } else {
        // Vérifie si l'utilisateur existe déjà
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $userExist = $stmt->fetch();

        if ($userExist) {
            $message = 'Cet email est déjà utilisé.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password) VALUES (:nom, :email, :password)");
            $stmt->execute(['nom' => $nom, 'email' => $email, 'password' => $hashedPassword]);

            // Connexion automatique
            $_SESSION['user'] = ['id' => $pdo->lastInsertId(), 'nom' => $nom, 'email' => $email];
            $success = 'Inscription réussie ! Redirection vers le dashboard...';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un compte - ComptaLite</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="bg-white p-8 rounded-2xl shadow-xl w-96">
    <h1 class="text-3xl font-bold mb-6 text-center text-purple-600">Créer un compte</h1>

    <?php if ($message): ?>
        <p class="text-center text-red-500 mb-4"><?= $message ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="text-center text-green-600 mb-4"><?= $success ?></p>
        <script>
            setTimeout(() => {
                window.location.href = 'views/dashboard/index.php';
            }, 1500);
        </script>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-4">
            <label class="block mb-1 text-purple-600 font-semibold" for="nom">Nom</label>
            <input type="text" name="nom" id="nom" required placeholder="Votre nom"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-purple-600 font-semibold" for="email">Email</label>
            <input type="email" name="email" id="email" required placeholder="exemple@email.com"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">
        </div>

        <div class="mb-4 relative">
            <label class="block mb-1 text-purple-600 font-semibold" for="password">Mot de passe</label>
            <input type="password" name="password" id="password" required placeholder="Mot de passe"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 pr-10">
            <span onclick="togglePassword('password')" class="absolute right-3 top-9 cursor-pointer text-purple-600">👁️</span>
        </div>

        <div class="mb-6 relative">
            <label class="block mb-1 text-purple-600 font-semibold" for="confirm_password">Confirmer le mot de passe</label>
            <input type="password" name="confirm_password" id="confirm_password" required placeholder="Confirmez le mot de passe"
                   class="w-full border border-purple-300 px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 pr-10">
            <span onclick="togglePassword('confirm_password')" class="absolute right-3 top-9 cursor-pointer text-purple-600">👁️</span>
        </div>

        <button type="submit"
                class="w-full bg-purple-600 text-white py-2 rounded-lg font-bold hover:bg-purple-700 transition duration-300">
            S'inscrire
        </button>
    </form>

    <p class="text-center mt-4 text-purple-600">Vous avez déjà un compte ? <a href="login.php" class="underline font-semibold">Se connecter</a></p>
</div>

<script>
    function togglePassword(id) {
        const field = document.getElementById(id);
        field.type = field.type === 'password' ? 'text' : 'password';
    }
</script>
</body>
</html>
