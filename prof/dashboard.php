<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'prof') die('Accès refusé');

$prof_id = $_SESSION['user']['id'];

/* Récupérer les modules du prof */
$modules = $pdo->prepare("SELECT * FROM modules WHERE prof_id=?");
$modules->execute([$prof_id]);
$modules = $modules->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Professeur</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR PROF -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Prof Panel</h2>
        <ul>
            <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
            <li><a href="ajouter_cours.php">📄 Ajouter Cours</a></li>
            <li><a href="mes_modules.php"">📚 Mes Modules</a></li>
            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">

        <header class="dashboard-header">
            <h1>Bienvenue <?= htmlspecialchars($_SESSION['user']['nom']) ?> 👋</h1>
            <p>Voici vos modules et vos étudiants</p>
        </header>

        <!-- MODULES -->
        <section class="modules-section">

            <?php if(empty($modules)): ?>
                <p>Aucun module ne vous a encore été affecté.</p>
            <?php endif; ?>

            <?php foreach($modules as $m): ?>

                <div class="module-card">
                    <h3>📘 <?= htmlspecialchars($m['nom']) ?></h3>

                    <h4>Étudiants inscrits :</h4>

                    <ul class="student-list">
                        <?php
                        $students = $pdo->prepare("
                            SELECT users.nom
                            FROM users
                            JOIN inscriptions 
                                ON users.id = inscriptions.etudiant_id
                            WHERE inscriptions.module_id=?
                        ");
                        $students->execute([$m['id']]);
                        $etudiants = $students->fetchAll();

                        if(empty($etudiants)){
                            echo "<li>Aucun étudiant inscrit</li>";
                        } else {
                            foreach($etudiants as $e){
                                echo "<li>🎓 ".htmlspecialchars($e['nom'])."</li>";
                            }
                        }
                        ?>
                    </ul>

                </div>

            <?php endforeach; ?>

        </section>

    </main>

</div>

</body>
</html>

