<?php

require_once "conexion.php";

$sql="select*from articulos";

$resultado=$conexion->query($sql);

$articulos=$resultado->fetchAll(PDO::FETCH_ASSOC);

?>

<table class="tabla-articulos">

    <thead>

        <tr>

            <th>Id</th>
            <th>Nombre</th>
            <th>Categoria</th>
            <th>Precio</th>
            <th>cantidad</th>
            <th>Acciones</th>
            <th>Eliminar</th>


        </tr>

    </thead>

    <tbody>
        <?php foreach ($articulos as $producto) { ?>

            <tr>

                <td><?php echo htmlspecialchars($producto["id"]); ?></td>

                <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>

                <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>

                <td><?php echo htmlspecialchars($producto["precio"]); ?></td>

                <td><?php echo htmlspecialchars($producto["cantidad"]); ?></td>

                <td><button type="submit" class="button">Acciones</td>

                <td><button type="submit" class="button">Eliminar</td>

            </tr>
        <?php } ?>

    </tbody>

</table>