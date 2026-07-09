<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=gestion_eventos;charset=utf8mb4', 'root', '');
$queries = [
    "CREATE TABLE IF NOT EXISTS roles (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(50) NOT NULL UNIQUE)",
    "INSERT IGNORE INTO roles (id, nombre) VALUES (1, 'usuario')",
    "CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL, password VARCHAR(255) NOT NULL, rol_id INT NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)",
    "ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS rol_id INT NOT NULL DEFAULT 1",
    "ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
    "ALTER TABLE usuarios ADD CONSTRAINT usuarios_rol_fk FOREIGN KEY (rol_id) REFERENCES roles(id)",
    "CREATE TABLE IF NOT EXISTS eventos (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, nombre VARCHAR(150) NOT NULL, descripcion TEXT, fecha_evento DATE NOT NULL, lugar VARCHAR(150) NOT NULL, capacidad INT NOT NULL DEFAULT 0, estado VARCHAR(30) NOT NULL DEFAULT 'Pendiente', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES usuarios(id) ON DELETE CASCADE)",
    "INSERT IGNORE INTO usuarios (id, nombre, email, password, rol_id) VALUES (1, 'Administrador', 'admin@eventos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/2F2.1Jm0w6x6', 1)"
];
foreach ($queries as $index => $sql) {
    try {
        $pdo->exec($sql);
        echo "OK $index: $sql\n";
    } catch (Throwable $e) {
        echo "FAIL $index: " . $e->getMessage() . "\n";
    }
}
