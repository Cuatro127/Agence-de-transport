<?php
session_start();

// Vérifie la session et le rôle admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../connection.php");
    exit;
}

$nom = $_SESSION['nom'];
$agence_id = $_SESSION['agence_id'];

// Connexion à la base de données
require_once "config/db.php";

if ($conn->connect_error) die("Erreur de connexion : ".$conn->connect_error);

// Récupérer tous les bus de cette agence pour le filtre
$bus_result = $conn->query("SELECT id, nom_bus FROM bus WHERE agence_id = $agence_id ORDER BY nom_bus");

// Filtre
$bus_id = $_GET['bus_id'] ?? '';
$date = $_GET['date'] ?? '';

$sql = "SELECT r.id, r.date_reservation, r.nom_client, r.email_client, r.telephone_client,
        r.numero_siege, b.nom_bus, b.destination
        FROM reservations r
        JOIN bus b ON r.bus_id = b.id
        WHERE b.agence_id = ?";

$params = [$agence_id];
$types = "i";

if(!empty($bus_id)){
    $sql .= " AND b.id = ?";
    $types .= "i";
    $params[] = $bus_id;
}

if(!empty($date)){
    $sql .= " AND DATE(r.date_reservation) = ?";
    $types .= "s";
    $params[] = $date;
}

$sql .= " ORDER BY r.date_reservation DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Historique des réservations - Agence</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; }
header {
    background: #1e3c72;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 { font-size: 1.8rem; }
header .logout-btn {
    background: #f72585;
    padding: 8px 15px;
    color: #fff;
    border: none;
    border-radius: 5px;
    text-decoration: none;
}
header .logout-btn:hover { background: #d1126f; }
nav { background: #4361ee; display: flex; justify-content: center; }
nav a { color: white; padding: 15px 25px; text-decoration: none; font-weight: bold; }
nav a:hover { background: #3a56d4; }
.container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
h2 { text-align: center; color: #1e3c72; margin-bottom: 20px; }

form { display: flex; justify-content: center; gap: 15px; margin-bottom: 20px; flex-wrap: wrap; }
form select, form input[type="date"], form button {
    padding: 8px 12px;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 1rem;
}
form button {
    background: #4361ee;
    color: white;
    border: none;
    cursor: pointer;
}
form button:hover { background: #3a56d4; }

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
th, td { padding: 12px 15px; text-align: left; }
th { background: #4361ee; color: white; }
tr:nth-child(even) { background: #f4f6f8; }
tr:hover { background: #e0e4ff; }

footer { text-align: center; padding: 15px; background: #e9ecef; margin-top: 20px; }

@media (max-width: 768px) {
    nav { flex-direction: column; }
    th, td { padding: 10px; font-size: 0.9rem; }
    form { flex-direction: column; align-items: center; }
}
</style>
</head>
<body>

<header>
    <h1>Historique - <?= htmlspecialchars($nom) ?></h1>
    <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
</header>

<nav>
    <a href="dashboard.php">Accueil</a>
    <a href="bus.php">Bus Disponibles</a>
    <a href="reservations.php">Réservations</a>
    <a href="historique.php">Historique</a>
</nav>

<div class="container">
    <h2>Historique des réservations</h2>

    <form method="GET">
        <select name="bus_id">
            <option value="">-- Filtrer par bus --</option>
            <?php while($bus = $bus_result->fetch_assoc()): ?>
                <option value="<?= $bus['id'] ?>" <?= ($bus_id==$bus['id'])?'selected':'' ?>><?= htmlspecialchars($bus['nom_bus']) ?></option>
            <?php endwhile; ?>
        </select>

        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">

        <button type="submit"><i class="fas fa-filter"></i> Filtrer</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Client</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Bus</th>
            <th>Destination</th>
            <th>Siège</th>
            <th>Date de réservation</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nom_client']) ?></td>
            <td><?= htmlspecialchars($row['email_client']) ?></td>
            <td><?= htmlspecialchars($row['telephone_client']) ?></td>
            <td><?= htmlspecialchars($row['nom_bus']) ?></td>
            <td><?= htmlspecialchars($row['destination']) ?></td>
            <td><?= htmlspecialchars($row['numero_siege']) ?></td>
            <td><?= htmlspecialchars($row['date_reservation']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<footer>
    &copy; <?= date('Y') ?> Agence de Transport
</footer>

</body>
</html>
