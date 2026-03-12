<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'prof') die('Accès refusé');

$prof_id = $_SESSION['user']['id'];

/* Récupérer les modules du prof */
$modules = $pdo->prepare("SELECT * FROM modules WHERE prof_id=?");
$modules->execute([$prof_id]);
$modules = $modules->fetchAll();

if(isset($_POST['add'])){
    $file = $_FILES['file']['name'];
    
    // Chemin complet vers le dossier uploads
    $uploadDir = "../uploads/";
    
    // Créer le dossier s'il n'existe pas
    if(!is_dir($uploadDir)){
        mkdir($uploadDir, 0777, true);
    }

    // Déplacer le fichier
    if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $file)){
        $pdo->prepare("INSERT INTO cours(titre,fichier,module_id) VALUES(?,?,?)")
            ->execute([$_POST['titre'], $file, $_POST['module']]);
        $success = "Cours ajouté avec succès.";
    } else {
        $error = "Erreur lors du téléversement du fichier.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter Cours</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR PROF -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Prof Panel</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="ajouter_cours.php" class="active">📄 Ajouter Cours</a></li>
            <li><a href="mes_modules.php"">📚 Mes Modules</a></li>
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">

        <header class="dashboard-header">
            <h1>Ajouter un cours</h1>
            <p>Sélectionnez le module et téléversez votre fichier</p>
        </header>

        <div class="container">
            <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>

            <form method="post" enctype="multipart/form-data">
                <input name="titre" placeholder="Titre du cours" required>
                <select name="module" required>
                    <option value="">-- Choisir un module --</option>
                    <?php foreach($modules as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="file" name="file" required>
                <button name="add">Ajouter le cours</button>
            </form>
        </div>

    </main>

</div>

</body>
</html>

