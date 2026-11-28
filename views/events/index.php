<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Eventos</h2>
        <p class="text-muted mb-0">
            <?php if (getUserRole() === 'administrador') : ?>
                Panel de administración para supervisar todos los eventos.
            <?php elseif (getUserRole() === 'organizador') : ?>
                Gestiona tus eventos y controla su estado.
            <?php else : ?>
                Consulta los eventos disponibles y tu información de participación.
            <?php endif; ?>
        </p>
    </div>
    <?php if (userCanManageEvents()) : ?>
        <a class="btn btn-primary" href="index.php?controller=events&action=create">Crear evento</a>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-primary text-white">
            <div class="small text-white-50">Total</div>
            <h3 class="mb-0"><?= (int) ($stats['total'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-warning text-dark">
            <div class="small">Pendientes</div>
            <h3 class="mb-0"><?= (int) ($stats['pendientes'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-success text-white">
            <div class="small">Aprobados</div>
            <h3 class="mb-0"><?= (int) ($stats['aprobados'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-0 bg-info text-white">
            <div class="small">Próximos</div>
            <h3 class="mb-0"><?= (int) ($stats['proximos'] ?? 0) ?></h3>
        </div>
    </div>
</div>

<div class="card p-4 mb-4">
    <form method="get" class="row g-2">
        <input type="hidden" name="controller" value="events">
        <div class="col-md-8">
            <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, lugar o estado" value="<?= htmlspecialchars($search ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Buscar</button>
        </div>
        <div class="col-md-2">
            <a class="btn btn-outline-secondary w-100" href="index.php?controller=events">Limpiar</a>
        </div>
    </form>
</div>

<?php if (empty($events)) : ?>
    <div class="card p-4">
        <p class="mb-0">
            <?php if (getUserRole() === 'asistente') : ?>
                No hay eventos disponibles para mostrar en este momento.
            <?php else : ?>
                No se encontraron eventos con esa búsqueda. Intenta con otro criterio.
            <?php endif; ?>
        </p>
    </div>
<?php else : ?>
    <div class="card p-4 shadow-soft">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Lugar</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event) : ?>
                        <tr>
                            <td><?= htmlspecialchars($event['nombre']) ?></td>
                            <td><?= htmlspecialchars($event['fecha_evento']) ?></td>
                            <td><?= htmlspecialchars($event['lugar']) ?></td>
                            <td><?= htmlspecialchars($event['capacidad']) ?></td>
                            <td><span class="badge-event bg-light text-dark"><?= htmlspecialchars($event['estado']) ?></span></td>
                            <td class="text-end">
                                <?php if (userCanManageEvents()) : ?>
                                    <a class="btn btn-outline-primary btn-sm" href="index.php?controller=events&action=edit&id=<?= (int) $event['id'] ?>">Editar</a>
                                    <form method="post" action="index.php?controller=events&action=destroy" class="d-inline" onsubmit="return confirm('¿Deseas eliminar este evento?');">
                                        <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button>
                                    </form>
                                <?php else : ?>
                                    <span class="text-muted small">Solo visualización</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
