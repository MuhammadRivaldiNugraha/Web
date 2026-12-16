<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = new mysqli('localhost', 'root', '', 'pustaka_desa');
$db->set_charset('utf8mb4');

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function tampil_atas($judul = 'Pustaka Desa')
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?></title>

    <style>
        :root {
            --bg: #eaf3ff;
            --surface: #ffffff;
            --ink: #183153;
            --muted: #526b88;
            --line: #cbdcf0;
            --accent: #1565c0;
            --warn: #b3261e;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font: 16px/1.5 Georgia, "Times New Roman", serif;
        }

        .wrap {
            max-width: 960px;
            margin: 0 auto;
            padding: 28px 18px 60px;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 20px;
        }

        .user { display: flex; align-items: center; gap: 12px; font-size: 15px; }
        .user form { margin: 0; }
        .panel.narrow { max-width: 420px; margin-left: auto; margin-right: auto; }

        h1 { font-size: 34px; margin: 0; }
        h1 a { color: inherit; text-decoration: none; }
        h2 { margin: 0 0 14px; }

        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .stats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .stat {
            min-width: 130px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 10px 16px;
        }

        .stat b { display: block; font-size: 26px; }
        .stat span { color: var(--muted); font-size: 14px; }

        label {
            display: block;
            font-size: 14px;
            margin: 12px 0 4px;
        }

        input[type=text],
        input[type=number],
        input[type=password],
        input[type=search] {
            width: 100%;
            font: inherit;
            padding: 9px 11px;
            border: 1px solid var(--line);
            border-radius: 4px;
        }

        .form-act { display: flex; gap: 10px; margin-top: 18px; }

        .btn {
            display: inline-block;
            font: inherit;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            color: var(--ink);
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 4px;
            padding: 7px 14px;
        }

        .btn.primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn.danger {
            color: var(--warn);
            border-color: var(--warn);
        }

        .btn.sm { padding: 3px 10px; font-size: 14px; }

        .bar { display: flex; gap: 10px; margin-bottom: 14px; }
        .bar input { flex: 1; }

        .tablebox { overflow-x: auto; }

        table { width: 100%; min-width: 560px; border-collapse: collapse; }

        th {
            text-align: left;
            font-size: 14px;
            color: var(--muted);
            padding: 8px 10px;
            border-bottom: 2px solid var(--ink);
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }

        .sub { color: var(--muted); font-size: 14px; }
        .low { color: #a65f00; font-size: 13px; }
        .acts { display: flex; gap: 6px; justify-content: flex-end; }
        .acts form { margin: 0; }
        .empty { text-align: center; color: var(--muted); padding: 30px 10px; }

        .pesan, .error {
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
        }

        .pesan {
            background: #dbeafe;
            border: 1px solid var(--accent);
            color: #183153;
        }

        .error {
            background: #fff4f2;
            border: 1px solid var(--warn);
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <h1><a href="index.php">Pustaka Desa</a></h1>
        <?php if (!empty($_SESSION['pengguna_id'])): ?>
        <div class="user">
            <span>Halo, <strong><?= e($_SESSION['pengguna_nama'] ?? '') ?></strong></span>
            <form method="post" action="logout.php">
                <?= csrf_input() ?>
                <button class="btn sm" type="submit">Keluar</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
<?php
}

function tampil_bawah()
{
    ?>
</div>
</body>
</html>
<?php
}
