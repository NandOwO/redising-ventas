
document.addEventListener("click", function (e) {

    //crear
    if (e.target.closest("#btn-crear")) {

        $("#form-producto")[0].reset();

        $("#producto-id").val('');
        $("#imagen-actual").val('');
        $("#imagen-preview").hide();

        
        $("#id_categoria").val("");
        $("#stock_actual").val("");
        $("#stock_minimo").val("");

        $("#modal-titulo").text("Crear Producto");
        $("#modal-producto").modal("show");
    }

    //editar
    if (e.target.closest(".btn-editar")) {

        const id = e.target.closest(".btn-editar").dataset.id;

        fetch(`views/productos.php?action=obtener&id=${id}`)
            .then(r => r.json())
            .then(data => {

                $("#modal-titulo").text("Editar Producto");

                $("#producto-id").val(data.id);
                $("#nombre").val(data.nombre);
                $("#descripcion").val(data.descripcion);
                $("#precio").val(data.precio);

                $("#id_categoria").val(data.id_categoria);

                $("#stock_actual").val(data.stock);
                $("#stock_minimo").val(data.stock_minimo);

                $("#imagen-actual").val(data.imagen_url);

                if (data.imagen_url) {
                    $("#imagen-preview").attr("src", data.imagen_url).show();
                } else {
                    $("#imagen-preview").hide();
                }

                $("#modal-producto").modal("show");
            });
    }

});


//previsualizar imagen
document.addEventListener("change", function (e) {
    if (e.target.id === "imagen") {

        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = ev => {
            $("#imagen-preview").attr("src", ev.target.result).show();
        };
        reader.readAsDataURL(file);
    }
});


//guardar
$("#form-producto").on("submit", function (e) {
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
        url: "views/productos.php?action=guardar",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (r) {
            if (r.trim() === "OK") {
                $("#modal-producto").modal('hide');
                AbrirPagina("productos");
            } else {
                console.log("Respuesta inesperada:", r);
            }
        }
    });
});


// eliminar
function ProductoEliminar(id, nombre) {
    if (!confirm(`¿Seguro que deseas eliminar el producto:\n\n${nombre}?`)) {
        return;
    }

    $.ajax({
        url: "views/productos.php?action=eliminar",
        method: "POST",
        data: { id: id },
        success: function (r) {
            if (r.trim() === "OK") {
                AbrirPagina("productos");
            } else {
                alert("Error al eliminar: " + r);
            }
        }
    });
}

//cambiar estado
function ProductoCambiarEstado(id, estadoActual) {

    let nuevoEstado = estadoActual == 1 ? 0 : 1;

    $.ajax({
        url: "views/productos.php?action=estado",
        method: "POST",
        data: { id: id, estado: nuevoEstado },
        success: function (r) {
            if (r.trim() === "OK") {
                AbrirPagina("productos");
            } else {
                alert("Error al cambiar estado: " + r);
            }
        }
    });
}


//filtrar datos de tabla
document.addEventListener("keyup", function(){
    const input = document.getElementById("buscarProducto");
    if(!input) return; 

    const filtro = input.value.toLowerCase();
    const filas = document.querySelectorAll("table tbody tr");

    filas.forEach(fila => {
        const textoFila = fila.innerText.toLowerCase();

        fila.style.display = textoFila.includes(filtro) ? "" : "none";
    });
});
