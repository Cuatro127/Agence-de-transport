<?php
session_start();
require_once "config/db.php";

// Vérifier admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Vérifier ID du bus
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php#services");
    exit;
}

$bus_id = intval($_GET['id']);

/*
    🔒 Sécurité :
    On ne supprime PAS un bus s'il est utilisé dans :
    - voyages
    - reservations
*/

// Vérifier utilisation dans voyages
$check_voyages = $conn->prepare("SELECT COUNT(*) AS total FROM voyages WHERE bus_id = ?");
$check_voyages->bind_param("i", $bus_id);
$check_voyages->execute();
$voyages_count = $check_voyages->get_result()->fetch_assoc()['total'];

// Vérifier utilisation dans reservations
$check_res = $conn->prepare("SELECT COUNT(*) AS total FROM reservations WHERE bus_id = ?");
$check_res->bind_param("i", $bus_id);
$check_res->execute();
$res_count = $check_res->get_result()->fetch_assoc()['total'];

if ($voyages_count > 0 || $res_count > 0) {
    echo "
        <script>
            alert('Impossible de supprimer ce bus : il est déjà utilisé.');
            window.location.href='dashboard.php#services';
        </script>
    ";
    exit;
}

// Supprimer le bus
$stmt = $conn->prepare("DELETE FROM bus WHERE id = ?");
$stmt->bind_param("i", $bus_id);

if ($stmt->execute()) {
    header("Location: dashboard.php#services");
    exit;
} else {
    echo "Erreur lors de la suppression : " . $stmt->error;
}
?>
