<?php
include '../config/db.php';
if($_SESSION['user']['role'] != 'etudiant') die('Accès refusé');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Accueil Étudiant</title>
<link rel="stylesheet" href="../assets/style.css">
<style>
/* RESET RAPIDE */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

/* NAVBAR */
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

/* HERO */
.hero {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 80px 50px;
    background: linear-gradient(to right, #f0f2f5, #e0e5ff);
    min-height: calc(100vh - 70px);
}
.hero-text { max-width: 55%; }
.hero-text h1 {
    font-size: 48px;
    color: #6c63ff;
    margin-bottom: 20px;
    line-height: 1.2;
}
.hero-text p {
    font-size: 20px;
    color: #555;
    margin-bottom: 30px;
}
.hero-text .btn {
    display: inline-block;
    padding: 12px 30px;
    background: #6c63ff;
    color: #fff;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}
.hero-text .btn:hover { background: #2575fc; }

/* HERO IMAGE */
.hero-image img {
    max-width: 400px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

/* SECTIONS SUPPLEMENTAIRES (ex: infos, annonces, etc) */
.section-cards {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(300px,1fr));
    gap: 25px;
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}
.card {
    background: #fff;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}
.card h3 { color: #6c63ff; margin-bottom: 15px; }
.card p { color: #555; line-height: 1.6; }

/* FOOTER */
footer {
    text-align: center;
    padding: 20px;
    background: #6c63ff;
    color: #fff;
    font-weight: 500;
}

/* RESPONSIVE */
@media(max-width: 900px){
    .hero { flex-direction: column; text-align: center; }
    .hero-image { margin-top: 30px; }
    .hero-text h1 { font-size: 36px; }
    .hero-text p { font-size: 18px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">E-Learning</div>
    <ul>
        <li><a href="dashboard.php">Accueil</a></li>
        <li><a href="mes_modules.php">Mes Modules</a></li>
        <li><a href="../auth/logout.php">Déconnexion</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Bonjour, <?= htmlspecialchars($_SESSION['user']['nom']) ?> !</h1>
        <p>Bienvenue sur votre espace étudiant. Accédez rapidement à vos modules et découvrez les cours disponibles.</p>
        <a href="mes_modules.php" class="btn">Voir Mes Modules</a>
    </div>
    <div class="hero-image">
        <img src="../assets/images/Learning-bro.svg" alt="E-Learning illustration">
    </div>
</section>

<!-- OPTIONNEL: sections d'info -->
<section class="section-cards">
    <div class="card">
        <h3>Rappel</h3>
        <p>Consultez régulièrement vos cours pour ne rien manquer et suivre votre progression.</p>
    </div>
    <div class="card">
        <h3>Support</h3>
        <p>En cas de problème, contactez l'administration via l'espace support disponible sur la plateforme.</p>
    </div>
    <div class="card">
        <h3>Prochain cours</h3>
        <p>Vérifiez le calendrier des modules pour connaître vos prochains cours et devoirs.</p>
    </div>
</section>

<footer>
    &copy; <?= date('Y') ?> E-Learning. Tous droits réservés.
</footer>

</body>
</html>



