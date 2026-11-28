<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #020617 0%, #0f172a 45%, #111827 100%); color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; min-height: 100vh; display: flex; flex-direction: column; }
        .card { border: 1px solid rgba(255,255,255,.10); background: rgba(15, 23, 42, 0.96); box-shadow: 0 18px 40px rgba(2, 8, 23, 0.35); border-radius: 20px; }
        .card, .card * { color: #f8fafc; }
        .card .form-control,
        .card .form-select,
        .card .form-control::placeholder,
        .card .form-select option {
            color: #f8fafc;
            background-color: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255,255,255,.15);
        }
        .card .form-control:focus,
        .card .form-select:focus {
            color: #f8fafc;
            background-color: rgba(15, 23, 42, 0.95);
            border-color: #60a5fa;
            box-shadow: 0 0 0 .2rem rgba(96, 165, 250, .25);
        }
        .card .form-control:-webkit-autofill,
        .card .form-control:-webkit-autofill:hover,
        .card .form-control:-webkit-autofill:focus,
        .card .form-select:-webkit-autofill,
        .card .form-select:-webkit-autofill:hover,
        .card .form-select:-webkit-autofill:focus {
            -webkit-text-fill-color: #f8fafc;
            -webkit-box-shadow: 0 0 0px 1000px rgba(15, 23, 42, 0.95) inset;
            border-color: #60a5fa;
        }
        .navbar-brand { font-weight: 700; letter-spacing: .5px; color: #f8fafc; }
        .navbar-dark { box-shadow: 0 8px 24px rgba(2, 8, 23, 0.35); }
        .hero-card { background: linear-gradient(135deg, #111827 0%, #1d4ed8 45%, #4f46e5 100%); color: #ffffff; position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,.10); }
        .hero-card::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.15), rgba(255,255,255,0)), url('https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80') center/cover; opacity: .18; }
        .hero-card::after { content: ''; position: absolute; inset: auto -20px -20px auto; width: 180px; height: 180px; background: rgba(255,255,255,.10); border-radius: 50%; }
        .hero-card > * { position: relative; z-index: 1; }
        .badge-event { font-size: .8rem; padding: .45rem .7rem; border-radius: 999px; }
        .btn { border-radius: 999px; transition: transform .2s ease, box-shadow .2s ease, background .2s ease; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(59, 130, 246, 0.25); }
        .table { border-collapse: separate; border-spacing: 0 10px; }
        .table thead th { border: 0; color: #cbd5e1; font-weight: 700; }
        .table tbody td { background: rgba(30, 41, 59, 0.90); border-top: 0; padding: 14px 12px; color: #f8fafc; }
        .table tbody tr td:first-child { border-radius: 12px 0 0 12px; }
        .table tbody tr td:last-child { border-radius: 0 12px 12px 0; }
        .list-group-item { border: 0; padding-left: 0; background: transparent; color: #f8fafc; }
        .shadow-soft { box-shadow: 0 12px 30px rgba(2, 8, 23, 0.28); }
        .alert-info { background: rgba(30, 64, 175, 0.30); color: #eff6ff; border: 1px solid rgba(147, 197, 253, 0.35); }
        .container.py-4 { flex: 1 0 auto; }
        .layout-shell { position: relative; }
        .sidebar-shell { position: fixed; top: 90px; left: 16px; z-index: 1000; }
        .sidebar-panel { width: 74px; overflow: hidden; transition: width .25s ease; white-space: nowrap; min-height: 100%; }
        .sidebar-shell:hover .sidebar-panel, .sidebar-panel:hover { width: 220px; }
        .sidebar-label { opacity: 0; transition: opacity .2s ease; }
        .sidebar-shell:hover .sidebar-label, .sidebar-panel:hover .sidebar-label { opacity: 1; }
        .sidebar-title { opacity: 1; transition: opacity .2s ease; }
        .sidebar-shell:hover .sidebar-title, .sidebar-panel:hover .sidebar-title { opacity: 1; }
        .sidebar-toggle { width: 42px; height: 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 12px; flex-shrink: 0; }
        .main-content-area { margin-left: 110px; display: flex; justify-content: center; }
        .main-content-area > div { width: 100%; max-width: 980px; }
        footer { border-top: 1px solid rgba(255,255,255,.08); background: rgba(2, 8, 23, 0.95); margin-top: auto; }
        @media (max-width: 991.98px) {
            .sidebar-shell { position: static; }
            .sidebar-panel { width: 100%; overflow: visible; }
            .sidebar-label { opacity: 1; }
        }
    </style>
</head>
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
