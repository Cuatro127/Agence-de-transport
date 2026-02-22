<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom_destination = trim($_POST['nom_destination']);

    if(empty($nom_destination)){
        die("Le nom de la destination est obligatoire.");
    }

    
    if($conn->connect_error) die("Erreur de connexion : ".$conn->connect_error);

    // Vérifier si la destination existe déjà
    $stmt_check = $conn->prepare("SELECT id FROM destinations WHERE nom_destination = ?");
    $stmt_check->bind_param("s", $nom_destination);
    $stmt_check->execute();
    $stmt_check->store_result();
    if($stmt_check->num_rows > 0){
        die("Cette destination existe déjà.");
    }
    $stmt_check->close();

    // Ajouter la destination
    $stmt = $conn->prepare("INSERT INTO destinations (nom_destination) VALUES (?)");
    $stmt->bind_param("s", $nom_destination);

    if($stmt->execute()){
        header("Location: dashboard.php?msg=Destination ajoutée avec succès");
        exit;
    } else {
        die("Erreur lors de l'ajout : ".$stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    die("Accès interdit.");
}
?>
