<?php
$pageTitle = 'Αθλητές - Ακαδημία Ποδοσφαίρου';
require 'config.php';

$message = '';
$action  = $_GET['action'] ?? 'list';

// --- ΠΡΟΣΘΗΚΗ ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_player'])) {
    $fn  = $conn->real_escape_string(trim($_POST['first_name']));
    $ln  = $conn->real_escape_string(trim($_POST['last_name']));
    $dob = $conn->real_escape_string($_POST['date_of_birth']);
    $tid = (int)$_POST['team_id'];
    $pos = $conn->real_escape_string(trim($_POST['position']));
    $jn  = (int)$_POST['jersey_number'];
    $ph  = $conn->real_escape_string(trim($_POST['parent_phone']));

    $sql = "INSERT INTO players (first_name,last_name,date_of_birth,team_id,position,jersey_number,parent_phone)
            VALUES ('$fn','$ln','$dob',$tid,'$pos',$jn,'$ph')";
    if ($conn->query($sql)) {
        $message = '<div class="alert alert-success">✅ Ο αθλητής προστέθηκε επιτυχώς!</div>';
        $action = 'list';
    } else {
        $message = '<div class="alert alert-error">❌ Σφάλμα: ' . $conn->error . '</div>';
    }
}

// --- ΔΙΑΓΡΑΦΗ ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM players WHERE id=$id");
    $message = '<div class="alert alert-success">🗑️ Ο αθλητής διαγράφηκε.</div>';
    $action = 'list';
}

$teams = $conn->query("SELECT * FROM teams ORDER BY name");

require 'header.php';
?>
<div class="container">
<?= $message ?>

<?php if ($action === 'add'): ?>
<!-- ΦΟΡΜΑ ΠΡΟΣΘΗΚΗΣ -->
<div class="card">
    <h2>➕ Προσθήκη Νέου Αθλητή</h2>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Όνομα</label>
                <input type="text" name="first_name" required placeholder="π.χ. Αλέξανδρος">
            </div>
            <div class="form-group">
                <label>Επώνυμο</label>
                <input type="text" name="last_name" required placeholder="π.χ. Νικολάου">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Ημερομηνία Γέννησης</label>
                <input type="date" name="date_of_birth" required>
            </div>
            <div class="form-group">
                <label>Ομάδα</label>
                <select name="team_id" required>
                    <option value="">-- Επιλέξτε --</option>
                    <?php $teams->data_seek(0); while ($t = $teams->fetch_assoc()): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Θέση</label>
                <select name="position">
                    <option value="Τερματοφύλακας">Τερματοφύλακας</option>
                    <option value="Αμυντικός">Αμυντικός</option>
                    <option value="Χαφ">Χαφ</option>
                    <option value="Επιθετικός">Επιθετικός</option>
                </select>
            </div>
            <div class="form-group">
                <label>Αριθμός Φανέλας</label>
                <input type="number" name="jersey_number" min="1" max="99" placeholder="π.χ. 9">
            </div>
        </div>
        <div class="form-group">
            <label>Τηλέφωνο Γονέα</label>
            <input type="text" name="parent_phone" placeholder="π.χ. 6901234567">
        </div>
        <button type="submit" name="add_player" class="btn btn-success">💾 Αποθήκευση</button>
        <a href="players.php" class="btn btn-primary" style="margin-left:8px; background:#6b7280;">Ακύρωση</a>
    </form>
</div>

<?php else: ?>
<!-- ΛΙΣΤΑ ΑΘΛΗΤΩΝ -->
<div class="card">
    <h2 style="display:flex; justify-content:space-between; align-items:center;">
        👤 Αθλητές
        <a href="players.php?action=add" class="btn btn-success btn-sm">➕ Νέος Αθλητής</a>
    </h2>

    <!-- Φίλτρο ομάδας -->
    <form method="GET" style="margin-bottom:16px; display:flex; gap:10px; align-items:center;">
        <label style="font-weight:600; font-size:14px;">Φίλτρο Ομάδας:</label>
        <select name="team_filter" onchange="this.form.submit()" style="padding:7px 10px; border:1px solid #d1d5db; border-radius:6px; font-size:14px;">
            <option value="0">Όλες οι Ομάδες</option>
            <?php $teams->data_seek(0); while ($t = $teams->fetch_assoc()): ?>
            <option value="<?= $t['id'] ?>" <?= (($_GET['team_filter'] ?? 0) == $t['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($t['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php
    $filter = (int)($_GET['team_filter'] ?? 0);
    $where  = $filter ? "WHERE p.team_id=$filter" : "";
    $players = $conn->query("
        SELECT p.*, tm.name AS team_name, tm.age_group
        FROM players p JOIN teams tm ON p.team_id=tm.id
        $where
        ORDER BY tm.name, p.last_name
    ");
    ?>
    <table>
        <tr><th>#</th><th>Επώνυμο</th><th>Όνομα</th><th>Ομάδα</th><th>Θέση</th><th>Φανέλα</th><th>Τηλέφωνο</th><th>Ενέργειες</th></tr>
        <?php while ($p = $players->fetch_assoc()): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><strong><?= htmlspecialchars($p['last_name']) ?></strong></td>
            <td><?= htmlspecialchars($p['first_name']) ?></td>
            <td><span class="badge badge-<?= strtolower($p['age_group']) ?>"><?= htmlspecialchars($p['team_name']) ?></span></td>
            <td><?= htmlspecialchars($p['position']) ?></td>
            <td style="text-align:center;"><?= $p['jersey_number'] ?></td>
            <td><?= htmlspecialchars($p['parent_phone']) ?></td>
            <td>
                <a href="players.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Διαγραφή αθλητή;')">🗑️</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<?php endif; ?>
</div>
<footer>Σύστημα Παρουσιολογίου - Ακαδημία Ποδοσφαίρου &copy; <?= date('Y') ?> | Πανεπιστήμιο Δυτικής Αττικής</footer>
</body></html>
<?php $conn->close(); ?>
