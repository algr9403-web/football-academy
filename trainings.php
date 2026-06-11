<?php
$pageTitle = 'Προπονήσεις - Ακαδημία Ποδοσφαίρου';
require 'config.php';

$message = '';
$action  = $_GET['action'] ?? 'list';

// --- ΠΡΟΣΘΗΚΗ ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_training'])) {
    $tid   = (int)$_POST['team_id'];
    $date  = $conn->real_escape_string($_POST['training_date']);
    $time  = $conn->real_escape_string($_POST['training_time']);
    $loc   = $conn->real_escape_string(trim($_POST['location']));
    $notes = $conn->real_escape_string(trim($_POST['notes']));

    $sql = "INSERT INTO trainings (team_id,training_date,training_time,location,notes)
            VALUES ($tid,'$date','$time','$loc','$notes')";
    if ($conn->query($sql)) {
        $message = '<div class="alert alert-success">✅ Η προπόνηση προστέθηκε επιτυχώς!</div>';
        $action = 'list';
    } else {
        $message = '<div class="alert alert-error">❌ Σφάλμα: ' . $conn->error . '</div>';
    }
}

// --- ΔΙΑΓΡΑΦΗ ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM trainings WHERE id=$id");
    $message = '<div class="alert alert-success">🗑️ Η προπόνηση διαγράφηκε.</div>';
    $action = 'list';
}

$teams = $conn->query("SELECT * FROM teams ORDER BY name");
require 'header.php';
?>
<div class="container">
<?= $message ?>

<?php if ($action === 'add'): ?>
<div class="card">
    <h2>📅 Προσθήκη Νέας Προπόνησης</h2>
    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>Ομάδα</label>
                <select name="team_id" required>
                    <option value="">-- Επιλέξτε --</option>
                    <?php while ($t = $teams->fetch_assoc()): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Τοποθεσία</label>
                <input type="text" name="location" value="Κεντρικό Γήπεδο" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Ημερομηνία</label>
                <input type="date" name="training_date" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Ώρα</label>
                <input type="time" name="training_time" required value="17:00">
            </div>
        </div>
        <div class="form-group">
            <label>Σημειώσεις</label>
            <textarea name="notes" rows="2" placeholder="π.χ. Τεχνική προπόνηση, σουτ..." style="width:100%; padding:9px; border:1px solid #d1d5db; border-radius:6px; font-family:inherit;"></textarea>
        </div>
        <button type="submit" name="add_training" class="btn btn-success">💾 Αποθήκευση</button>
        <a href="trainings.php" class="btn btn-primary" style="margin-left:8px; background:#6b7280;">Ακύρωση</a>
    </form>
</div>

<?php else: ?>
<div class="card">
    <h2 style="display:flex; justify-content:space-between; align-items:center;">
        📅 Προπονήσεις
        <a href="trainings.php?action=add" class="btn btn-success btn-sm">➕ Νέα Προπόνηση</a>
    </h2>
    <?php
    $trainings = $conn->query("
        SELECT t.*, tm.name AS team_name, tm.age_group,
               COUNT(a.id) AS total_records,
               SUM(a.status='present') AS present_count
        FROM trainings t
        JOIN teams tm ON t.team_id=tm.id
        LEFT JOIN attendance a ON a.training_id=t.id
        GROUP BY t.id
        ORDER BY t.training_date DESC, t.training_time DESC
    ");
    ?>
    <table>
        <tr><th>Ημερομηνία</th><th>Ώρα</th><th>Ομάδα</th><th>Τοποθεσία</th><th>Σημειώσεις</th><th>Παρόντες</th><th>Ενέργειες</th></tr>
        <?php while ($tr = $trainings->fetch_assoc()): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($tr['training_date'])) ?></td>
            <td><?= substr($tr['training_time'],0,5) ?></td>
            <td><span class="badge badge-<?= strtolower($tr['age_group']) ?>"><?= htmlspecialchars($tr['team_name']) ?></span></td>
            <td><?= htmlspecialchars($tr['location']) ?></td>
            <td style="color:#6b7280; font-size:13px;"><?= htmlspecialchars($tr['notes']) ?></td>
            <td style="text-align:center;">
                <?php if ($tr['total_records'] > 0): ?>
                    <span style="color:#059669; font-weight:600;"><?= $tr['present_count'] ?>/<?= $tr['total_records'] ?></span>
                <?php else: ?>
                    <span style="color:#9ca3af;">—</span>
                <?php endif; ?>
            </td>
            <td style="display:flex; gap:5px;">
                <a href="attendance.php?training_id=<?= $tr['id'] ?>" class="btn btn-primary btn-sm">✅ Παρουσίες</a>
                <a href="trainings.php?delete=<?= $tr['id'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Διαγραφή προπόνησης;')">🗑️</a>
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
