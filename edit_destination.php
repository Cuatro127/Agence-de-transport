<?php
session_start();
require_once "config/db.php";

// Vérifier si l'utilisateur est admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// Vérifier si l'ID est passé en paramètre
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: dashboard.php#services");
    exit;
}

$destination_id = intval($_GET['id']);
$error = '';
$success = '';

// Récupérer la destination existante
$stmt = $conn->prepare("SELECT * FROM destinations WHERE id = ?");
$stmt->bind_param("i", $destination_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "Destination non trouvée.";
    exit;
}

$destination = $result->fetch_assoc();

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom_destination = trim($_POST['nom_destination']);

    if(empty($nom_destination)){
        $error = "Le nom de la destination est obligatoire.";
    } else {
        $stmt = $conn->prepare("UPDATE destinations SET nom_destination = ? WHERE id = ?");
        $stmt->bind_param("si", $nom_destination, $destination_id);
        if($stmt->execute()){
            $success = "Destination mise à jour avec succès.";
            // Mettre à jour la variable locale pour refléter le nouveau nom
            $destination['nom_destination'] = $nom_destination;
        } else {
            $error = "Erreur lors de la mise à jour : " . $stmt->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modifier Destination</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f4f4; padding:20px; }
.container { max-width:500px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1);}
h2 { color:#4361ee; margin-bottom:15px; }
input, button { width:100%; padding:10px; margin-bottom:10px; border-radius:5px; border:1px solid #ccc; }
button { background:#06d6a0; color:white; border:none; cursor:pointer; }
button:hover { opacity:0.9; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin-bottom:10px; }
.error { background:#f8d7da; color:#721c24; padding:10px; border-radius:5px; margin-bottom:10px; }
a { text-decoration:none; color:#4361ee; display:inline-block; margin-top:10px; }
</style>
</head>
<body>

<div class="container">
    <h2>Modifier la destination</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom_destination" value="<?= htmlspecialchars($destination['nom_destination']) ?>" required>
        <button type="submit">Mettre à jour</button>
    </form>

    <a href="dashboard.php#services">&laquo; Retour au Dashboard</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
