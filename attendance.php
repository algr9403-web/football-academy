<?php
$pageTitle = 'Παρουσιολόγιο - Ακαδημία Ποδοσφαίρου';
require 'config.php';

$message = '';

// --- ΑΠΟΘΗΚΕΥΣΗ ΠΑΡΟΥΣΙΩΝ ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_attendance'])) {
    $training_id = (int)$_POST['training_id'];
    // Διαγραφή παλιών εγγραφών για αυτή την προπόνηση
    $conn->query("DELETE FROM attendance WHERE training_id=$training_id");
    // Εισαγωγή νέων
    if (!empty($_POST['players'])) {
        foreach ($_POST['players'] as $player_id => $status) {
            $pid = (int)$player_id;
            $st  = $conn->real_escape_string($status);
            $conn->query("INSERT INTO attendance (training_id,player_id,status) VALUES ($training_id,$pid,'$st')");
        }
    }
    $message = '<div class="alert alert-success">✅ Οι παρουσίες αποθηκεύτηκαν επιτυχώς!</div>';
}

// Φόρτωση όλων των προπονήσεων για dropdown
$all_trainings = $conn->query("
    SELECT t.id, t.training_date, t.training_time, tm.name AS team_name
    FROM trainings t JOIN teams tm ON t.team_id=tm.id
    ORDER BY t.training_date DESC, t.training_time DESC
");

$training_id = (int)($_GET['training_id'] ?? $_POST['training_id'] ?? 0);
$training    = null;
$players     = null;
$existing    = [];

if ($training_id) {
    $res = $conn->query("
        SELECT t.*, tm.name AS team_name, tm.id AS team_id
        FROM trainings t JOIN teams tm ON t.team_id=tm.id
        WHERE t.id=$training_id
    ");
    $training = $res->fetch_assoc();

    if ($training) {
        $players = $conn->query("
            SELECT * FROM players WHERE team_id={$training['team_id']} ORDER BY last_name
        ");
        $att_res = $conn->query("SELECT player_id, status FROM attendance WHERE training_id=$training_id");
        while ($a = $att_res->fetch_assoc()) {
            $existing[$a['player_id']] = $a['status'];
        }
    }
}

require 'header.php';
?>
<div class="container">
<?= $message ?>

<div class="card">
    <h2>✅ Καταγραφή Παρουσιών</h2>

    <!-- Επιλογή Προπόνησης -->
    <form method="GET" style="margin-bottom:20px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <label style="font-weight:600; font-size:14px;">Επιλογή Προπόνησης:</label>
        <select name="training_id" onchange="this.form.submit()" style="padding:8px 12px; border:1px solid #d1d5db; border-radius:6px; font-size:14px; min-width:280px;">
            <option value="">-- Επιλέξτε Προπόνηση --</option>
            <?php while ($tr = $all_trainings->fetch_assoc()): ?>
            <option value="<?= $tr['id'] ?>" <?= ($tr['id'] == $training_id) ? 'selected' : '' ?>>
                <?= date('d/m/Y', strtotime($tr['training_date'])) ?>
                <?= substr($tr['training_time'],0,5) ?> —
                <?= htmlspecialchars($tr['team_name']) ?>
            </option>
            <?php endwhile; ?>
        </select>
    </form>

    <?php if ($training && $players): ?>
    <!-- Πληροφορίες Προπόνησης -->
    <div style="background:#f0f7ff; border-radius:8px; padding:14px 18px; margin-bottom:20px; font-size:14px;">
        <strong>📅 <?= date('d/m/Y', strtotime($training['training_date'])) ?></strong>
        &nbsp;|&nbsp; 🕐 <?= substr($training['training_time'],0,5) ?>
        &nbsp;|&nbsp; 🏆 <?= htmlspecialchars($training['team_name']) ?>
        &nbsp;|&nbsp; 📍 <?= htmlspecialchars($training['location']) ?>
        <?php if ($training['notes']): ?>
        &nbsp;|&nbsp; 📝 <?= htmlspecialchars($training['notes']) ?>
        <?php endif; ?>
    </div>

    <form method="POST">
        <input type="hidden" name="training_id" value="<?= $training_id ?>">

        <!-- Γρήγορη Επιλογή Όλων -->
        <div style="margin-bottom:14px; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <span style="font-size:13px; color:#6b7280;">Γρήγορη επιλογή:</span>
            <button type="button" onclick="setAll('present')"  class="btn btn-success btn-sm">✅ Όλοι Παρόντες</button>
            <button type="button" onclick="setAll('absent')"   class="btn btn-danger  btn-sm">❌ Όλοι Απόντες</button>
        </div>

        <table>
            <tr><th>#</th><th>Αθλητής</th><th>Θέση</th><th>Φανέλα</th>
                <th style="text-align:center;">✅ Παρών</th>
                <th style="text-align:center;">❌ Απών</th>
                <th style="text-align:center;">⚠️ Δικαιολογημένος</th>
            </tr>
            <?php $i=1; while ($p = $players->fetch_assoc()):
                $status = $existing[$p['id']] ?? 'absent';
            ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><strong><?= htmlspecialchars($p['last_name']) ?></strong> <?= htmlspecialchars($p['first_name']) ?></td>
                <td><?= htmlspecialchars($p['position']) ?></td>
                <td style="text-align:center;"><?= $p['jersey_number'] ?></td>
                <td style="text-align:center;">
                    <input type="radio" name="players[<?= $p['id'] ?>]" value="present" <?= $status=='present'?'checked':'' ?> class="radio-<?= $p['id'] ?>">
                </td>
                <td style="text-align:center;">
                    <input type="radio" name="players[<?= $p['id'] ?>]" value="absent" <?= $status=='absent'?'checked':'' ?> class="radio-<?= $p['id'] ?>">
                </td>
                <td style="text-align:center;">
                    <input type="radio" name="players[<?= $p['id'] ?>]" value="excused" <?= $status=='excused'?'checked':'' ?> class="radio-<?= $p['id'] ?>">
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div style="margin-top:18px;">
            <button type="submit" name="save_attendance" class="btn btn-success">💾 Αποθήκευση Παρουσιών</button>
        </div>
    </form>

    <?php elseif ($training_id): ?>
        <div class="alert alert-error">❌ Δεν βρέθηκε η προπόνηση ή δεν υπάρχουν αθλητές.</div>
    <?php else: ?>
        <p style="color:#6b7280; text-align:center; padding:30px;">Επιλέξτε προπόνηση από το dropdown για να καταχωρήσετε παρουσίες.</p>
    <?php endif; ?>
</div>
</div>

<script>
function setAll(val) {
    document.querySelectorAll('input[type=radio][value="' + val + '"]').forEach(r => r.checked = true);
}
</script>

<footer>Σύστημα Παρουσιολογίου - Ακαδημία Ποδοσφαίρου &copy; <?= date('Y') ?> | Πανεπιστήμιο Δυτικής Αττικής</footer>
</body></html>
<?php $conn->close(); ?>
