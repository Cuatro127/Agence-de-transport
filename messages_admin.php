<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}



// 🔹 Requête sécurisée
$sql = "SELECT id, nom, email, sujet, message, date_envoi 
        FROM messages 
        ORDER BY date_envoi DESC";

$result = $conn->query($sql);

if(!$result){
    die("Erreur SQL : " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Messages clients</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
}
.container{
    max-width:1100px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 8px rgba(0,0,0,0.1);
}
h2{
    color:#4361ee;
    margin-bottom:15px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:12px;
    border:1px solid #ddd;
    vertical-align:top;
}
th{
    background:#4361ee;
    color:white;
}
tr:nth-child(even){
    background:#f9f9f9;
}
.empty{
    text-align:center;
    padding:20px;
    color:#777;
}
.back{
    display:inline-block;
    margin-bottom:15px;
    text-decoration:none;
    color:#4361ee;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<a href="dashboard.php" class="back">⬅ Retour au dashboard</a>

<h2>📩 Messages reçus</h2>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Email</th>
    <th>Sujet</th>
    <th>Message</th>
    <th>Date</th>
</tr>
</thead>
<tbody>

<?php if($result->num_rows > 0): ?>
    <?php while($m = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['nom']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['sujet']) ?></td>
        <td><?= nl2br(htmlspecialchars($m['message'])) ?></td>
        <td><?= $m['date_envoi'] ?></td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="6" class="empty">Aucun message reçu pour le moment.</td>
    </tr>
<?php endif; ?>

</tbody>
</table>

</div>

</body>
</html>

<?php $conn->close(); ?>
