<?php
$pageTitle = 'Στατιστικά - Ακαδημία Ποδοσφαίρου';
require 'config.php';
require 'header.php';

// Στατιστικά ανά αθλητή
$player_stats = $conn->query("
    SELECT p.first_name, p.last_name, p.position, p.jersey_number,
           tm.name AS team_name, tm.age_group,
           COUNT(a.id) AS total,
           SUM(a.status='present')  AS present,
           SUM(a.status='absent')   AS absent,
           SUM(a.status='excused')  AS excused,
           ROUND(SUM(a.status='present') / NULLIF(COUNT(a.id),0) * 100, 1) AS pct
    FROM players p
    JOIN teams tm ON p.team_id=tm.id
    LEFT JOIN attendance a ON a.player_id=p.id
    GROUP BY p.id
    ORDER BY pct DESC, p.last_name
");

// Στατιστικά ανά ομάδα
$team_stats = $conn->query("
    SELECT tm.name, tm.age_group, tm.coach_name,
           COUNT(DISTINCT p.id) AS player_count,
           COUNT(DISTINCT tr.id) AS training_count,
           SUM(a.status='present') AS total_present,
           COUNT(a.id) AS total_att,
           ROUND(SUM(a.status='present') / NULLIF(COUNT(a.id),0) * 100, 1) AS pct
    FROM teams tm
    LEFT JOIN players p ON p.team_id=tm.id
    LEFT JOIN trainings tr ON tr.team_id=tm.id
    LEFT JOIN attendance a ON a.training_id=tr.id
    GROUP BY tm.id
    ORDER BY tm.name
");
?>
<div class="container">

<!-- Στατιστικά Ομάδων -->
<div class="card">
    <h2>🏆 Στατιστικά ανά Ομάδα</h2>
    <table>
        <tr><th>Ομάδα</th><th>Προπονητής</th><th>Αθλητές</th><th>Προπονήσεις</th><th>% Παρουσίας</th></tr>
        <?php while ($t = $team_stats->fetch_assoc()): ?>
        <tr>
            <td><span class="badge badge-<?= strtolower($t['age_group']) ?>"><?= htmlspecialchars($t['name']) ?></span></td>
            <td><?= htmlspecialchars($t['coach_name']) ?></td>
            <td style="text-align:center;"><?= $t['player_count'] ?></td>
            <td style="text-align:center;"><?= $t['training_count'] ?></td>
            <td>
                <?php $pct = $t['pct'] ?? 0; ?>
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex:1; background:#e5e7eb; border-radius:20px; height:10px;">
                        <div style="width:<?= $pct ?>%; background:<?= $pct>=75?'#059669':($pct>=50?'#f59e0b':'#dc2626') ?>; height:10px; border-radius:20px;"></div>
                    </div>
                    <span style="font-weight:600; width:42px; text-align:right;"><?= $pct ?>%</span>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Στατιστικά Αθλητών -->
<div class="card">
    <h2>👤 Στατιστικά Παρουσίας ανά Αθλητή</h2>
    <table>
        <tr><th>Αθλητής</th><th>Ομάδα</th><th>Θέση</th><th style="text-align:center;">✅</th><th style="text-align:center;">❌</th><th style="text-align:center;">⚠️</th><th>% Παρουσίας</th></tr>
        <?php while ($p = $player_stats->fetch_assoc()):
            $pct = $p['pct'] ?? 0;
            $color = $pct >= 75 ? '#059669' : ($pct >= 50 ? '#f59e0b' : '#dc2626');
        ?>
        <tr>
            <td><strong><?= htmlspecialchars($p['last_name']) ?></strong> <?= htmlspecialchars($p['first_name']) ?>
                <span style="color:#9ca3af; font-size:12px;">#<?= $p['jersey_number'] ?></span>
            </td>
            <td><span class="badge badge-<?= strtolower($p['age_group']) ?>"><?= htmlspecialchars($p['team_name']) ?></span></td>
            <td><?= htmlspecialchars($p['position']) ?></td>
            <td style="text-align:center; color:#059669; font-weight:600;"><?= $p['present'] ?></td>
            <td style="text-align:center; color:#dc2626; font-weight:600;"><?= $p['absent'] ?></td>
            <td style="text-align:center; color:#d97706; font-weight:600;"><?= $p['excused'] ?></td>
            <td>
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="flex:1; background:#e5e7eb; border-radius:20px; height:10px; min-width:80px;">
                        <div style="width:<?= $pct ?>%; background:<?= $color ?>; height:10px; border-radius:20px;"></div>
                    </div>
                    <span style="font-weight:700; color:<?= $color ?>; width:42px; text-align:right;"><?= $pct ?>%</span>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <p style="margin-top:12px; font-size:12px; color:#9ca3af;">
        🟢 ≥75% &nbsp; 🟡 50–74% &nbsp; 🔴 &lt;50%
    </p>
</div>

</div>
<footer>Σύστημα Παρουσιολογίου - Ακαδημία Ποδοσφαίρου &copy; <?= date('Y') ?> | Πανεπιστήμιο Δυτικής Αττικής</footer>
</body></html>
<?php $conn->close(); ?>
