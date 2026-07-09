<?php
$host = '127.0.0.1';
$dbname = 'gestion_eventos';
$username = 'root';
$password = '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        rol VARCHAR(20) NOT NULL DEFAULT 'asistente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    $pdo->exec("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS rol VARCHAR(20) NOT NULL DEFAULT 'asistente'");
    $pdo->exec("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
    $pdo->exec("ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS rol_id INT NULL DEFAULT NULL");
    $pdo->exec("ALTER TABLE usuarios MODIFY COLUMN rol_id INT NULL DEFAULT NULL");

    $pdo->exec("CREATE TABLE IF NOT EXISTS eventos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        nombre VARCHAR(150) NOT NULL,
        descripcion TEXT,
        fecha_evento DATE NOT NULL,
        lugar VARCHAR(150) NOT NULL,
        capacidad INT NOT NULL DEFAULT 0,
        estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE
    )");

    $pdo->exec("ALTER TABLE eventos MODIFY COLUMN nombre VARCHAR(150) NOT NULL");
    $pdo->exec("ALTER TABLE eventos MODIFY COLUMN fecha_evento DATE NOT NULL");
    $pdo->exec("ALTER TABLE eventos MODIFY COLUMN lugar VARCHAR(150) NOT NULL");
    $pdo->exec("ALTER TABLE eventos MODIFY COLUMN capacidad INT NOT NULL DEFAULT 0");
    $pdo->exec("ALTER TABLE eventos MODIFY COLUMN estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente'");

    $defaultUsers = [
        ['id' => 1, 'nombre' => 'Administrador', 'email' => 'admin@eventos.com', 'password' => 'admin123', 'rol' => 'administrador'],
        ['id' => 2, 'nombre' => 'Organizador', 'email' => 'organizador@eventos.com', 'password' => 'organizador123', 'rol' => 'organizador'],
        ['id' => 3, 'nombre' => 'Asistente', 'email' => 'asistente@eventos.com', 'password' => 'asistente123', 'rol' => 'asistente'],
    ];

    foreach ($defaultUsers as $user) {
        $hash = password_hash($user['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (id, nombre, email, password, rol) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), email = VALUES(email), password = VALUES(password), rol = VALUES(rol)");
        $stmt->execute([$user['id'], $user['nombre'], $user['email'], $hash, $user['rol']]);
    }
} catch (PDOException $e) {
    die('No fue posible conectar con la base de datos: ' . $e->getMessage());
}
