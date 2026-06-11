-- =============================================
-- Σύστημα Παρουσιολογίου - Αθλητική Ακαδημία Ποδοσφαίρου
-- Πανεπιστήμιο Δυτικής Αττικής
-- Τμήμα: Μηχανικών Βιομηχανικής Σχεδίασης και Παραγωγής
-- =============================================

CREATE DATABASE IF NOT EXISTS football_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE football_academy;

-- Πίνακας Ομάδων (π.χ. U12, U15, U17)
CREATE TABLE IF NOT EXISTS teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age_group VARCHAR(20) NOT NULL,
    coach_name VARCHAR(100) NOT NULL
);

-- Πίνακας Αθλητών
CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    team_id INT NOT NULL,
    position VARCHAR(50),
    jersey_number INT,
    parent_phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

-- Πίνακας Προπονήσεων
CREATE TABLE IF NOT EXISTS trainings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    training_date DATE NOT NULL,
    training_time TIME NOT NULL,
    location VARCHAR(100) DEFAULT 'Κεντρικό Γήπεδο',
    notes TEXT,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE
);

-- Πίνακας Παρουσιών
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    training_id INT NOT NULL,
    player_id INT NOT NULL,
    status ENUM('present', 'absent', 'excused') NOT NULL DEFAULT 'absent',
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (training_id) REFERENCES trainings(id) ON DELETE CASCADE,
    FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (training_id, player_id)
);

-- =============================================
-- Δείγματα Δεδομένων
-- =============================================

INSERT INTO teams (name, age_group, coach_name) VALUES
('Ακαδημία U12', 'U12', 'Κώστας Παπαδόπουλος'),
('Ακαδημία U15', 'U15', 'Νίκος Αθανασίου'),
('Ακαδημία U17', 'U17', 'Δημήτρης Καραγιάννης');

INSERT INTO players (first_name, last_name, date_of_birth, team_id, position, jersey_number, parent_phone) VALUES
('Αλέξανδρος', 'Νικολάου', '2012-03-15', 1, 'Επιθετικός', 9, '6901111111'),
('Χρήστος',    'Δημητρίου', '2012-07-22', 1, 'Αμυντικός',  4, '6902222222'),
('Παναγιώτης', 'Κωνσταντίνου', '2013-01-10', 1, 'Τερματοφύλακας', 1, '6903333333'),
('Σταύρος',    'Αντωνίου',  '2012-09-05', 1, 'Χαφ',        8, '6904444444'),
('Μάριος',     'Γεωργίου',  '2009-05-18', 2, 'Επιθετικός', 10, '6905555555'),
('Λευτέρης',   'Παππάς',    '2010-02-28', 2, 'Αμυντικός',  5, '6906666666'),
('Βασίλης',    'Τσαγκαράκης','2009-11-30', 2, 'Χαφ',        6, '6907777777'),
('Θανάσης',    'Μακρής',    '2007-08-14', 3, 'Επιθετικός', 11, '6908888888'),
('Ορέστης',    'Σπανός',    '2008-04-03', 3, 'Αμυντικός',  3, '6909999999'),
('Κίμων',      'Βλάχος',    '2007-12-20', 3, 'Τερματοφύλακας', 1, '6910000000');

INSERT INTO trainings (team_id, training_date, training_time, location, notes) VALUES
(1, '2025-06-02', '17:00:00', 'Κεντρικό Γήπεδο', 'Τεχνική προπόνηση'),
(1, '2025-06-04', '17:00:00', 'Κεντρικό Γήπεδο', 'Τακτική'),
(2, '2025-06-02', '18:30:00', 'Βοηθητικό Γήπεδο', 'Φυσική κατάσταση'),
(2, '2025-06-05', '18:30:00', 'Βοηθητικό Γήπεδο', 'Σουτ στο τέρμα'),
(3, '2025-06-03', '19:00:00', 'Κεντρικό Γήπεδο', 'Παιχνίδι 7vs7'),
(3, '2025-06-06', '19:00:00', 'Κεντρικό Γήπεδο', 'Προετοιμασία αγώνα');

INSERT INTO attendance (training_id, player_id, status) VALUES
(1, 1, 'present'), (1, 2, 'present'), (1, 3, 'absent'), (1, 4, 'excused'),
(2, 1, 'present'), (2, 2, 'absent'), (2, 3, 'present'), (2, 4, 'present'),
(3, 5, 'present'), (3, 6, 'present'), (3, 7, 'absent'),
(4, 5, 'excused'), (4, 6, 'present'), (4, 7, 'present'),
(5, 8, 'present'), (5, 9, 'present'), (5, 10, 'present'),
(6, 8, 'absent'),  (6, 9, 'present'), (6, 10, 'excused');
