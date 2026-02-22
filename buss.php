<?php
session_start();
require_once "config/db.php";

if($conn->connect_error){
    die("Erreur de connexion : ".$conn->connect_error);
}

// Récupérer les voyages disponibles
$voyages_result = $conn->query("
    SELECT v.id AS voyage_id,
           v.date_voyage,
           v.heure_depart,
           v.heure_arrivee,
           v.places_disponibles,
           v.prix,
           b.id AS bus_id,
           b.numero_bus,
           b.nom_bus,
           b.statut,
           d.nom_destination
    FROM voyages v
    JOIN bus b ON v.bus_id = b.id
    JOIN destinations d ON v.destination_id = d.id
    WHERE v.places_disponibles > 0
      AND b.statut = 'Disponible'
    ORDER BY v.date_voyage ASC, v.heure_depart ASC
");

if(!$voyages_result){
    die("Erreur SQL voyages: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste des Voyages</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* Styles simples */
*{ box-sizing:border-box; font-family:Arial, sans-serif; }
body{ background:#f4f4f4; margin:0; padding:0; }
header{ background:#4361ee; color:white; padding:15px; text-align:center; }
.container{ max-width:1200px; margin:20px auto; padding:0 15px; }
table{ width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.1);}
th, td{ padding:12px; border-bottom:1px solid #ddd; text-align:center; }
th{ background:#4361ee; color:white; }
tr:hover{ background:#f1f1f1; }
.btn{ padding:6px 12px; border-radius:20px; text-decoration:none; color:white; font-size:0.9rem; }
.btn-reserver{ background:#06d6a0; }
.btn-login{ background:#f72585; }
.message{ background:#fff3cd; padding:10px; border-radius:6px; margin-bottom:15px; border:1px solid #ffeeba; }
@media(max-width:768px){
    table, thead, tbody, th, td, tr{ display:block; }
    thead{ display:none; }
    tr{ margin-bottom:15px; }
    td{ text-align:right; padding-left:50%; position:relative; }
    td::before{ content:attr(data-label); position:absolute; left:10px; font-weight:bold; text-align:left; }
}
</style>
</head>
<body>

<header>
    <a class="btn btn-login" href="dashboard_client.php">retour</a>
    <h1>🚌 Voyages disponibles</h1>
</header>

<div class="container">

<?php if($voyages_result->num_rows == 0): ?>
    <div class="message">Aucun voyage disponible pour le moment.</div>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nom Bus</th>
            <th>Destination</th>
            <th>Date</th>
            <th>Départ</th>
            <th>Arrivée</th>
            <th>Places</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php $i=1; while($v = $voyages_result->fetch_assoc()): ?>
        <tr>
            <td data-label="#"><?= $i++ ?></td>
            <td data-label="Nom Bus"><?= htmlspecialchars($v['nom_bus'].' ('.$v['numero_bus'].')') ?></td>
            <td data-label="Destination"><?= htmlspecialchars($v['nom_destination']) ?></td>
            <td data-label="Date"><?= $v['date_voyage'] ?></td>
            <td data-label="Départ"><?= $v['heure_depart'] ?></td>
            <td data-label="Arrivée"><?= $v['heure_arrivee'] ?></td>
            <td data-label="Places"><?= $v['places_disponibles'] ?></td>
            <td data-label="Prix"><?= number_format($v['prix'],0,' ',' ') ?> FBu</td>
            <td data-label="Action">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a class="btn btn-reserver" href="reserver.php?voyage_id=<?= $v['voyage_id'] ?>">Réserver</a>
                <?php else: ?>
                    <a class="btn btn-login" href="login.php">reserver</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>

</div>

</body>
</html>
<?php $conn->close(); ?>
