<?php
/** @var array $events */
/** @var array $stats */
/** @var string $search */
$metrics = [
    ['label' => 'Total de eventos', 'value' => $stats['total'] ?? 0, 'tone' => '#60a5fa', 'mark' => '01'],
    ['label' => 'Pendientes', 'value' => $stats['pendientes'] ?? 0, 'tone' => '#fbbf24', 'mark' => '02'],
    ['label' => 'Aprobados', 'value' => $stats['aprobados'] ?? 0, 'tone' => '#34d399', 'mark' => '03'],
    ['label' => 'Próximos', 'value' => $stats['proximos'] ?? 0, 'tone' => '#22d3ee', 'mark' => '04'],
];
?>
<section class="mb-4">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <p class="text-uppercase small fw-semibold mb-2" style="color:#67d7f5; letter-spacing:.18em;">EVENT OPERATIONS / CONTROL CENTER</p>
            <h1 class="display-6 fw-bold mb-2">Gestión de eventos</h1>
            <p class="text-muted mb-0">
                <?php if (getUserRole() === 'administrador') : ?>
                    Supervisión general de los eventos registrados.
                <?php elseif (getUserRole() === 'organizador') : ?>
                    Administra tus eventos y consulta su estado.
                <?php else : ?>
                    Consulta los eventos disponibles.
                <?php endif; ?>
            </p>
        </div>
        <?php if (userCanManageEvents()) : ?>
            <a class="btn btn-primary px-4 py-2" href="index.php?controller=events&action=create">+ Crear evento</a>
        <?php endif; ?>
    </div>
</section>

<div class="row g-3 mb-4">
    <?php foreach ($metrics as $metric) : ?>
        <div class="col-6 col-xl-3">
            <article class="card h-100 p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small text-muted"><?= htmlspecialchars($metric['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="small fw-semibold" style="color:<?= htmlspecialchars($metric['tone'], ENT_QUOTES, 'UTF-8') ?>;"><?= htmlspecialchars($metric['mark'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="d-flex align-items-end justify-content-between">
                    <strong class="display-5 fw-semibold"><?= (int) $metric['value'] ?></strong>
                    <span class="rounded-circle mb-2" style="width:9px;height:9px;background:<?= htmlspecialchars($metric['tone'], ENT_QUOTES, 'UTF-8') ?>;box-shadow:0 0 18px <?= htmlspecialchars($metric['tone'], ENT_QUOTES, 'UTF-8') ?>;"></span>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>

<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <p class="small text-uppercase fw-semibold mb-1" style="color:#67d7f5;letter-spacing:.14em;">DATA EXPLORER</p>
            <h2 class="h5 mb-0">Buscar eventos</h2>
        </div>
        <span class="small text-muted">Filtra por nombre, lugar o estado</span>
    </div>
    <form method="get" class="row g-2">
        <input type="hidden" name="controller" value="events">
        <div class="col-md-8">
            <label class="visually-hidden" for="event-search">Buscar eventos</label>
            <input id="event-search" type="search" name="search" class="form-control py-2" placeholder="Ej. conferencia, auditorio, aprobado..." value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100 py-2" type="submit">Buscar</button>
        </div>
        <div class="col-md-2">
            <a class="btn btn-outline-secondary w-100 py-2" href="index.php?controller=events">Limpiar</a>
        </div>
    </form>
</div>

<?php if (empty($events)) : ?>
    <div class="card p-4 p-md-5 text-center">
        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width:58px;height:58px;background:rgba(56,189,248,.10);color:#67e8f9;font-size:1.4rem;">⌕</div>
        <h2 class="h5 mb-2">No hay eventos para mostrar</h2>
        <p class="text-muted mb-0">
            <?php if (!empty($search)) : ?>
                No se encontraron resultados. Prueba con otro término de búsqueda.
            <?php elseif (userCanManageEvents()) : ?>
                Todavía no hay eventos registrados. Puedes crear el primero.
            <?php else : ?>
                No hay eventos disponibles en este momento.
            <?php endif; ?>
        </p>
    </div>
<?php else : ?>
    <div class="card p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <p class="small text-uppercase fw-semibold mb-1" style="color:#67d7f5;letter-spacing:.14em;">RECORDS / OVERVIEW</p>
                <h2 class="h5 mb-0">Listado de eventos</h2>
            </div>
            <span class="badge rounded-pill border px-3 py-2" style="color:#b9d8f5;border-color:rgba(125,211,252,.22)!important;background:rgba(14,116,144,.12);"><?= count($events) ?> resultado(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Evento</th>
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
                            <td class="fw-semibold"><?= htmlspecialchars($event['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-nowrap"><?= htmlspecialchars($event['fecha_evento'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($event['lugar'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $event['capacidad'] ?></td>
                            <td><span class="badge rounded-pill text-bg-secondary"><?= htmlspecialchars($event['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="text-end text-nowrap">
                                <?php if (userCanManageEvents()) : ?>
                                    <a class="btn btn-outline-primary btn-sm" href="index.php?controller=events&action=edit&id=<?= (int) $event['id'] ?>">Editar</a>
                                    <form method="post" action="index.php?controller=events&action=destroy" class="d-inline" onsubmit="return confirm('¿Deseas eliminar este evento?');">
                                        <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Eliminar</button>
                                    </form>
                                <?php else : ?>
                                    <span class="small text-muted">Solo consulta</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
