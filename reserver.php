<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['voyage_id'])){
    die("Voyage non spécifié.");
}

$voyage_id = (int) $_GET['voyage_id'];
$user_id = $_SESSION['user_id'];

// 🔹 Récupérer les infos du voyage avec bus et destination
$stmt = $conn->prepare("
    SELECT v.id AS voyage_id, v.bus_id, v.date_voyage, v.heure_depart, v.heure_arrivee, 
           v.places_disponibles, v.prix, b.numero_bus, b.nom_bus, d.nom_destination
    FROM voyages v
    JOIN bus b ON v.bus_id = b.id
    JOIN destinations d ON v.destination_id = d.id
    WHERE v.id = ?
");
$stmt->bind_param("i", $voyage_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("Voyage introuvable.");
}

$voyage = $result->fetch_assoc();

// 🔹 Si le formulaire est soumis
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nombre_places = (int) $_POST['nombre_places'];
    if($nombre_places <= 0){
        die("Veuillez sélectionner au moins une place.");
    }

    if($nombre_places > $voyage['places_disponibles']){
        die("Le nombre de places demandé dépasse la disponibilité.");
    }

    // Vérifier l'upload de la preuve de paiement
    if(!isset($_FILES['preuve_paiement']) || $_FILES['preuve_paiement']['error'] != 0){
        die("Veuillez uploader la preuve de paiement.");
    }

    $file = $_FILES['preuve_paiement'];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg','jpeg','png','gif'];
    if(!in_array(strtolower($ext), $allowed)){
        die("Format de fichier non autorisé. Autorisé : jpg, jpeg, png, gif");
    }

    $filename = "uploads/".time()."_".$user_id.".".$ext;
    if(!move_uploaded_file($file['tmp_name'], $filename)){
        die("Erreur lors de l'upload de la preuve.");
    }

    $montant = $voyage['prix'] * $nombre_places;

    $conn->begin_transaction();

    try {
        // Ajouter la réservation
       $stmt1 = $conn->prepare("
    INSERT INTO reservations 
    (voyage_id, utilisateur_id, bus_id, date_voyage, heure_depart, places, montant, preuve_paiement, statut)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')
");

$stmt1->bind_param(
    "iiissids",
    $voyage_id,
    $user_id,
    $voyage['bus_id'],
    $voyage['date_voyage'],
    $voyage['heure_depart'],
    $nombre_places,
    $montant,
    $filename
);

$stmt1->execute();


        // Mettre à jour les places disponibles
        $stmt2 = $conn->prepare("
            UPDATE voyages
            SET places_disponibles = places_disponibles - ?
            WHERE id = ?
        ");
        $stmt2->bind_param("ii", $nombre_places, $voyage_id);
        $stmt2->execute();

        $conn->commit();

        header("Location: buss.php?msg=Réservation réussie");
        exit;

    } catch (Exception $e){
        $conn->rollback();
        die("Erreur lors de la réservation : ".$e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Réserver le voyage</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial;background:#f4f4f4;margin:0;padding:0;}
.container{max-width:600px;margin:40px auto;background:white;padding:20px;border-radius:10px;box-shadow:0 4px 6px rgba(0,0,0,0.1);}
h2{text-align:center;color:#4361ee;}
.info{background:#f1f1f1;padding:12px;border-radius:6px;margin-bottom:15px;}
.info p{margin:6px 0;}
form input, form select, form button{width:100%;padding:10px;margin:5px 0;border-radius:6px;border:1px solid #ccc;}
form button{background:#06d6a0;color:white;border:none;cursor:pointer;font-size:1rem;}
form button:hover{opacity:0.9;}
.back{display:block;text-align:center;margin-top:15px;text-decoration:none;color:#4361ee;}
</style>
</head>
<body>
<div class="container">
    <h2>Réserver le voyage</h2>

    <div class="info">
        <p><strong>Bus :</strong> <?= htmlspecialchars($voyage['nom_bus'].' ('.$voyage['numero_bus'].')') ?></p>
        <p><strong>Destination :</strong> <?= htmlspecialchars($voyage['nom_destination']) ?></p>
        <p><strong>Date :</strong> <?= $voyage['date_voyage'] ?></p>
        <p><strong>Heure départ :</strong> <?= $voyage['heure_depart'] ?></p>
        <p><strong>Places disponibles :</strong> <?= $voyage['places_disponibles'] ?></p>
        <p><strong>Prix par place :</strong> <?= number_format($voyage['prix'],0,' ',' ') ?> FBu</p>
    </div>

    <?php if($voyage['places_disponibles'] > 0): ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Nombre de places :</label>
        <input type="number" name="nombre_places" min="1" max="<?= $voyage['places_disponibles'] ?>" required>

        <label>Preuve de paiement (photo)</label>
        <input type="file" name="preuve_paiement" accept="image/*" required>

        <button type="submit">Confirmer la réservation</button>
    </form>
    <?php else: ?>
        <p style="color:red;text-align:center;">Ce voyage est complet.</p>
    <?php endif; ?>

    <a class="back" href="buss.php">⬅ Retour à la liste des voyages</a>
</div>
</body>
</html>
