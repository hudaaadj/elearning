<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'admin') die('Accès refusé');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="sidebar-logo">Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
            <li><a href="ajouter_user.php">👤 Ajouter Utilisateur</a></li>
            <li><a href="ajouter_module.php">📚 Ajouter Module</a></li>
            <li><a href="affecter.php">🔗 Affecter Étudiant</a></li>
            

            <li class="logout"><a href="../auth/logout.php">🚪 Déconnexion</a></li>
        </ul>
    </aside>

    <!-- CONTENU -->
    <main class="dashboard-content">
        <header class="dashboard-header">
            <h1>Bienvenue, <?php echo $_SESSION['user']['nom']; ?> 👋</h1>
            <p>Tableau de bord administrateur</p>
        </header>

        <section class="cards">
            <div class="card">
                <h3>Utilisateurs</h3>
                <p>Gérer les professeurs et étudiants</p>
            </div>

            <div class="card">
                <h3>Modules</h3>
                <p>Ajouter et organiser les modules</p>
            </div>

            <div class="card">
                <h3>Affectations</h3>
                <p>Lier étudiants et modules</p>
            </div>
        </section>
    </main>

</div>

</body>
</html>

