<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'prof') die('Accès refusé');

if(!isset($_GET['module_id'])) die('Module invalide');

// Vérifier que le module appartient à ce prof
$moduleStmt = $pdo->prepare("SELECT * FROM modules WHERE id=? AND prof_id=?");
$moduleStmt->execute([$_GET['module_id'], $_SESSION['user']['id']]);
$module = $moduleStmt->fetch();
if(!$module) die('Module introuvable');

// Supprimer un cours si demandé
if(isset($_GET['delete_id'])){
    $deleteStmt = $pdo->prepare("DELETE FROM cours WHERE id=? AND module_id=?");
    $deleteStmt->execute([$_GET['delete_id'], $module['id']]);
    header("Location: voir_cours.php?module_id=" . $module['id']);
    exit;
}

// Récupérer les cours de ce module
$coursStmt = $pdo->prepare("SELECT * FROM cours WHERE module_id=?");
$coursStmt->execute([$module['id']]);
$cours = $coursStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Cours du Module</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Prof Panel</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="ajouter_cours.php">➕ Ajouter Cours</a></li>
            <li><a href="mes_modules.php">📚 Mes Modules</a></li>
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">
        <header class="dashboard-header">
            <h1>Cours du Module : <?= htmlspecialchars($module['nom']) ?></h1>
        </header>

        <div class="container">
            <?php if(empty($cours)): ?>
                <p>Aucun cours disponible pour ce module.</p>
            <?php else: ?>
                <ul>
                    <?php foreach($cours as $c): ?>
                        <li>
                            <?= htmlspecialchars($c['titre']) ?> - 
                            <a href="../uploads/<?= htmlspecialchars($c['fichier']) ?>" target="_blank">Voir le fichier</a>
                            | <a href="voir_cours.php?module_id=<?= $module['id'] ?>&delete_id=<?= $c['id'] ?>" 
                                 onclick="return confirm('Voulez-vous vraiment supprimer ce cours ?');"
                                 style="color:red;">Supprimer</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            
        </div>
    </main>
</div>

</body>
</html>


