<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Ακαδημία Ποδοσφαίρου' ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #333; }

        /* NAV */
        nav {
            background: linear-gradient(135deg, #1a3c6e, #2563b0);
            padding: 0 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        nav .logo {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            padding: 15px 0;
            margin-right: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        nav .logo span { font-size: 28px; }
        nav a {
            color: #cde4ff;
            text-decoration: none;
            padding: 18px 16px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.2s, color 0.2s;
            border-bottom: 3px solid transparent;
        }
        nav a:hover, nav a.active {
            color: #fff;
            border-bottom-color: #f59e0b;
            background: rgba(255,255,255,0.08);
        }

        /* MAIN CONTAINER */
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }

        /* CARDS */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.1);
            padding: 25px 30px;
            margin-bottom: 25px;
        }
        .card h2 { color: #1a3c6e; margin-bottom: 18px; font-size: 20px; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #1a3c6e; color: #fff; padding: 11px 14px; text-align: left; }
        td { padding: 10px 14px; border-bottom: 1px solid #e8eaf0; }
        tr:hover td { background: #f5f8ff; }

        /* BADGES */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-present  { background: #d1fae5; color: #065f46; }
        .badge-absent   { background: #fee2e2; color: #991b1b; }
        .badge-excused  { background: #fef3c7; color: #92400e; }
        .badge-u12 { background: #dbeafe; color: #1e40af; }
        .badge-u15 { background: #ede9fe; color: #5b21b6; }
        .badge-u17 { background: #fce7f3; color: #9d174d; }

        /* FORMS */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 6px; color: #374151; font-size: 14px; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 9px 12px;
            border: 1px solid #d1d5db; border-radius: 6px;
            font-size: 14px; font-family: inherit;
            transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none; border-color: #2563b0;
            box-shadow: 0 0 0 3px rgba(37,99,176,0.1);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        /* BUTTONS */
        .btn {
            padding: 9px 20px; border: none; border-radius: 6px;
            font-size: 14px; font-weight: 600; cursor: pointer;
            text-decoration: none; display: inline-block;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn:hover { opacity: 0.88; transform: translateY(-1px); }
        .btn-primary { background: #2563b0; color: #fff; }
        .btn-success { background: #059669; color: #fff; }
        .btn-danger  { background: #dc2626; color: #fff; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }

        /* ALERTS */
        .alert { padding: 12px 18px; border-radius: 7px; margin-bottom: 18px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #059669; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; }

        /* STAT BOXES */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); gap: 16px; margin-bottom: 25px; }
        .stat-box { background: #fff; border-radius: 10px; padding: 20px; text-align: center; box-shadow: 0 1px 6px rgba(0,0,0,0.09); }
        .stat-box .number { font-size: 36px; font-weight: 700; color: #2563b0; }
        .stat-box .label  { font-size: 13px; color: #6b7280; margin-top: 4px; }

        footer { text-align: center; padding: 20px; color: #9ca3af; font-size: 12px; margin-top: 10px; }
    </style>
</head>
<body>
<nav>
    <div class="logo"><span>⚽</span> Ακαδημία Ποδοσφαίρου</div>
    <a href="index.php"       class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>">🏠 Αρχική</a>
    <a href="players.php"     class="<?= basename($_SERVER['PHP_SELF'])=='players.php'?'active':'' ?>">👤 Αθλητές</a>
    <a href="trainings.php"   class="<?= basename($_SERVER['PHP_SELF'])=='trainings.php'?'active':'' ?>">📅 Προπονήσεις</a>
    <a href="attendance.php"  class="<?= basename($_SERVER['PHP_SELF'])=='attendance.php'?'active':'' ?>">✅ Παρουσιολόγιο</a>
    <a href="stats.php"       class="<?= basename($_SERVER['PHP_SELF'])=='stats.php'?'active':'' ?>">📊 Στατιστικά</a>
</nav>
