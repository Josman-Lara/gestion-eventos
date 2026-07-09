<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h2 class="mb-2">Editar evento</h2>
            <p class="text-muted">Actualiza los datos para mantener la información del evento al día.</p>
            <form method="post" action="index.php?controller=events&action=update">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int) ($event['id'] ?? 0) ?>">
                <div class="mb-3">
                    <label class="form-label">Nombre del evento</label>
                    <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($event['nombre'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($event['descripcion'] ?? '') ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha_evento" class="form-control" value="<?= htmlspecialchars($event['fecha_evento'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lugar</label>
                        <input type="text" name="lugar" class="form-control" value="<?= htmlspecialchars($event['lugar'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Capacidad</label>
                        <input type="number" name="capacidad" class="form-control" min="1" value="<?= (int) ($event['capacidad'] ?? 0) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Pendiente" <?= ($event['estado'] ?? '') === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                            <option value="Aprobado" <?= ($event['estado'] ?? '') === 'Aprobado' ? 'selected' : '' ?>>Aprobado</option>
                            <option value="Cancelado" <?= ($event['estado'] ?? '') === 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary">Actualizar evento</button>
                <a class="btn btn-secondary ms-2" href="index.php?controller=events">Cancelar</a>
            </form>
        </div>
    </div>
</div>
