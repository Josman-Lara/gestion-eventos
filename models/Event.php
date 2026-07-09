<?php
class Event
{
    public static function getByUser(int $userId): array
    {
        global $pdo;
        $stmt = $pdo->prepare('SELECT * FROM eventos WHERE user_id = ? ORDER BY fecha_evento DESC, id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function getForUser(int $userId, string $role = 'asistente'): array
    {
        global $pdo;

        if (in_array($role, ['administrador', 'asistente'], true)) {
            $stmt = $pdo->query('SELECT * FROM eventos ORDER BY fecha_evento DESC, id DESC');
            return $stmt->fetchAll();
        }

        $stmt = $pdo->prepare('SELECT * FROM eventos WHERE user_id = ? ORDER BY fecha_evento DESC, id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function searchByUser(int $userId, string $search = ''): array
    {
        global $pdo;
        $term = '%' . trim($search) . '%';
        $stmt = $pdo->prepare('SELECT * FROM eventos WHERE user_id = ? AND (nombre LIKE ? OR lugar LIKE ? OR estado LIKE ?) ORDER BY fecha_evento DESC, id DESC');
        $stmt->execute([$userId, $term, $term, $term]);
        return $stmt->fetchAll();
    }

    public static function searchForUser(int $userId, string $search = '', string $role = 'asistente'): array
    {
        global $pdo;
        $term = '%' . trim($search) . '%';

        if (in_array($role, ['administrador', 'asistente'], true)) {
            $stmt = $pdo->prepare('SELECT * FROM eventos WHERE nombre LIKE ? OR lugar LIKE ? OR estado LIKE ? ORDER BY fecha_evento DESC, id DESC');
            $stmt->execute([$term, $term, $term]);
            return $stmt->fetchAll();
        }

        $stmt = $pdo->prepare('SELECT * FROM eventos WHERE user_id = ? AND (nombre LIKE ? OR lugar LIKE ? OR estado LIKE ?) ORDER BY fecha_evento DESC, id DESC');
        $stmt->execute([$userId, $term, $term, $term]);
        return $stmt->fetchAll();
    }

    public static function getStats(int $userId, string $role = 'asistente'): array
    {
        global $pdo;
        $stats = [
            'total' => 0,
            'pendientes' => 0,
            'aprobados' => 0,
            'proximos' => 0,
            'capacidad_total' => 0,
        ];

        if ($role === 'administrador') {
            $stmt = $pdo->query('SELECT COUNT(*) AS total FROM eventos');
            $stats['total'] = (int) $stmt->fetch()['total'];

            $stmt = $pdo->query("SELECT COUNT(*) AS pendientes FROM eventos WHERE estado = 'Pendiente'");
            $stats['pendientes'] = (int) $stmt->fetch()['pendientes'];

            $stmt = $pdo->query("SELECT COUNT(*) AS aprobados FROM eventos WHERE estado = 'Aprobado'");
            $stats['aprobados'] = (int) $stmt->fetch()['aprobados'];

            $stmt = $pdo->query('SELECT COUNT(*) AS proximos FROM eventos WHERE fecha_evento >= CURDATE()');
            $stats['proximos'] = (int) $stmt->fetch()['proximos'];

            $stmt = $pdo->query('SELECT COALESCE(SUM(capacidad), 0) AS capacidad_total FROM eventos');
            $stats['capacidad_total'] = (int) $stmt->fetch()['capacidad_total'];

            return $stats;
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM eventos WHERE user_id = ?');
        $stmt->execute([$userId]);
        $stats['total'] = (int) $stmt->fetch()['total'];

        $stmt = $pdo->prepare("SELECT COUNT(*) AS pendientes FROM eventos WHERE user_id = ? AND estado = 'Pendiente'");
        $stmt->execute([$userId]);
        $stats['pendientes'] = (int) $stmt->fetch()['pendientes'];

        $stmt = $pdo->prepare("SELECT COUNT(*) AS aprobados FROM eventos WHERE user_id = ? AND estado = 'Aprobado'");
        $stmt->execute([$userId]);
        $stats['aprobados'] = (int) $stmt->fetch()['aprobados'];

        $stmt = $pdo->prepare('SELECT COUNT(*) AS proximos FROM eventos WHERE user_id = ? AND fecha_evento >= CURDATE()');
        $stmt->execute([$userId]);
        $stats['proximos'] = (int) $stmt->fetch()['proximos'];

        $stmt = $pdo->prepare('SELECT COALESCE(SUM(capacidad), 0) AS capacidad_total FROM eventos WHERE user_id = ?');
        $stmt->execute([$userId]);
        $stats['capacidad_total'] = (int) $stmt->fetch()['capacidad_total'];

        return $stats;
    }

    public static function find(int $id, int $userId, string $role = 'asistente'): ?array
    {
        global $pdo;

        if ($role === 'administrador') {
            $stmt = $pdo->prepare('SELECT * FROM eventos WHERE id = ? LIMIT 1');
            $stmt->execute([$id]);
            return $stmt->fetch() ?: null;
        }

        $stmt = $pdo->prepare('SELECT * FROM eventos WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data, int $userId): bool
    {
        global $pdo;
        $stmt = $pdo->prepare('INSERT INTO eventos (user_id, nombre, descripcion, fecha_evento, lugar, capacidad, estado) VALUES (?, ?, ?, ?, ?, ?, ?)');
        return $stmt->execute([
            $userId,
            trim($data['nombre']),
            trim($data['descripcion']),
            $data['fecha_evento'],
            trim($data['lugar']),
            (int) $data['capacidad'],
            trim($data['estado']),
        ]);
    }

    public static function update(int $id, array $data, int $userId, string $role = 'asistente'): bool
    {
        global $pdo;

        if ($role === 'administrador') {
            $stmt = $pdo->prepare('UPDATE eventos SET nombre = ?, descripcion = ?, fecha_evento = ?, lugar = ?, capacidad = ?, estado = ? WHERE id = ?');
            return $stmt->execute([
                trim($data['nombre']),
                trim($data['descripcion']),
                $data['fecha_evento'],
                trim($data['lugar']),
                (int) $data['capacidad'],
                trim($data['estado']),
                $id,
            ]);
        }

        $stmt = $pdo->prepare('UPDATE eventos SET nombre = ?, descripcion = ?, fecha_evento = ?, lugar = ?, capacidad = ?, estado = ? WHERE id = ? AND user_id = ?');
        return $stmt->execute([
            trim($data['nombre']),
            trim($data['descripcion']),
            $data['fecha_evento'],
            trim($data['lugar']),
            (int) $data['capacidad'],
            trim($data['estado']),
            $id,
            $userId,
        ]);
    }

    public static function delete(int $id, int $userId, string $role = 'asistente'): bool
    {
        global $pdo;

        if ($role === 'administrador') {
            $stmt = $pdo->prepare('DELETE FROM eventos WHERE id = ?');
            return $stmt->execute([$id]);
        }

        $stmt = $pdo->prepare('DELETE FROM eventos WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }
}
