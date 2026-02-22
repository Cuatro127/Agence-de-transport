<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Agence de Transport BURAGANE</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}
body{
    margin:0;
    background:#f4f6f8;
    color:#333;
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

/* ===== NAV ===== */
nav{
    display:flex;
    gap:20px;
}
nav a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}
nav a:hover{
    text-decoration:underline;
}

/* ===== HERO ===== */
.hero{
    background:white;
    padding:80px 20px;
}
.hero-content{
    max-width:900px;
    margin:auto;
    text-align:center;
}
.hero h2{
    font-size:36px;
    margin-bottom:15px;
}
.hero p{
    font-size:18px;
    line-height:1.6;
    color:#555;
}
.btn{
    display:inline-block;
    margin-top:30px;
    padding:14px 30px;
    background:#0d6efd;
    color:white;
    text-decoration:none;
    border-radius:30px;
    font-weight:bold;
}
.btn:hover{
    background:#084298;
}

/* ===== FOOTER ===== */
footer{
    background:#222;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:60px;
}

/* ===== RESPONSIVE ===== */
@media (max-width:768px){
    header h1{
        font-size:18px;
    }
    nav{
        width:100%;
        justify-content:center;
        margin-top:10px;
        flex-wrap:wrap;
    }
    .hero h2{
        font-size:26px;
    }
    .hero p{
        font-size:16px;
    }
    .btn{
        padding:12px 25px;
        font-size:15px;
    }
}

@media (max-width:480px){
    nav{
        gap:12px;
    }
    nav a{
        font-size:14px;
    }
    .hero{
        padding:50px 15px;
    }
}
</style>
</head>

<body>

<header>
    <div class="header-container">
        <h1>Agence de Transport BURAGANE</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="bus.php">Bus disponibles</a>
            <a href="apropos.html">Apropos</a>
            <a href="login.php">Connexion</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h2>Voyagez en toute sécurité et confort</h2>
        <p>
            Notre agence de transport met à votre disposition plusieurs bus
            desservant différentes destinations. Consultez les bus disponibles,
            réservez votre place et voyagez en toute tranquillité.
        </p>
        <a href="bus.php" class="btn">Voir les bus disponibles</a>
    </div>
</section>

<footer>
    © 2026 BURAGANE — Tous droits réservés
</footer>

</body>
</html>
