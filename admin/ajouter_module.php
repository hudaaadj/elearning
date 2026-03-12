<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'admin') die('Accès refusé');

$profs = $pdo->query("SELECT * FROM users WHERE role='prof'")->fetchAll();

if(isset($_POST['add'])){
    $pdo->prepare("INSERT INTO modules(nom,prof_id) VALUES(?,?)")
        ->execute([$_POST['nom'], $_POST['prof']]);
    $success = "Module ajouté avec succès.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Module</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="ajouter_user.php">👤 Ajouter Utilisateur</a></li>
            <li><a href="ajouter_module.php" class="active">📚 Ajouter Module</a></li>
            <li><a href="affecter.php">🔗 Affecter Étudiant</a></li>
            

            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">

        <header class="dashboard-header">
            <h1>Ajouter un module</h1>
            <p>Associer un module à un professeur</p>
        </header>

        <div class="container">
            <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

            <form method="post">
                <input name="nom" placeholder="Nom du module" required>

                <select name="prof" required>
                    <option value="">-- Choisir un professeur --</option>
                    <?php
                    foreach($profs as $p){
                        echo "<option value='{$p['id']}'>{$p['nom']}</option>";
                    }
                    ?>
                </select>

                <button name="add">Ajouter le module</button>
            </form>
        </div>

    </main>

</div>

</body>
</html>
