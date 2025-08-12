<?php
include("conexion.php");

$id = $_GET['id'];
$resultado = $conexion->query("SELECT * FROM productos WHERE id=$id");
$fila = $resultado->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $estado = $_POST['estado'];

    $conexion->query("UPDATE productos SET producto='$producto', cantidad=$cantidad, estado='$estado' WHERE id=$id");

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Editar Producto</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Producto</label>
            <input type="text" name="producto" class="form-control" value="<?= $fila['producto'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Cantidad</label>
            <input type="number" name="cantidad" class="form-control" value="<?= $fila['cantidad'] ?>" required>
        </div>
        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control" required>
                <option value="Faltante" <?= $fila['estado'] == 'Faltante' ? 'selected' : '' ?>>Faltante</option>
                <option value="Comprado" <?= $fila['estado'] == 'Comprado' ? 'selected' : '' ?>>Comprado</option>
                <option value="No se encontró" <?= $fila['estado'] == 'No se encontró' ? 'selected' : '' ?>>No se encontró</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

<footer class="text-center mt-4 mb-3">
    <p>© Todos los derechos reservados por Franklyn López</p>
</footer>

</body>
</html>