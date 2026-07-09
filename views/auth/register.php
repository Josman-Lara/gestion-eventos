<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <h2 class="mb-3">Registro de usuario</h2>
            <p class="text-muted">Crea tu cuenta para comenzar a gestionar eventos y mantener todo organizado.</p>
            <form method="post" action="index.php?controller=auth&action=register">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmar contraseña</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button class="btn btn-success w-100">Registrar</button>
            </form>
            <p class="mt-3 mb-0"><a href="index.php?controller=auth&action=login">Volver al login</a></p>
        </div>
    </div>
</div>
