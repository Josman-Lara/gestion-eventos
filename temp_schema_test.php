<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=gestion_eventos;charset=utf8mb4', 'root', '');
$stmt = $pdo->query('SHOW CREATE TABLE usuarios');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
print_r($rows);
