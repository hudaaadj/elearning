<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'etudiant') die('Accès refusé');

// Récupérer les modules et les professeurs
$modulesStmt = $pdo->prepare("
    SELECT modules.id AS module_id, modules.nom AS module_nom, users.nom AS prof_nom
    FROM modules
    JOIN users ON modules.prof_id = users.id
    JOIN inscriptions ON modules.id = inscriptions.module_id
    WHERE inscriptions.etudiant_id = ?
");
$modulesStmt->execute([$_SESSION['user']['id']]);
$modules = $modulesStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes Modules</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* NAVBAR */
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

/* TABLEAU */
.container-table {
    max-width: 1000px;
    margin: 50px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
h2 { color: #6c63ff; margin-bottom: 25px; text-align: center; }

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
table tr:hover { background-color: #f0f2ff; }
table a {
    color: #2575fc;
    font-weight: 600;
    text-decoration: none;
}
table a:hover { text-decoration: underline; }
@media (max-width: 768px) {
    .navbar { flex-direction: column; padding: 15px; }
    .navbar ul { flex-direction: column; margin-top: 10px; }
    .navbar ul li { margin: 10px 0; }
    .container-table { margin: 30px 15px; padding: 20px; }
    table th, table td { padding: 12px; font-size: 14px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">E-Learning</div>
    <ul>
        <li><a href="dashboard.php">Accueil</a></li>
        <li><a href="mes_modules.php" class="active">Mes Modules</a></li>
        <li><a href="../auth/logout.php">Déconnexion</a></li>
    </ul>
</nav>

<!-- Contenu -->
<div class="container-table">
<h2>Mes Modules</h2>

<?php if(empty($modules)): ?>
    <p style="text-align:center;">Vous n'êtes inscrit à aucun module.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nom du Module</th>
            <th>Professeur</th>
        </tr>
        <?php foreach($modules as $m): ?>
        <tr>
            <td><a href="mes_cours.php?module_id=<?= $m['module_id'] ?>"><?= htmlspecialchars($m['module_nom']) ?></a></td>
            <td><?= htmlspecialchars($m['prof_nom']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</div>

</body>
</html>

