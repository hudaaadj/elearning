<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'prof') die('Accès refusé');

// Récupérer les modules de ce prof
$modules = $pdo->prepare("SELECT * FROM modules WHERE prof_id=?");
$modules->execute([$_SESSION['user']['id']]);
$modules = $modules->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes Modules</title>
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
            <li><a href="mes_modules.php" class="active">📚 Mes Modules</a></li>
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">
        <header class="dashboard-header">
            <h1>Mes Modules</h1>
            <p>Cliquez sur un module pour voir ses cours</p>
        </header>

        <div class="container">
            <ul>
                <?php foreach($modules as $m): ?>
                    <li>
                        <a href="voir_cours.php?module_id=<?= $m['id'] ?>">
                            <?= htmlspecialchars($m['nom']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>
</div>

</body>
</html>
