<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'admin') die('Accès refusé');

if(isset($_POST['add'])){
    // mot de passe en clair (pour test uniquement)
    $pass = $_POST['password'];  
    $stmt = $pdo->prepare(
        "INSERT INTO users(nom,email,password,role) VALUES(?,?,?,?)"
    );
    $stmt->execute([
        $_POST['nom'],
        $_POST['email'],
        $pass,
        $_POST['role']
    ]);
    $success = "Utilisateur ajouté avec succès.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Utilisateur</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR (IDENTIQUE AU DASHBOARD) -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="ajouter_user.php" class="active">👤 Ajouter Utilisateur</a></li>
            <li><a href="ajouter_module.php">📚 Ajouter Module</a></li>
            <li><a href="affecter.php">🔗 Affecter Étudiant</a></li>
            
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">

        <header class="dashboard-header">
            <h1>Ajouter un utilisateur</h1>
            <p>Créer un compte professeur ou étudiant</p>
        </header>

        <div class="container">
            <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

            <form method="post">
                <input name="nom" placeholder="Nom complet" required>
                <input name="email" type="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mot de passe" required>

                <select name="role" required>
                    <option value="">-- Choisir le rôle --</option>
                    <option value="prof">Professeur</option>
                    <option value="etudiant">Étudiant</option>
                </select>

                <button name="add">Ajouter l'utilisateur</button>
            </form>
        </div>

    </main>

</div>

</body>
</html>
