<?php
class AuthController
{
    private const MAX_LOGIN_ATTEMPTS = 3;
    private const LOCKOUT_SECONDS = 300;

    private function validateRegistration(array $data): ?string
    {
        $nombre = trim($data['nombre'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';

        if ($nombre === '' || $email === '' || $password === '' || $confirm === '') {
            return 'Todos los campos son obligatorios';
        }

        if (mb_strlen($nombre) < 3) {
            return 'El nombre debe tener al menos 3 caracteres';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Ingresa un correo electrónico válido';
        }

        if (strlen($password) < 8) {
            return 'La contraseña debe tener al menos 6 caracteres';
        }

        if ($password !== $confirm) {
            return 'Las contraseñas no coinciden';
        }

        if (User::findByEmail($email)) {
            return 'El correo ya está registrado';
        }

        return null;
    }

    private function getLockoutMessage(int $remainingSeconds): string
    {
        $minutes = (int) ceil($remainingSeconds / 60);
        return "Demasiados intentos fallidos. Intenta nuevamente en {$minutes} minuto" . ($minutes === 1 ? '' : 's') . '.';
    }

    private function clearLoginAttempts(): void
    {
        unset($_SESSION['login_failed_attempts'], $_SESSION['login_lockout_until']);
    }

    private function isLockedOut(): bool
    {
        $lockoutUntil = (int) ($_SESSION['login_lockout_until'] ?? 0);
        return $lockoutUntil > time();
    }

    private function getRemainingLockoutSeconds(): int
    {
        $lockoutUntil = (int) ($_SESSION['login_lockout_until'] ?? 0);
        return max(0, $lockoutUntil - time());
    }

    private function handleLoginError(string $message): never
    {
        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $message]);
            exit;
        }

        setFlash($message);
        renderView('auth/login');
        exit;
    }

    private function handleSuccessfulLogin(array $user): never
    {
        session_regenerate_id(true);
        $this->clearLoginAttempts();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_role'] = $user['rol'] ?? 'asistente';
        $message = 'Bienvenido ' . $user['nombre'];

        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => $message, 'redirect' => 'index.php?controller=events']);
            exit;
        }

        setFlash($message);
        header('Location: index.php?controller=events');
        exit;
    }

    private function registerFailedAttempt(): string
    {
        $attempts = (int) ($_SESSION['login_failed_attempts'] ?? 0) + 1;
        $_SESSION['login_failed_attempts'] = $attempts;

        if ($attempts >= self::MAX_LOGIN_ATTEMPTS) {
            $_SESSION['login_lockout_until'] = time() + self::LOCKOUT_SECONDS;
            return $this->getLockoutMessage(self::LOCKOUT_SECONDS);
        }

        $remaining = self::MAX_LOGIN_ATTEMPTS - $attempts;
        return 'Correo o contraseña incorrectos. Te quedan ' . $remaining . ' intento' . ($remaining === 1 ? '' : 's') . ' antes del bloqueo.';
    }

    public function login(): void
    {
        if (!empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=events');
            exit;
        }

        if ($this->isLockedOut()) {
            $this->handleLoginError($this->getLockoutMessage($this->getRemainingLockoutSeconds()));
        }

        if (!empty($_SESSION['login_lockout_until']) && (int) $_SESSION['login_lockout_until'] <= time()) {
            $this->clearLoginAttempts();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
                $this->handleLoginError('Token de seguridad inválido');
            }

            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $this->handleLoginError('Ingresa tu correo y contraseña');
            }

            $user = User::findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                $this->handleSuccessfulLogin($user);
            }

            $message = $this->registerFailedAttempt();
            $this->handleLoginError($message);
        }

        renderView('auth/login');
    }

    public function register(): void
    {
        if (!empty($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?controller=events');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validateCsrfToken($_POST['csrf_token'] ?? null)) {
                setFlash('Token de seguridad inválido');
                renderView('auth/register');
                return;
            }

            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'confirm_password' => $_POST['confirm_password'] ?? '',
            ];

            $error = $this->validateRegistration($data);
            if ($error) {
                setFlash($error);
            } else {
                $email = strtolower(trim($data['email']));
                try {
                    if (User::create(['nombre' => trim($data['nombre']), 'email' => $email, 'password' => $data['password'], 'rol' => 'asistente'])) {
                        setFlash('Usuario registrado correctamente');
                        header('Location: index.php?controller=auth&action=login');
                        exit;
                    }
                } catch (Throwable $e) {
                    setFlash('No se pudo registrar el usuario. Intenta nuevamente.');
                }
                setFlash('No se pudo registrar el usuario');
            }
        }

        renderView('auth/register');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrfToken($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Solicitud de cierre de sesión no válida.');
        }

        $_SESSION = [];
        $cookieParameters = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $cookieParameters['path'],
            $cookieParameters['domain'],
            $cookieParameters['secure'],
            $cookieParameters['httponly']
        );

        session_destroy();
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
}
