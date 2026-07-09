<div class="d-flex justify-content-center align-items-center min-vh-75 py-5">
    <div class="card p-5 hero-card text-center shadow-soft" style="max-width: 900px; width: 100%;">
        <h1 class="display-6 fw-bold mb-3">Sistema de gestión de eventos</h1>
        <p class="lead mb-4 px-2">Organiza tus eventos de manera sencilla, rápida y profesional. Registra usuarios, gestiona actividades y mantén todo bajo control.</p>
        <div class="d-flex gap-2 flex-wrap justify-content-center">
            <?php if (!empty($_SESSION['user_id'] ?? null)) : ?>
                <a class="btn btn-light text-primary" href="index.php?controller=events">Ir a eventos</a>
                <?php if (userCanManageEvents()) : ?>
                    <a class="btn btn-outline-light" href="index.php?controller=events&action=create">Crear nuevo evento</a>
                <?php endif; ?>
            <?php else : ?>
                <a class="btn btn-light text-primary" href="index.php?controller=auth&action=register">Crear cuenta</a>
                <a class="btn btn-outline-light" href="index.php?controller=auth&action=login">Iniciar sesión</a>
            <?php endif; ?>
        </div>
        <?php if (!empty($_SESSION['user_id'] ?? null)) : ?>
            <div class="mt-4 text-start border-top pt-3">
                <p class="mb-2 text-muted">
                    <strong>Rol actual:</strong> <?= htmlspecialchars(getRoleLabel()) ?>
                </p>
                <?php if (getUserRole() === 'administrador') : ?>
                    <p class="mb-0 text-muted">Tienes acceso completo para supervisar todos los eventos y sus estados.</p>
                <?php elseif (getUserRole() === 'organizador') : ?>
                    <p class="mb-0 text-muted">Puedes crear y administrar tus propios eventos desde este panel.</p>
                <?php else : ?>
                    <p class="mb-0 text-muted">Tu acceso es de consulta, con permisos limitados para revisar la información disponible.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

