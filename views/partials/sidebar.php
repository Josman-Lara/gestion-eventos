<div class="sidebar-panel d-flex flex-column gap-2 p-2 rounded-4 shadow-soft" style="background: linear-gradient(180deg, rgba(30,41,59,.95) 0%, rgba(15,23,42,.95) 100%); min-height: 100%; border: 1px solid rgba(255,255,255,.08);">
    <div class="d-flex align-items-center justify-content-center mb-2">
        <span class="sidebar-toggle btn btn-outline-light btn-sm">☰</span>
    </div>
    <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=home" title="Inicio">
        <span>🏠</span>
    </a>
    <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=home&action=about" title="Acerca de">
        <span>ℹ️</span>
    </a>
    <?php if (!empty($_SESSION['user_id'] ?? null)) : ?>
        <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=events" title="Eventos">
            <span>🗓️</span>
        </a>
        <?php if (userCanManageEvents()) : ?>
            <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=events&action=create" title="Crear evento">
                <span>➕</span>
            </a>
        <?php endif; ?>
        <?php if (userCanViewAllEvents()) : ?>
            <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=events" title="Ver todos">
                <span>👁️</span>
            </a>
        <?php endif; ?>
    <?php else : ?>
        <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=auth&action=login" title="Iniciar sesión">
            <span>🔐</span>
        </a>
        <a class="btn btn-outline-light btn-sm w-100 p-2 text-center" href="index.php?controller=auth&action=register" title="Registrarse">
            <span>✍️</span>
        </a>
    <?php endif; ?>
</div>
