<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $estado = $_POST['estado'];

    $conexion->query("INSERT INTO productos (producto, cantidad, estado) VALUES ('$producto', $cantidad, '$estado')");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Agregar Producto</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Producto</label>
            <input type="text" name="producto" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Cantidad</label>
            <input type="number" name="cantidad" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="Faltante">Faltante</option>
                <option value="Comprado">Comprado</option>
                <option value="No se encontró">No se encontró</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<footer class="text-center mt-4 mb-3">
    <p>© Todos los derechos reservados por Franklyn López</p>
</footer>

</body>
</html>
