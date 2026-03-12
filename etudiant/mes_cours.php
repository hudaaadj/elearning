<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'etudiant') die('Accès refusé');

if(!isset($_GET['module_id'])) die('Module invalide');

// Vérifier que l'étudiant est inscrit à ce module
$moduleStmt = $pdo->prepare("
    SELECT modules.nom AS module_nom, users.nom AS prof_nom
    FROM modules
    JOIN users ON modules.prof_id = users.id
    JOIN inscriptions ON modules.id = inscriptions.module_id
    WHERE modules.id = ? AND inscriptions.etudiant_id = ?
");
$moduleStmt->execute([$_GET['module_id'], $_SESSION['user']['id']]);
$module = $moduleStmt->fetch();
if(!$module) die('Module introuvable');

// Récupérer les cours de ce module
$coursStmt = $pdo->prepare("SELECT * FROM cours WHERE module_id=?");
$coursStmt->execute([$_GET['module_id']]);
$cours = $coursStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Cours du Module</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* Navbar */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background: linear-gradient(90deg,#6c63ff,#2575fc);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.navbar .logo { color: #fff; font-size: 24px; font-weight: 700; letter-spacing: 1px; }
.navbar ul { list-style: none; display: flex; }
.navbar ul li { margin-left: 30px; }
.navbar ul li a { color: #fff; text-decoration: none; font-weight: 600; transition: 0.3s; }
.navbar ul li a:hover { color: #ffd700; }

/* Container principal */
.dashboard-content {
    max-width: 1000px;
    margin: 50px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Header */
.dashboard-header h1 {
    color: #6c63ff;
    margin-bottom: 8px;
}
.dashboard-header p {
    color: #555;
    margin-bottom: 20px;
    font-size: 16px;
}

/* Tableau des cours */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
table th, table td {
    padding: 15px 20px;
    text-align: left;
}
table th {
    background-color: #6c63ff;
    color: #fff;
   
}
table tr {
    border-bottom: 1px solid #eee;
    transition: background 0.3s;
}
table tr:hover {
    background-color: #f0f2ff;
    cursor: pointer;
}
table a {
    color: #2575fc;
    font-weight: 600;
    text-decoration: none;
}
table a:hover { text-decoration: underline; }

/* Bouton retour */
.back-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 25px;
    background: #6c63ff;
    color: #fff;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}
.back-btn:hover {
    background: #2575fc;
}

/* Responsive */
@media(max-width:768px){
    .dashboard-content {
        padding: 20px;
        margin: 20px;
    }
    table th, table td { padding: 12px; font-size: 14px; }
    .navbar { flex-direction: column; padding: 15px; }
    .navbar ul { flex-direction: column; margin-top: 10px; }
    .navbar ul li { margin: 10px 0; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo">E-Learning</div>
    <ul>
        <li><a href="dashboard.php">Accueil</a></li>
        <li><a href="mes_modules.php" class="active">Mes Modules</a></li>
        <li><a href="../auth/logout.php">Se déconnecter</a></li>
    </ul>
</nav>

<!-- Contenu -->
<div class="dashboard-content">
    <div class="dashboard-header">
        <h1><?= htmlspecialchars($module['module_nom']) ?></h1>
        <p>Professeur : <?= htmlspecialchars($module['prof_nom']) ?></p>
    </div>

    <?php if(empty($cours)): ?>
        <p style="text-align:center;">Aucun cours disponible pour ce module.</p>
    <?php else: ?>
        <table>
            <tr>
                <th>#</th>
                <th>Titre du cours</th>
                <th>Fichier</th>
            </tr>
            <?php foreach($cours as $index => $c): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($c['titre']) ?></td>
                <td><a href="../uploads/<?= htmlspecialchars($c['fichier']) ?>" target="_blank">Voir le fichier</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <a href="mes_modules.php" class="back-btn">← Retour aux modules</a>
</div>

</body>
</html>
