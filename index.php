<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="css/estilos.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>
    <section class="encabezado">

        <h1>Inventario - Versión del computador</h1>

        <h1>Inventario - Versión de la copia clonada</h1>

        <p>Bienvenido al sistema de gestión de artículos</p>
        <p>Administra, consulta y controla tus artículos de manera fácil y organizada</p>

        <nav aria-label="Menu principal">

            <a href="inicio.php">inicio</a>
            <a href="articulos">articulos</a>
            <a href="registrar articulos.php">registrar articulos</a>

        </nav>
    </section>

    <section class="resumen">

        <h2>Resumen de articulos</h2>
        <div class="contenedor-tarjetas">



            <div class="tarjeta">
                <h3>Total de articulos</h3>
                <p>3</p>
            </div>

            <div class="tarjeta">
                <h3>Articulos disponibles</h3>
                <p>3</p>
            </div>

            <div class="tarjeta">
                <h3>Categorias registradas</h3>
                <p>2</p>
            </div>

            <div class="tarjeta">
                <h3>Articulos agotados</h3>
                <p>0</p>
            </div>

        </div>

        <div class="contenedor-tabla">

            <?php require_once "php/listar_articulos.php"; ?>

        </div>

    </section>

    <section class="registrar-articulo">


        <form method="POST" action="php/registrar_articulo.php">

            <label for="nombre">nombre del producto</label>
            <input

                type="text"
                name="nombre"
                id="nombre"
                placeholder="Ingrese el nombre del artículo" />

            <label for="categoria">Categoria</label>
            <input

                type="text"
                name="categoria"
                id="categoria"
                placeholder="Ingrese la categoria" />

            <label for="precio">Precio</label>
            <input

                type="number"
                name="precio"
                id="precio"
                placeholder="Ingrese el precio" />

            <label for="cantidad">cantidad</label>
            <input

                type="number"
                name="cantidad"
                id="cantidad"
                placeholder="ingrese la cantidad de articulos" />

            <button type="submit">Registrar articulo</button>

        </form>

    </section>

    <div class="modal">

        <div class="modal-contenido">

            <form method="post" action="php/actualizar_articulo.php">

        </div>
    </div>



</body>

</html>
