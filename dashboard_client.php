<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client'){
    header("Location: login.php");
    exit;
}

$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Client</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}
body{
    margin:0;
    background:#f4f6f8;
}

/* ===== HEADER ===== */
header{
    background:#0d6efd;
    color:white;
    padding:15px 20px;
}
.header-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}
header h1{
    margin:0;
    font-size:22px;
}
.user{
    font-size:15px;
}

/* ===== NAV ===== */
nav{
    background:#084298;
}
.nav-container{
    max-width:1200px;
    margin:auto;
    display:flex;
    gap:20px;
    padding:10px 20px;
    flex-wrap:wrap;
}
nav a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{
    text-decoration:underline;
}

/* ===== CONTENT ===== */
.container{
    max-width:1200px;
    margin:30px auto;
    padding:0 20px;
}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
    gap:20px;
}
.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
    text-align:center;
}
.card h3{
    margin-top:0;
    color:#0d6efd;
}
.card p{
    color:#555;
}
.card a{
    display:inline-block;
    margin-top:15px;
    padding:10px 22px;
    background:#0d6efd;
    color:white;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
}
.card a:hover{
    background:#084298;
}

/* ===== FOOTER ===== */
footer{
    background:#222;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:60px;
}

/* ===== RESPONSIVE ===== */
@media (max-width:768px){
    header h1{
        font-size:18px;
    }
    .nav-container{
        justify-content:center;
    }
}
</style>
</head>

<body>

<header>
    <div class="header-container">
        <h1>Dashboard Client</h1>
        <div class="user">
            👤 <?= htmlspecialchars($prenom.' '.$nom) ?> |
            <a href="logout.php" style="color:white;">Déconnexion</a>
        </div>
    </div>
</header>

<nav>
    <div class="nav-container">
        
        <a href="buss.php">Bus disponibles</a>
        <a href="mes_reservations.php">Mes réservations</a>
        <a href="contact.php">Contact</a>
    </div>
</nav>

<div class="container">
    <h2>Bienvenue <?= htmlspecialchars($prenom) ?> 👋</h2>

    <div class="cards">

        <div class="card">
            <h3>🚌 Bus disponibles</h3>
            <p>Consultez tous les bus et leurs destinations.</p>
            <a href="buss.php">Voir les bus</a>
        </div>

        <div class="card">
            <h3>🎟️ Mes réservations</h3>
            <p>Voir l’historique de vos réservations.</p>
            <a href="mes_reservations.php">Mes réservations</a>
        </div>

        <div class="card">
            <h3>📩 Contact</h3>
            <p>Besoin d’aide ? Contactez notre agence.</p>
            <a href="contact.php">Nous contacter</a>
        </div>

    </div>
</div>

<footer>
    © 2026 BURAGANE — Tous droits réservés
</footer>

</body>
</html>
