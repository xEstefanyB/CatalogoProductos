<?php
require_once "producto_model.php";

$producto = new Producto();

/* ===== CREAR ===== */
if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {

    if ($producto->existeSKU($_POST['sku'])) {
        echo "<script>alert('El SKU ya existe'); window.history.back();</script>";
        exit;
    }

    if ($producto->guardarProducto($_POST)) {
        echo "<script>alert('Producto registrado correctamente'); window.location='../frontend/index.php';</script>";
    } else {
        echo "<script>alert('Error al registrar producto');</script>";
    }
}

/* ===== EDITAR ===== */
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {

    if ($producto->actualizarProducto($_POST)) {
        echo "<script>alert('Producto actualizado correctamente'); window.location='../frontend/index.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar producto');</script>";
    }
}

/* ===== ELIMINAR ===== */
if (isset($_POST['accion']) && $_POST['accion'] === 'eliminar') {

    if ($producto->eliminarProducto($_POST['id'])) {
        echo "<script>alert('Producto eliminado correctamente'); window.location='../frontend/index.php';</script>";
    } else {
        echo "<script>alert('Error al eliminar producto');</script>";
    }
}
