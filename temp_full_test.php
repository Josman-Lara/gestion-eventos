<?php
require 'D:\xampp conexion\htdocs\gestion_eventos\config\database.php';
require 'D:\xampp conexion\htdocs\gestion_eventos\models\User.php';
require 'D:\xampp conexion\htdocs\gestion_eventos\models\Event.php';

session_start();
$email = 'fulltest' . time() . '@example.com';
$password = '123456';

$userCreated = User::create(['nombre' => 'Prueba Full', 'email' => $email, 'password' => $password]);
if (!$userCreated) {
    echo "USER_CREATE_FAIL\n";
    exit(1);
}

$user = User::findByEmail($email);
if (!$user || !password_verify($password, $user['password'])) {
    echo "LOGIN_VERIFY_FAIL\n";
    exit(1);
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['nombre'];

$eventId = null;
$created = Event::create([
    'nombre' => 'Evento de prueba',
    'descripcion' => 'Prueba completa',
    'fecha_evento' => '2026-12-01',
    'lugar' => 'Sala 1',
    'capacidad' => 20,
    'estado' => 'Pendiente',
], $user['id']);

if (!$created) {
    echo "EVENT_CREATE_FAIL\n";
    exit(1);
}

$events = Event::getByUser($user['id']);
if (empty($events)) {
    echo "EVENT_LIST_FAIL\n";
    exit(1);
}

$event = $events[0];
$eventId = $event['id'];

$updated = Event::update($eventId, [
    'nombre' => 'Evento actualizado',
    'descripcion' => 'Actualizado',
    'fecha_evento' => '2026-12-02',
    'lugar' => 'Sala 2',
    'capacidad' => 25,
    'estado' => 'Aprobado',
], $user['id']);

if (!$updated) {
    echo "EVENT_UPDATE_FAIL\n";
    exit(1);
}

$deleted = Event::delete($eventId, $user['id']);
if (!$deleted) {
    echo "EVENT_DELETE_FAIL\n";
    exit(1);
}

echo "FULL_FLOW_OK\n";
