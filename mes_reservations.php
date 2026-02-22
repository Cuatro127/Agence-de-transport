<?php
session_start();
require_once "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* REQUÊTE CORRECTE :
   reservations → voyages → destinations → bus */
$sql = "
    SELECT 
        r.id,
        r.places,
        r.montant,
        r.statut,
        r.preuve_paiement,
        v.date_voyage,
        v.heure_depart,
        d.nom_destination,
        b.nom_bus,
        b.numero_bus
    FROM reservations r
    JOIN voyages v ON r.voyage_id = v.id
    JOIN destinations d ON v.destination_id = d.id
    JOIN bus b ON v.bus_id = b.id
    WHERE r.utilisateur_id = ?
    ORDER BY v.date_voyage DESC, v.heure_depart ASC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Erreur SQL : " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Mes Réservations</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{box-sizing:border-box;font-family:Arial,sans-serif;}
body{background:#f4f4f4;margin:0;padding:0;}
.container{max-width:1000px;margin:30px auto;padding:20px;background:white;border-radius:10px;}
h2{text-align:center;color:#4361ee;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th,td{padding:10px;border:1px solid #ddd;text-align:center;}
th{background:#4361ee;color:white;}
img{width:80px;border-radius:6px;}
.en_attente{color:orange;font-weight:bold;}
.confirmee{color:green;font-weight:bold;}
.annulee{color:red;font-weight:bold;}
a.btn{display:inline-block;margin-bottom:15px;text-decoration:none;
background:#4361ee;color:white;padding:8px 14px;border-radius:5px;}
</style>
</head>
<body>

<div class="container">
    <a href="dashboard_client.php" class="btn">⬅ Retour</a>
    <h2>Mes Réservations</h2>

<?php if ($result->num_rows == 0): ?>
    <p>Aucune réservation trouvée.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Bus</th>
            <th>Destination</th>
            <th>Date</th>
            <th>Heure</th>
            <th>Places</th>
            <th>Montant</th>
            <th>Preuve</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
    <?php $i=1; while($r = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($r['nom_bus']." (".$r['numero_bus'].")") ?></td>
            <td><?= htmlspecialchars($r['nom_destination']) ?></td>
            <td><?= $r['date_voyage'] ?></td>
            <td><?= $r['heure_depart'] ?></td>
            <td><?= $r['places'] ?></td>
            <td><?= number_format($r['montant'],0,' ',' ') ?> FBu</td>
            <td>
                <?php if($r['preuve_paiement']): ?>
                    <img src="uploads/<?= htmlspecialchars($r['preuve_paiement']) ?>">
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td class="<?= $r['statut'] ?>">
                <?= ucfirst($r['statut']) ?>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>

</div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
