<?php
require_once __DIR__ . '/../config/conexion.php';


class Producto {

    public function listarProductos() {
        global $conn;
        $sql = "SELECT * FROM productos";
        return $conn->query($sql);
}

    public function guardarProducto($datos) {
        global $conn;

        $stmt = $conn->prepare("INSERT INTO productos (nombre, sku, precio, stock, categoria) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $datos['nombre'], $datos['sku'], $datos['precio'], $datos['stock'], $datos['categoria']);
        return $stmt->execute();
    }

    public function existeSKU($sku) {
        global $conn;
        $stmt = $conn->prepare("SELECT id FROM productos WHERE sku = ?");
        $stmt->bind_param("s", $sku);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
    
    public function obtenerPorId($id) {
        global $conn;
        $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function actualizarProducto($datos) {
        global $conn;
        $stmt = $conn->prepare(
            "UPDATE productos 
             SET nombre=?, precio=?, stock=?, categoria=?
             WHERE id=?"
        );
        $stmt->bind_param(
            "sdisi",
            $datos['nombre'],
            $datos['precio'],
            $datos['stock'],
            $datos['categoria'],
            $datos['id']
        );
        return $stmt->execute();
    }
    
    public function eliminarProducto($id) {
        global $conn;
        $stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
