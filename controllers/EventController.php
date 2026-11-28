<?php
class EventController
{
    private function validateEventData(array $data): ?string
    {
        $nombre = trim($data['nombre'] ?? '');
        $lugar = trim($data['lugar'] ?? '');
        $fecha = trim($data['fecha_evento'] ?? '');
        $capacidad = (int) ($data['capacidad'] ?? 0);
        $estado = trim($data['estado'] ?? 'Pendiente');

        if ($nombre === '') {
            return 'El nombre del evento es obligatorio';
        }

        if ($lugar === '') {
            return 'El lugar del evento es obligatorio';
        }

        if ($fecha === '') {
            return 'La fecha del evento es obligatoria';
        }

        $date = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$date || $date->format('Y-m-d') !== $fecha) {
            return 'La fecha no tiene un formato válido';
        }

        if ($capacidad < 1) {
            return 'La capacidad debe ser mayor a cero';
        }

        if (!in_array($estado, ['Pendiente', 'Aprobado', 'Cancelado'], true)) {
            return 'El estado seleccionado no es válido';
        }

        return null;
    }

    public function index(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $role = getUserRole();
        $search = trim($_GET['search'] ?? '');
        $events = $search !== '' ? Event::searchForUser($userId, $search, $role) : Event::getForUser($userId, $role);
        $stats = Event::getStats($userId, $role);

        renderView('events/index', ['events' => $events, 'search' => $search, 'stats' => $stats]);
    }

    public function create(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if (!userCanManageEvents()) {
            setFlash('No tienes permisos para crear eventos');
            header('Location: index.php?controller=events');
            exit;
        }

        renderView('events/create');
    }

    public function store(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
                setFlash('Token de seguridad inválido');
                header('Location: index.php?controller=events&action=create');
                exit;
            }

            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'fecha_evento' => $_POST['fecha_evento'] ?? '',
                'lugar' => $_POST['lugar'] ?? '',
                'capacidad' => $_POST['capacidad'] ?? 0,
                'estado' => $_POST['estado'] ?? 'Pendiente',
            ];

            $error = $this->validateEventData($data);
            if ($error) {
                setFlash($error);
                header('Location: index.php?controller=events&action=create');
                exit;
            }

            if (Event::create($data, (int) $_SESSION['user_id'])) {
                setFlash('Evento creado correctamente');
                header('Location: index.php?controller=events');
                exit;
            }

            setFlash('No se pudo crear el evento');
        }

        header('Location: index.php?controller=events&action=create');
    }

    public function edit(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if (!userCanManageEvents()) {
            setFlash('No tienes permisos para editar eventos');
            header('Location: index.php?controller=events');
            exit;
        }

        $id = (int) ($_GET['id'] ?? 0);
        $event = Event::find($id, (int) $_SESSION['user_id'], getUserRole());
        if (!$event) {
            setFlash('Evento no encontrado o no tienes permisos para editarlo');
            header('Location: index.php?controller=events');
            exit;
        }

        renderView('events/edit', ['event' => $event]);
    }

    public function update(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if (!userCanManageEvents()) {
            setFlash('No tienes permisos para editar eventos');
            header('Location: index.php?controller=events');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
                setFlash('Token de seguridad inválido');
                header('Location: index.php?controller=events');
                exit;
            }

            $id = (int) ($_POST['id'] ?? 0);
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'fecha_evento' => $_POST['fecha_evento'] ?? '',
                'lugar' => $_POST['lugar'] ?? '',
                'capacidad' => $_POST['capacidad'] ?? 0,
                'estado' => $_POST['estado'] ?? 'Pendiente',
            ];

            $error = $this->validateEventData($data);
            if ($error) {
                setFlash($error);
                header('Location: index.php?controller=events&action=edit&id=' . $id);
                exit;
            }

            if (Event::update($id, $data, (int) $_SESSION['user_id'], getUserRole())) {
                setFlash('Evento actualizado correctamente');
                header('Location: index.php?controller=events');
                exit;
            }
        }

        setFlash('No se pudo actualizar el evento');
        header('Location: index.php?controller=events');
    }

    public function destroy(): void
    {
        if (empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }

        if (!userCanManageEvents()) {
            setFlash('No tienes permisos para eliminar eventos');
            header('Location: index.php?controller=events');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? null)) {
            setFlash('Solicitud de eliminación no válida.');
            header('Location: index.php?controller=events');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0 && Event::delete($id, (int) $_SESSION['user_id'], getUserRole())) {
            setFlash('Evento eliminado correctamente');
        } else {
            setFlash('No se pudo eliminar el evento');
        }

        header('Location: index.php?controller=events');
        exit;
    }
}
