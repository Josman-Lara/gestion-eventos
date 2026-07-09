<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=gestion_eventos;charset=utf8mb4', 'root', '');
$stmt = $pdo->query('SHOW CREATE TABLE eventos');
print_r($stmt->fetch(PDO::FETCH_ASSOC));
