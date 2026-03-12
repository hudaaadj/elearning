<?php 
include '../config/db.php';
if($_SESSION['user']['role'] != 'admin') die('Accès refusé');

$etudiants = $pdo->query("SELECT * FROM users WHERE role='etudiant'")->fetchAll();
$modules   = $pdo->query("SELECT * FROM modules")->fetchAll();

if(isset($_POST['ok'])){
    $pdo->prepare(
        "INSERT INTO inscriptions(etudiant_id,module_id) VALUES(?,?)"
    )->execute([
        $_POST['etudiant'],
        $_POST['module']
    ]);
    $success = "Étudiant affecté au module avec succès.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Affecter Étudiant</title>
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
            <li><a href="ajouter_module.php">📚 Ajouter Module</a></li>
            <li><a href="affecter.php" class="active">🔗 Affecter Étudiant</a></li>
            
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">

        <header class="dashboard-header">
            <h1>Affecter un étudiant</h1>
            <p>Inscrire un étudiant dans un module</p>
        </header>

        <div class="container">

            <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

            <form method="post">

                <select name="etudiant" required>
                    <option value="">-- Choisir un étudiant --</option>
                    <?php
                    foreach($etudiants as $e){
                        echo "<option value='{$e['id']}'>{$e['nom']}</option>";
                    }
                    ?>
                </select>

                <select name="module" required>
                    <option value="">-- Choisir un module --</option>
                    <?php
                    foreach($modules as $m){
                        echo "<option value='{$m['id']}'>{$m['nom']}</option>";
                    }
                    ?>
                </select>

                <button name="ok">Affecter</button>

            </form>

        </div>

    </main>

</div>

</body>
</html>

