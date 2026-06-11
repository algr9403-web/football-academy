<?php
// =============================================
// Σύνδεση με τη Βάση Δεδομένων
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'football_academy');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("<div style='color:red;padding:20px;font-family:sans-serif;'>
        ❌ <strong>Σφάλμα σύνδεσης με τη βάση δεδομένων:</strong><br>" 
        . $conn->connect_error . 
        "<br><br>Βεβαιωθείτε ότι το XAMPP τρέχει και έχετε εκτελέσει το <code>database.sql</code>.</div>");
}
?>
