<?php
require_once "../backend/producto_model.php";

$producto = new Producto();
$data = $producto->obtenerPorId($_GET['id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/styles.css">
    <script src="../js/validaciones.js" defer></script>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="mb-4">Editar Producto</h3>

            <form action="../backend/producto_controller.php" method="POST">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                <input type="hidden" name="accion" value="editar">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" value="<?= $data['nombre'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" value="<?= $data['sku'] ?>" class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" step="0.01" value="<?= $data['precio'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" value="<?= $data['stock'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Categoría</label>
                    <input type="text" name="categoria" value="<?= $data['categoria'] ?>" class="form-control" required>
                </div>

                <button class="btn btn-warning">Actualizar</button>
                <a href="index.php" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>