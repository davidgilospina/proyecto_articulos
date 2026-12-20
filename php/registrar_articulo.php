<?php

require_once "conexion.php";

if ($_SERVER ["REQUEST_METHOD"]=="POST") {
    $nombre=$_POST["nombre"];
    $categoria=$_POST["categoria"];
    $precio=$_POST["precio"];
    $cantidad=$_POST["cantidad"];
    if(empty($nombre)||empty($categoria)||empty($precio)||($cantidad<0)){

    echo "todos los campos son obligatorios";
} else {
    $sql="INSERT INTO articulos(nombre,categoria,precio,cantidad)
    VALUES (:nombre,:categoria,:precio,:cantidad)";
    $resultado=$conexion->prepare($sql);

    $resultado->execute([

        ":nombre"=>$nombre,
        ":categoria"=>$categoria,
        ":precio"=>$precio,
        ":cantidad"=>$cantidad

    ]);

    header("location:../index.php");

}

}