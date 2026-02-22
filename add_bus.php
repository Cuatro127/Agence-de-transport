<?php
session_start();
require_once "config/db.php";

// Vérifier si l'utilisateur est admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $numero_bus = $_POST['numero_bus'] ?? '';
    $nom_bus = $_POST['nom_bus'] ?? '';
    $statut = $_POST['statut'] ?? 'Disponible';

    // Vérification des champs obligatoires
    if(empty($numero_bus) || empty($nom_bus)){
        echo "Tous les champs sont obligatoires.";
        exit;
    }

    // Préparer la requête pour insérer le bus
    $stmt = $conn->prepare("INSERT INTO bus (numero_bus, nom_bus, statut) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $numero_bus, $nom_bus, $statut);

    if($stmt->execute()){
        // Redirection vers le dashboard après ajout
        header("Location: dashboard.php#services");
        exit;
    } else {
        echo "Erreur : " . $stmt->error;
    }
}
?>
