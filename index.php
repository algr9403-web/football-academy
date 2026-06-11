<?php
$pageTitle = 'Αρχική - Ακαδημία Ποδοσφαίρου';
require 'config.php';
require 'header.php';

// Στατιστικά dashboard
$total_players   = $conn->query("SELECT COUNT(*) AS c FROM players")->fetch_assoc()['c'];
$total_teams     = $conn->query("SELECT COUNT(*) AS c FROM teams")->fetch_assoc()['c'];
$total_trainings = $conn->query("SELECT COUNT(*) AS c FROM trainings")->fetch_assoc()['c'];
$total_present   = $conn->query("SELECT COUNT(*) AS c FROM attendance WHERE status='present'")->fetch_assoc()['c'];

// Τελευταίες 5 προπονήσεις
$recent = $conn->query("
    SELECT t.training_date, t.training_time, t.location, tm.name AS team_name,
           COUNT(a.id) AS recorded
    FROM trainings t
    JOIN teams tm ON t.team_id = tm.id
    LEFT JOIN attendance a ON a.training_id = t.id
    GROUP BY t.id
    ORDER BY t.training_date DESC, t.training_time DESC
    LIMIT 5
");
?>
<div class="container">

    <div class="stats-grid">
        <div class="stat-box">
            <div class="number"><?= $total_players ?></div>
            <div class="label">👤 Αθλητές</div>
        </div>
        <div class="stat-box">
            <div class="number"><?= $total_teams ?></div>
            <div class="label">🏆 Ομάδες</div>
        </div>
        <div class="stat-box">
            <div class="number"><?= $total_trainings ?></div>
            <div class="label">📅 Προπονήσεις</div>
        </div>
        <div class="stat-box">
            <div class="number"><?= $total_present ?></div>
            <div class="label">✅ Παρουσίες</div>
        </div>
    </div>

    <div class="card">
        <h2>📋 Πρόσφατες Προπονήσεις</h2>
        <table>
            <tr><th>Ημερομηνία</th><th>Ώρα</th><th>Ομάδα</th><th>Τοποθεσία</th><th>Καταγεγραμμένες Παρουσίες</th><th></th></tr>
            <?php while ($row = $recent->fetch_assoc()): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($row['training_date'])) ?></td>
                <td><?= substr($row['training_time'], 0, 5) ?></td>
                <td><?= htmlspecialchars($row['team_name']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= $row['recorded'] ?></td>
                <td><a href="attendance.php" class="btn btn-primary btn-sm">Παρουσιολόγιο</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card" style="text-align:center; padding:20px;">
        <h2 style="margin-bottom:14px;">Γρήγορες Ενέργειες</h2>
        <a href="players.php?action=add" class="btn btn-success" style="margin:5px;">➕ Νέος Αθλητής</a>
        <a href="trainings.php?action=add" class="btn btn-primary" style="margin:5px;">📅 Νέα Προπόνηση</a>
        <a href="attendance.php" class="btn btn-primary" style="margin:5px; background:#7c3aed;">✅ Καταγραφή Παρουσιών</a>
        <a href="stats.php" class="btn btn-primary" style="margin:5px; background:#0891b2;">📊 Στατιστικά</a>
    </div>

</div>
<footer>Σύστημα Παρουσιολογίου - Ακαδημία Ποδοσφαίρου &copy; <?= date('Y') ?> | Πανεπιστήμιο Δυτικής Αττικής</footer>
</body></html>
<?php $conn->close(); ?>
