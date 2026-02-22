<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Location: login.php");
    exit;
}

require_once "config/db.php";
if($conn->connect_error) die("Erreur de connexion : ".$conn->connect_error);

$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];

// Déterminer la section active
$active_section = isset($_GET['section']) ? $_GET['section'] : 'services';

// -------------------- Récupérer les données --------------------

// Destinations
$destinations_result = $conn->query("SELECT * FROM destinations ORDER BY nom_destination ASC");

// Bus
$bus_result = $conn->query("SELECT * FROM bus ORDER BY numero_bus ASC");

// Voyages
$voyages_result = $conn->query("
    SELECT v.id, b.numero_bus, b.nom_bus, d.nom_destination AS destination,
           v.date_voyage, v.heure_depart, v.heure_arrivee, v.places_disponibles, v.prix
    FROM voyages v
    JOIN bus b ON v.bus_id = b.id
    LEFT JOIN destinations d ON v.destination_id = d.id
    ORDER BY v.date_voyage DESC, v.heure_depart ASC
");

// Réservations
$reservations_result = $conn->query("
    SELECT r.id, u.nom, u.prenom, b.numero_bus, b.nom_bus,
           d.nom_destination AS destination,
           r.date_voyage, r.heure_depart, r.places, r.montant, r.preuve_paiement, r.statut
    FROM reservations r
    JOIN utilisateurs u ON r.utilisateur_id = u.id
    JOIN voyages v 
        ON v.bus_id = r.bus_id
        AND v.date_voyage = r.date_voyage
        AND v.heure_depart = r.heure_depart
    JOIN destinations d ON v.destination_id = d.id
    JOIN bus b ON v.bus_id = b.id
    ORDER BY r.date_voyage DESC, r.heure_depart ASC
");

// Utilisateurs
$users_result = $conn->query("SELECT * FROM utilisateurs ORDER BY role, nom ASC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin:0; padding:0; box-sizing:border-box; font-family:Arial,sans-serif; }
body { background:#f4f4f4; color:#333; }
header { background:#4361ee; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
header h1 { font-size:1.5rem; }
header .user-info a { color:white; text-decoration:none; background:#f72585; padding:5px 10px; border-radius:50px; margin-left:10px; font-size:0.9rem; }
nav { background:#3a56d4; display:flex; flex-wrap:wrap; gap:15px; padding:10px 20px; position:sticky; top:0; z-index:100; }
nav a { color:white; text-decoration:none; font-weight:600; cursor:pointer; transition:0.3s; padding:5px 10px; border-radius:4px; }
nav a:hover { background:rgba(255,255,255,0.2); }
nav a.active { background:rgba(255,255,255,0.3); }
.container { max-width:1200px; margin:20px auto; padding:0 15px; }
section { display:none; background:white; padding:20px; margin-bottom:30px; border-radius:10px; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
section.active { display:block; animation:fadeIn 0.3s ease; }
@keyframes fadeIn {
    from { opacity:0; transform:translateY(10px); }
    to { opacity:1; transform:translateY(0); }
}
table { width:100%; border-collapse:collapse; margin-top:15px; }
table th, table td { padding:10px; border:1px solid #ddd; text-align:left; }
table th { background:#4361ee; color:white; }
form { margin-top:15px; display:flex; flex-wrap:wrap; gap:10px; }
form input, form select, form button { padding:8px; border-radius:5px; border:1px solid #ccc; }
form button { background:#06d6a0; color:white; border:none; cursor:pointer; transition:0.3s; }
form button:hover { opacity:0.9; }
button.showForm { background:#ffb703; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer; margin-bottom:10px; }
.action { padding:4px 8px; border-radius:4px; text-decoration:none; color:white; font-size:0.9rem; margin-right:4px; display:inline-block; }
.edit { background:#06d6a0; } 
.delete { background:#f72585; }
.confirm { background:#4cc9f0; }
.alert { padding:10px; margin:10px 0; border-radius:5px; }
.alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
.alert.error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
@media(max-width:768px){ nav{flex-direction:column;} form{flex-direction:column;} }
</style>
</head>
<body>

<header>
    <h1>Dashboard Admin</h1>
    <div class="user-info">
        <?= htmlspecialchars($prenom.' '.$nom) ?> |
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
    </div>
</header>

<nav>
    <a href="?section=services" class="<?= $active_section == 'services' ? 'active' : '' ?>"><i class="fas fa-bus"></i> Services</a>
    <a href="?section=voyages" class="<?= $active_section == 'voyages' ? 'active' : '' ?>"><i class="fas fa-road"></i> Gérer les voyages</a>
    <a href="?section=reservations" class="<?= $active_section == 'reservations' ? 'active' : '' ?>"><i class="fas fa-ticket-alt"></i> Réservations clients</a>
    <a href="?section=utilisateurs" class="<?= $active_section == 'utilisateurs' ? 'active' : '' ?>"><i class="fas fa-users"></i> Gérer les utilisateurs</a>
    <a href="messages_admin.php">📩 Messages</a>
</nav>

<div class="container">

<!-- Message de confirmation -->
<?php if(isset($_GET['message'])): ?>
    <?php $message_type = isset($_GET['message_type']) ? $_GET['message_type'] : 'success'; ?>
    <div class="alert <?= $message_type ?>">
        <?= htmlspecialchars(urldecode($_GET['message'])) ?>
        <button onclick="this.parentElement.style.display='none'" style="float:right; background:none; border:none; cursor:pointer;">×</button>
    </div>
<?php endif; ?>

<!-- ================== SERVICES ================== -->
<section id="services" class="<?= $active_section == 'services' ? 'active' : '' ?>">
    <h2>Services</h2>

    <!-- Ajouter Destination -->
    <h3>Ajouter une destination</h3>
    <form method="POST" action="add_destination.php?section=services">
        <input type="text" name="nom_destination" placeholder="Nom de la destination" required>
        <button type="submit">Ajouter Destination</button>
    </form>

    <!-- Liste des Destinations -->
    <h3>Liste des destinations</h3>
    <table>
        <tr><th>ID</th><th>Destination</th><th>Actions</th></tr>
        <?php while($d=$destinations_result->fetch_assoc()): ?>
        <tr>
            <td><?= $d['id'] ?></td>
            <td><?= htmlspecialchars($d['nom_destination']) ?></td>
            <td>
                <a href="edit_destination.php?id=<?= $d['id'] ?>&section=services" class="action edit">Modifier</a>
                <a href="delete_destination.php?id=<?= $d['id'] ?>&section=services" class="action delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <hr>

    <!-- Ajouter Bus -->
    <h3>Ajouter un bus</h3>
    <form method="POST" action="add_bus.php?section=services">
        <input type="text" name="nom_bus" placeholder="Nom du bus" required>
        <input type="text" name="numero_bus" placeholder="Numéro du bus" required>
        <button type="submit">Ajouter Bus</button>
    </form>

    <!-- Liste des Bus -->
    <h3>Liste des bus</h3>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Numéro</th><th>Actions</th></tr>
        <?php while($b=$bus_result->fetch_assoc()): ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= htmlspecialchars($b['nom_bus']) ?></td>
            <td><?= htmlspecialchars($b['numero_bus']) ?></td>
            <td>
                <a href="edit_bus.php?id=<?= $b['id'] ?>&section=services" class="action edit">Modifier</a>
                <a href="delete_bus.php?id=<?= $b['id'] ?>&section=services" class="action delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <hr>

    <!-- Ajouter Agence -->
    <h3>Ajouter une agence</h3>
    <form method="POST" action="add_agence.php?section=services">
        <input type="text" name="nom_agence" placeholder="Nom de l'agence" required>
        <input type="text" name="ville" placeholder="Ville" required>
        <input type="text" name="adresse" placeholder="Adresse" required>
        <input type="text" name="telephone" placeholder="Téléphone" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Ajouter Agence</button>
    </form>

    <!-- Liste des Agences -->
    <h3>Liste des agences</h3>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Ville</th><th>Adresse</th><th>Téléphone</th><th>Email</th><th>Actions</th></tr>
        <?php
        $agences_result = $conn->query("SELECT * FROM agence ORDER BY nom_agence ASC");
        while($a=$agences_result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $a['id'] ?></td>
            <td><?= htmlspecialchars($a['nom_agence']) ?></td>
            <td><?= htmlspecialchars($a['ville']) ?></td>
            <td><?= htmlspecialchars($a['adresse']) ?></td>
            <td><?= htmlspecialchars($a['telephone']) ?></td>
            <td><?= htmlspecialchars($a['email']) ?></td>
            <td>
                <a href="edit_agence.php?id=<?= $a['id'] ?>&section=services" class="action edit">Modifier</a>
                <a href="delete_agence.php?id=<?= $a['id'] ?>&section=services" class="action delete" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>

<!-- ================== VOYAGES ================== -->
<section id="voyages" class="<?= $active_section == 'voyages' ? 'active' : '' ?>">
    <h2>Gérer les voyages</h2>
    <button class="showForm" onclick="document.getElementById('addVoyageForm').style.display='block'">Ajouter Voyage ➕</button>
    <div id="addVoyageForm" style="display:none; margin-top:15px; background:#f1f1f1; padding:15px; border-radius:8px;">
        <form method="POST" action="add_voyage.php?section=voyages">
            <select name="bus_id" required>
                <option value="">Sélectionner un bus</option>
                <?php
                $bus_res2 = $conn->query("SELECT * FROM bus ORDER BY numero_bus ASC");
                while($b2=$bus_res2->fetch_assoc()){
                    echo "<option value='{$b2['id']}'>{$b2['numero_bus']} - {$b2['nom_bus']}</option>";
                }
                ?>
            </select>

            <select name="destination_id">
                <option value="">Pas de destination</option>
                <?php
                $dest_res3 = $conn->query("SELECT * FROM destinations ORDER BY nom_destination ASC");
                while($d3=$dest_res3->fetch_assoc()){
                    echo "<option value='{$d3['id']}'>{$d3['nom_destination']}</option>";
                }
                ?>
            </select>

            <input type="date" name="date_voyage" required>
            <input type="time" name="heure_depart" required>
            <input type="time" name="heure_arrivee" required>
            <input type="number" name="places_disponibles" min="1" required>
            <input type="number" step="0.01" name="prix" required>
            <button type="submit">Ajouter Voyage</button>
        </form>
    </div>

    <!-- Liste des Voyages -->
    <h3>Liste des voyages</h3>
    <table>
        <tr>
            <th>ID</th><th>Bus</th><th>Destination</th><th>Date</th><th>Départ</th><th>Arrivée</th><th>Places</th><th>Prix</th><th>Actions</th>
        </tr>
        <?php if($voyages_result && $voyages_result->num_rows>0):
            while($v=$voyages_result->fetch_assoc()): ?>
            <tr>
                <td><?= $v['id'] ?></td>
                <td><?= htmlspecialchars($v['numero_bus'].' - '.$v['nom_bus']) ?></td>
                <td><?= htmlspecialchars($v['destination'] ?: "Aucune") ?></td>
                <td><?= $v['date_voyage'] ?></td>
                <td><?= $v['heure_depart'] ?></td>
                <td><?= $v['heure_arrivee'] ?></td>
                <td><?= $v['places_disponibles'] ?></td>
                <td><?= $v['prix'] ?></td>
                <td>
                    <a href="edit_voyage.php?id=<?= $v['id'] ?>&section=voyages" class="action edit">Modifier</a>
                    <a href="delete_voyage.php?id=<?= $v['id'] ?>&section=voyages" class="action delete" onclick="return confirm('Supprimer ce voyage ?')">Supprimer</a>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="9">Aucun voyage disponible.</td></tr>
        <?php endif; ?>
    </table>
</section>

<!-- ================== RESERVATIONS ================== -->
<section id="reservations" class="<?= $active_section == 'reservations' ? 'active' : '' ?>">
    <h2>Réservations clients</h2>
    <table>
        <tr>
            <th>Client</th>
            <th>Destination</th>
            <th>Bus</th>
            <th>Date</th>
            <th>Heure départ</th>
            <th>Nombre de places</th>
            <th>Montant (FBu)</th>
            <th>Preuve de paiement</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
        <?php
        // Réinitialiser le pointeur de résultat
        $reservations_result->data_seek(0);
        if($reservations_result && $reservations_result->num_rows>0):
            while($r=$reservations_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($r['prenom'].' '.$r['nom']) ?></td>
                <td><?= htmlspecialchars($r['destination'] ?: 'Aucune') ?></td>
                <td><?= htmlspecialchars($r['nom_bus'].' ('.$r['numero_bus'].')') ?></td>
                <td><?= $r['date_voyage'] ?></td>
                <td><?= $r['heure_depart'] ?></td>
                <td><?= $r['places'] ?></td>
                <td><?= number_format($r['montant'],0,' ',' ') ?></td>
                <td>
                    <?php if($r['preuve_paiement'] && file_exists($r['preuve_paiement'])): ?>
                        <a href="<?= $r['preuve_paiement'] ?>" target="_blank">
                            <img src="<?= $r['preuve_paiement'] ?>" alt="preuve" style="width:50px;height:50px;object-fit:cover;border-radius:5px;">
                        </a>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?= ucfirst(str_replace('_', ' ', $r['statut'])) ?></td>
                <td>
                    <?php if($r['statut'] === 'en_attente'): ?>
                        <a href="valider_reservation.php?id=<?= $r['id'] ?>&action=valider&section=reservations" class="action edit">✅ Valider</a>
                        <a href="valider_reservation.php?id=<?= $r['id'] ?>&action=annuler&section=reservations" class="action delete">❌ Annuler</a>
                    <?php else: ?>
                        <span style="color:#666;"><?= ucfirst(str_replace('_', ' ', $r['statut'])) ?></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="10">Aucune réservation.</td></tr>
        <?php endif; ?>
    </table>
</section>

<!-- ================== UTILISATEURS ================== -->
<section id="utilisateurs" class="<?= $active_section == 'utilisateurs' ? 'active' : '' ?>">
    <h2>Gérer les utilisateurs</h2>
    <table>
        <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th><th>Date création</th></tr>
        <?php while($u=$users_result->fetch_assoc()): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['prenom']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role']) ?></td>
            <td><?= $u['date_creation'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>

</div>

<script>
// Fonction pour marquer le menu actif
function setActiveMenu() {
    const currentSection = "<?= $active_section ?>";
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach(link => {
        link.classList.remove('active');
        if(link.getAttribute('href') === `?section=${currentSection}`) {
            link.classList.add('active');
        }
    });
}

// Exécuter au chargement
document.addEventListener('DOMContentLoaded', setActiveMenu);

// Fonction pour afficher les messages de confirmation
function showMessage(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert ${type}`;
    alertDiv.innerHTML = `
        ${message}
        <button onclick="this.parentElement.style.display='none'" style="float:right; background:none; border:none; cursor:pointer;">×</button>
    `;
    document.querySelector('.container').insertBefore(alertDiv, document.querySelector('.container').firstChild);
    
    // Supprimer automatiquement après 5 secondes
    setTimeout(() => {
        if(alertDiv.parentElement) {
            alertDiv.style.opacity = '0';
            setTimeout(() => alertDiv.remove(), 300);
        }
    }, 5000);
}
</script>

</body>
</html>
<?php $conn->close(); ?>