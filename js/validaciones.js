function validarFormulario() {

    const nombre = document.getElementById("nombre");
    const sku = document.getElementById("sku");
    const precio = document.getElementById("precio");
    const stock = document.getElementById("stock");
    const categoria = document.getElementById("categoria");

    if (!nombre || !sku || !precio || !stock || !categoria) {
        alert("Error interno: campos no encontrados");
        return false;
    }

    if (nombre.value.trim() === "") {
        alert("El nombre es obligatorio");
        nombre.focus();
        return false;
    }

    if (sku.value.trim() === "") {
        alert("El SKU es obligatorio");
        sku.focus();
        return false;
    }

    if (precio.value === "" || precio.value < 0) {
        alert("El precio debe ser mayor o igual a 0");
        precio.focus();
        return false;
    }

    if (stock.value === "" || stock.value < 0) {
        alert("El stock debe ser mayor o igual a 0");
        stock.focus();
        return false;
    }

    if (categoria.value.trim() === "") {
        alert("La categoría es obligatoria");
        categoria.focus();
        return false;
    }

    return true; 
}

