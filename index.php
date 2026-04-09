<?php
$appName = "Web Test PHP";
$status = "Berhasil";
$serverTime = date("d M Y, H:i:s");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        :root {
            --bg: linear-gradient(135deg, #f4efe6 0%, #dce8f2 100%);
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --accent: #0f766e;
            --accent-soft: #ccfbf1;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: min(100%, 640px);
            background: var(--card);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.12);
        }

        .badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--accent-soft);
            color: var(--accent);
            font-weight: 700;
            font-size: 14px;
        }

        h1 {
            margin: 18px 0 12px;
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.1;
        }

        p {
            margin: 0 0 16px;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .info {
            margin-top: 24px;
            padding: 18px 20px;
            border-radius: 18px;
            background: #f8fafc;
        }

        .info strong {
            color: var(--text);
        }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">PHP Aktif</span>
        <h1><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p>Halaman ini dibuat sebagai tampilan web test sederhana menggunakan PHP.</p>

        <section class="info">
            <p><strong>Status:</strong> <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Waktu server:</strong> <?= htmlspecialchars($serverTime, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Pesan:</strong> Jika halaman ini tampil, berarti file PHP berhasil dijalankan.</p>
        </section>
    </main>
</body>
</html>
