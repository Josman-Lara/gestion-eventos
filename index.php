<?php
declare(strict_types=1);

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/Event.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/EventController.php';
require_once __DIR__ . '/controllers/HomeController.php';

function setFlash(string $message): void
{
    $_SESSION['flash_message'] = $message;
}

function getFlash(): ?string
{
    $message = $_SESSION['flash_message'] ?? null;
    unset($_SESSION['flash_message']);
    return $message;
}

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validateCsrfToken(?string $token): bool
{
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function isAjaxRequest(): bool
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower((string) $_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function renderView(string $view, array $data = []): void
{
    $data['message'] = $data['message'] ?? getFlash();
    $data['view'] = $view;
    extract($data);
    $viewPath = __DIR__ . '/views/' . $view . '.php';
    include __DIR__ . '/views/layout.php';
}

function getUserRole(): string
{
    $role = $_SESSION['user_role'] ?? null;
    if ($role === null && !empty($_SESSION['user'] ?? null)) {
        $role = $_SESSION['user']['rol'] ?? null;
    }
    $role = strtolower(trim((string) ($role ?? 'asistente')));
    return in_array($role, ['administrador', 'organizador', 'asistente'], true) ? $role : 'asistente';
}

function getRoleLabel(string $role = ''): string
{
    $role = $role !== '' ? $role : getUserRole();
    return match ($role) {
        'administrador' => 'Administrador',
        'organizador' => 'Organizador',
        default => 'Asistente',
    };
}

function userCanManageEvents(): bool
{
    return in_array(getUserRole(), ['administrador', 'organizador'], true);
}

function userCanViewAllEvents(): bool
{
    return getUserRole() === 'administrador';
}

$controllerName = $_GET['controller'] ?? 'home';
$actionName = $_GET['action'] ?? 'index';

if ($controllerName === 'auth') {
    $controller = new AuthController();
    if ($actionName === 'register') {
        $controller->register();
    } elseif ($actionName === 'logout') {
        $controller->logout();
    } else {
        $controller->login();
    }
} elseif ($controllerName === 'events') {
    $controller = new EventController();
    if ($actionName === 'create') {
        $controller->create();
    } elseif ($actionName === 'store') {
        $controller->store();
    } elseif ($actionName === 'edit') {
        $controller->edit();
    } elseif ($actionName === 'update') {
        $controller->update();
    } elseif ($actionName === 'destroy') {
        $controller->destroy();
    } else {
        $controller->index();
    }
} elseif ($controllerName === 'home') {
    $controller = new HomeController();
    if ($actionName === 'about') {
        $controller->about();
    } else {
        $controller->index();
    }
} else {
    header('Location: index.php?controller=home');
    exit;
}
