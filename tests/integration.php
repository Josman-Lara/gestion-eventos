<?php
declare(strict_types=1);

/**
 * Integration checks for User and Event models.
 * Requires MySQL initialized with config/schema.sql and DB_* variables.
 */

$host = getenv('DB_HOST') ?: '127.0.0.1';
$dbName = getenv('DB_NAME') ?: 'gestion_eventos';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPassword = getenv('DB_PASSWORD') ?: '';

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $dbName);
$pdo = new PDO($dsn, $dbUser, $dbPassword, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$GLOBALS['pdo'] = $pdo;

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Event.php';

function verify(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }

    echo "PASS: {$message}\n";
}

$userIds = [];
$eventIds = [];
$testTag = bin2hex(random_bytes(6));
$ownerEmail = "owner-{$testTag}@example.test";
$secondEmail = "second-{$testTag}@example.test";

try {
    verify(User::create([
        'nombre' => 'Integration Owner',
        'email' => $ownerEmail,
        'password' => 'integration-password-1',
        'rol' => 'organizador',
    ]), 'creates an organizer account');

    verify(User::create([
        'nombre' => 'Integration Administrator',
        'email' => $secondEmail,
        'password' => 'integration-password-2',
        'rol' => 'administrador',
    ]), 'creates an administrator account');

    $owner = User::findByEmail($ownerEmail);
    $second = User::findByEmail($secondEmail);
    verify(is_array($owner) && password_verify('integration-password-1', $owner['password']), 'stores a verifiable password hash');
    verify(is_array($second) && User::findById((int) $second['id']) !== null, 'finds a user by ID');
    $userIds = [(int) $owner['id'], (int) $second['id']];

    $futureDate = date('Y-m-d', strtotime('+10 days'));
    $eventOne = [
        'nombre' => "Integration Event {$testTag}",
        'descripcion' => 'Automated integration scenario',
        'fecha_evento' => $futureDate,
        'lugar' => 'Test venue',
        'capacidad' => 40,
        'estado' => 'Pendiente',
    ];
    $eventTwo = [
        'nombre' => "Admin Event {$testTag}",
        'descripcion' => 'Second integration scenario',
        'fecha_evento' => $futureDate,
        'lugar' => 'Test hall',
        'capacidad' => 60,
        'estado' => 'Aprobado',
    ];

    verify(Event::create($eventOne, $userIds[0]), 'creates an event for its organizer');
    verify(Event::create($eventTwo, $userIds[1]), 'creates an event for a second user');

    $ownerEvents = Event::getByUser($userIds[0]);
    verify(count($ownerEvents) === 1, 'lists events belonging to one user');
    $eventIds = [(int) $ownerEvents[0]['id']];
    $allEvents = Event::getForUser($userIds[1], 'administrador');
    verify(count($allEvents) === 2, 'administrator can list all events');

    $ownerEventId = $eventIds[0];
    verify(Event::find($ownerEventId, $userIds[0], 'organizador') !== null, 'owner can read their event');
    verify(Event::find($ownerEventId, $userIds[1], 'organizador') === null, 'organizer cannot read another user event');
    verify(Event::find($ownerEventId, $userIds[1], 'administrador') !== null, 'administrator can read another user event');

    $searchResults = Event::searchForUser($userIds[0], 'Integration Event', 'organizador');
    verify(count($searchResults) === 1, 'search filters the organizer event list');

    $updatedEvent = $eventOne;
    $updatedEvent['nombre'] = "Updated Event {$testTag}";
    $updatedEvent['estado'] = 'Aprobado';
    verify(Event::update($ownerEventId, $updatedEvent, $userIds[0], 'organizador'), 'updates an event owned by the organizer');
    $storedEvent = Event::find($ownerEventId, $userIds[0], 'organizador');
    verify($storedEvent !== null && $storedEvent['nombre'] === $updatedEvent['nombre'], 'persists event changes');

    $unauthorizedUpdate = $eventOne;
    $unauthorizedUpdate['nombre'] = 'Unauthorized overwrite';
    Event::update($ownerEventId, $unauthorizedUpdate, $userIds[1], 'organizador');
    $storedAfterUnauthorizedUpdate = Event::find($ownerEventId, $userIds[0], 'organizador');
    verify($storedAfterUnauthorizedUpdate !== null && $storedAfterUnauthorizedUpdate['nombre'] === $updatedEvent['nombre'], 'prevents organizer from updating another user event');

    Event::delete($ownerEventId, $userIds[1], 'organizador');
    verify(Event::find($ownerEventId, $userIds[0], 'organizador') !== null, 'prevents organizer from deleting another user event');

    $stats = Event::getStats($userIds[0], 'organizador');
    verify($stats['total'] === 1 && $stats['aprobados'] === 1 && $stats['capacidad_total'] === 40, 'calculates organizer event statistics');

    verify(Event::delete($ownerEventId, $userIds[1], 'administrador'), 'administrator can delete an event');
    verify(Event::find($ownerEventId, $userIds[0], 'organizador') === null, 'deleted event is no longer available');

    echo "\nAll integration checks passed.\n";
} finally {
    if ($eventIds !== []) {
        $placeholders = implode(',', array_fill(0, count($eventIds), '?'));
        $stmt = $pdo->prepare("DELETE FROM eventos WHERE id IN ({$placeholders})");
        $stmt->execute($eventIds);
    }

    if ($userIds !== []) {
        $placeholders = implode(',', array_fill(0, count($userIds), '?'));
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id IN ({$placeholders})");
        $stmt->execute($userIds);
    }
}
