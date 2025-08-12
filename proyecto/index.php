<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Compras</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Lista de Compras</h1>
    <a href="agregar.php" class="btn btn-success mb-3">Agregar producto</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $resultado = $conexion->query("SELECT * FROM productos");
            while ($fila = $resultado->fetch_assoc()) {
                echo "<tr>
                        <td>{$fila['id']}</td>
                        <td>{$fila['producto']}</td>
                        <td>{$fila['cantidad']}</td>
                        <td>{$fila['estado']}</td>
                        <td>
                            <a href='editar.php?id={$fila['id']}' class='btn btn-warning btn-sm'>Editar</a>
                            <a href='eliminar.php?id={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Eliminar este producto?\")'>Eliminar</a>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<footer class="text-center mt-4 mb-3">
    <p>© Todos los derechos reservados por Franklyn López</p>
</footer>

</body>
</html>



