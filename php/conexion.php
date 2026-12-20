<?php
//datos de conexion pdo

$usuario="root";
$contrasena="";
$basedatos="articulos";
$host="localhost";

try {
    $conexion=new PDO(
        "mysql:host=$host;dbname=$basedatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );
}catch (PDOException $error){
    echo $error->getMessage();
}