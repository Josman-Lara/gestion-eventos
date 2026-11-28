<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: dark;
            --page: #050c18;
            --surface: #0d1a2b;
            --surface-raised: #12243a;
            --stroke: rgba(148, 180, 216, .15);
            --text: #eaf3ff;
            --muted: #9bb0ca;
            --blue: #208cff;
            --cyan: #42d8f5;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--text);
            font-family: Inter, "Segoe UI", system-ui, sans-serif;
            background:
                radial-gradient(ellipse at 82% 0%, rgba(14, 116, 214, .17), transparent 34%),
                radial-gradient(ellipse at 8% 38%, rgba(8, 145, 178, .08), transparent 28%),
                linear-gradient(145deg, #030712 0%, #091629 55%, #050d18 100%);
        }
        .navbar {
            min-height: 72px;
            border-bottom: 1px solid var(--stroke);
            box-shadow: 0 12px 32px rgba(0,0,0,.24);
            backdrop-filter: blur(14px);
        }
        .navbar-brand {
            color: #f8fbff !important;
            font-weight: 750;
            letter-spacing: .02em;
        }
        .card {
            color: var(--text);
            background: linear-gradient(155deg, rgba(17, 35, 57, .97), rgba(10, 23, 39, .97));
            border: 1px solid var(--stroke);
            border-radius: 18px;
            box-shadow: 0 20px 48px rgba(0,0,0,.20);
        }
        .card * { color: inherit; }
        .text-muted, .text-secondary { color: var(--muted) !important; }
        .form-control, .form-select {
            color: var(--text);
            background: rgba(5, 14, 27, .84);
            border: 1px solid rgba(148, 180, 216, .22);
            border-radius: 11px;
        }
        .form-control::placeholder { color: #7f96b2; }
        .form-control:focus, .form-select:focus {
            color: var(--text);
            background: #09182b;
            border-color: var(--cyan);
            box-shadow: 0 0 0 .2rem rgba(66, 216, 245, .13);
        }
        .btn {
            border-radius: 10px;
            font-weight: 600;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 9px 22px rgba(32,140,255,.16); }
        .btn-primary {
            color: white;
            background: linear-gradient(100deg, #087bd7, #1262c4);
            border-color: #1688e6;
        }
        .btn-primary:hover { color: white; background: #0969b7; border-color: #31a6f0; }
        .btn-outline-light { border-color: rgba(219,234,254,.28); }
        .hero-card {
            position: relative;
            overflow: hidden;
            color: #f8fbff;
            background: linear-gradient(125deg, #0c1b31 0%, #123d70 58%, #075985 100%);
            border: 1px solid rgba(93, 200, 255, .24);
        }
        .hero-card::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background:
                linear-gradient(115deg, rgba(255,255,255,.07), transparent 52%),
                repeating-linear-gradient(135deg, transparent 0 28px, rgba(125,211,252,.035) 29px 30px);
        }
        .hero-card > * { position: relative; z-index: 1; }
        .badge-event { font-size: .78rem; padding: .42rem .68rem; border-radius: 999px; }
        .table { color: var(--text); border-collapse: separate; border-spacing: 0 7px; margin-bottom: 0; }
        .table thead th {
            color: #9db7d4;
            border: 0;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            padding: .65rem .75rem;
        }
        .table tbody td {
            color: var(--text);
            background: rgba(18, 37, 60, .88);
            border-top: 1px solid rgba(148,180,216,.06);
            border-bottom: 1px solid rgba(148,180,216,.06);
            padding: .9rem .75rem;
            vertical-align: middle;
        }
        .table tbody tr td:first-child {
            border-left: 1px solid rgba(148,180,216,.08);
            border-radius: 11px 0 0 11px;
        }
        .table tbody tr td:last-child {
            border-right: 1px solid rgba(148,180,216,.08);
            border-radius: 0 11px 11px 0;
        }
        .shadow-soft { box-shadow: 0 16px 40px rgba(0,0,0,.22); }
        .alert-info {
            color: #dff7ff;
            background: rgba(14,116,144,.18);
            border: 1px solid rgba(56,189,248,.24);
        }
        .container.py-4 { flex: 1 0 auto; }
        .layout-shell { position: relative; }
        .sidebar-shell { position: fixed; top: 90px; left: 16px; z-index: 1000; }
        .sidebar-panel {
            width: 66px;
            min-height: 100%;
            overflow: hidden;
            white-space: nowrap;
            background: linear-gradient(180deg, rgba(17,37,61,.97), rgba(7,18,33,.97)) !important;
            border: 1px solid var(--stroke) !important;
            transition: width .22s ease;
        }
        .sidebar-shell:hover .sidebar-panel, .sidebar-panel:hover { width: 210px; }
        .sidebar-label { opacity: 0; transition: opacity .18s ease; }
        .sidebar-shell:hover .sidebar-label, .sidebar-panel:hover .sidebar-label { opacity: 1; }
        .sidebar-title { opacity: 1; }
        .sidebar-toggle {
            width: 40px; height: 40px; flex-shrink: 0;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 11px;
        }
        .main-content-area { margin-left: 102px; display: flex; justify-content: center; }
        .main-content-area > div { width: 100%; max-width: 1080px; }
        footer {
            margin-top: auto;
            color: var(--muted);
            background: rgba(3,10,20,.82);
            border-top: 1px solid var(--stroke);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
        @media (max-width: 991.98px) {
            .sidebar-shell { position: static; }
            .sidebar-panel { width: 100%; overflow: visible; }
            .sidebar-label { opacity: 1; }
            .main-content-area { margin-left: 0; }
        }
    </style></head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, #0f172a 0%, #2563eb 100%);">
    <div class="container">
        <a class="navbar-brand" href="index.php?controller=home">Gestión de Eventos</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <a class="btn btn-outline-light btn-sm" href="index.php?controller=home">Inicio</a>
            <a class="btn btn-outline-light btn-sm" href="index.php?controller=home&action=about">Acerca de</a>
            <?php if (!empty($_SESSION['user_id'] ?? null)) : ?>
                <span class="navbar-text text-white me-2">Hola, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></span>
                <form method="post" action="index.php?controller=auth&action=logout" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-outline-light btn-sm" type="submit">Cerrar sesión</button>
                </form>
            <?php else : ?>
                <a class="btn btn-outline-light btn-sm" href="index.php?controller=auth&action=login">Iniciar sesión</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container py-4">
    <?php if (!empty($message)) : ?>
        <div class="alert alert-info rounded-4 border-0 shadow-sm"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="layout-shell">
        <div class="sidebar-shell">
            <?php include __DIR__ . '/partials/sidebar.php'; ?>
        </div>
        <div class="main-content-area">
            <div>
                <?php $viewName = $view ?? 'home/index'; include __DIR__ . '/' . $viewName . '.php'; ?>
            </div>
        </div>
    </div>
</div>

<footer class="py-4" style="background: #0f172a; color: #f8fafc;">
    <div class="container text-center">
        <p class="mb-0">Sistema de Gestión de Eventos © 2026 — Práctica desarrollada con PHP y MySQL</p>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</body>
</html>
