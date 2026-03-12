<?php
include '../config/db.php';

if(isset($_POST['login'])){
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if($user && $_POST['password'] === $user['password']){
        $_SESSION['user'] = $user;
        header('Location: ../'.$user['role'].'/dashboard.php');
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">E-Learning</div>
    <ul>
        <li><a href="../index.php">Accueil</a></li>
    </ul>
</nav>

<!-- LOGIN SECTION -->
<section class="login-section">

    <!-- FORMULAIRE À GAUCHE -->
    <div class="login-form">
        <h2>Connexion</h2>

        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="post">
            <input name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button name="login">Se connecter</button>
        </form>
    </div>

    <!-- IMAGE À DROITE -->
    <div class="login-image">
        <!-- CHANGE L'IMAGE ICI -->
        <img src="../assets/images/college project-bro.svg" alt="Login">
    </div>

</section>

</body>
</html>
