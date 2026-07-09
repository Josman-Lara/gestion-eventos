<?php
require 'D:\xampp conexion\htdocs\gestion_eventos\config\database.php';
require 'D:\xampp conexion\htdocs\gestion_eventos\models\User.php';
$email = 'temp' . time() . '@example.com';
$result = User::create(['nombre' => 'Prueba', 'email' => $email, 'password' => '123456']);
echo 'RESULT=' . ($result ? 'OK' : 'FAIL') . PHP_EOL;
var_dump(User::findByEmail($email));
