<?php
session_start();
require_once "config/db.php";

// Vérifier si l'utilisateur est admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

// Vérifier si l'ID du bus est fourni
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: dashboard.php#services");
    exit;
}

$bus_id = intval($_GET['id']);
$error = '';
$success = '';

// Récupérer le bus existant
$stmt = $conn->prepare("SELECT * FROM bus WHERE id = ?");
$stmt->bind_param("i", $bus_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    echo "Bus non trouvé.";
    exit;
}

$bus = $result->fetch_assoc();

// Traitement du formulaire
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom_bus = trim($_POST['nom_bus']);
    $numero_bus = trim($_POST['numero_bus']);
    //$destination_id = $_POST['destination_id']; // On peut laisser facultatif

    if(empty($nom_bus) || empty($numero_bus)){
        $error = "Tous les champs sont obligatoires.";
    } else {
        // Si tu veux ne pas mettre de destination, on peut ignorer destination_id
        $stmt = $conn->prepare("UPDATE bus SET nom_bus = ?, numero_bus = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nom_bus, $numero_bus, $bus_id);

        if($stmt->execute()){
            $success = "Bus mis à jour avec succès.";
            $bus['nom_bus'] = $nom_bus;
            $bus['numero_bus'] = $numero_bus;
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
<title>Modifier Bus</title>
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
    <h2>Modifier le bus</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="nom_bus" placeholder="Nom du bus" value="<?= htmlspecialchars($bus['nom_bus']) ?>" required>
        <input type="text" name="numero_bus" placeholder="Numéro du bus" value="<?= htmlspecialchars($bus['numero_bus']) ?>" required>
        <!-- Si tu veux ajouter la destination plus tard :
        <select name="destination_id">
            <option value="">Sélectionner une destination</option>
            <?php
            $dest_res = $conn->query("SELECT * FROM destinations ORDER BY nom_destination ASC");
            while($d = $dest_res->fetch_assoc()){
                $selected = ($bus['destination_id']==$d['id']) ? 'selected' : '';
                echo "<option value='{$d['id']}' $selected>{$d['nom_destination']}</option>";
            }
            ?>
        </select>
        -->
        <button type="submit">Mettre à jour</button>
    </form>

    <a href="dashboard.php#services">&laquo; Retour au Dashboard</a>
</div>

</body>
</html>

<?php $conn->close(); ?>
