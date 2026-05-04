// assets/js/categorias.js

if (!window.categoriasJsLoaded) {
    window.categoriasJsLoaded = true;

$(document).off("click", "#btn-crear-categoria").on("click", "#btn-crear-categoria", function() {
    document.getElementById("form-categoria").reset();
    document.getElementById("categoria-id").value = "";
    document.getElementById("modal-titulo-categoria").innerHTML = '<i class="fas fa-tags text-primary mr-2"></i> Crear Categoría';
});

$(document).off("click", ".btn-editar-categoria").on("click", ".btn-editar-categoria", function() {
    let id = $(this).data("id");

    fetch("views/categorias.php?action=obtener&id=" + id)
        .then(response => response.json())
        .then(data => {
            if(data && data.id) {
                document.getElementById("modal-titulo-categoria").innerHTML = '<i class="fas fa-edit text-info mr-2"></i> Editar Categoría';
                document.getElementById("categoria-id").value = data.id;
                document.getElementById("categoria-nombre").value = data.nombre;
                document.getElementById("categoria-descripcion").value = data.descripcion;
                $("#modal-categoria").modal("show");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Categoría no encontrada.' });
            }
        })
        .catch(err => {
            console.error("Error cargando categoría:", err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión.' });
        });
});

$(document).off("submit", "#form-categoria").on("submit", "#form-categoria", function(e) {
    e.preventDefault();
    let isEditing = document.getElementById("categoria-id").value !== "";
    let $btn = $(this).find('button[type="submit"]');
    
    // Prevenir doble click
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    $.ajax({
        url: "views/categorias.php?action=guardar",
        method: "POST",
        data: $(this).serialize(),
        success: function(resp) {
            resp = resp.trim();
            if (resp === "OK") {
                $("#modal-categoria").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? '¡Categoría Actualizada!' : '¡Categoría Creada!',
                    showConfirmButton: false,
                    timer: 1500
                });
                AbrirPagina("categorias");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Hubo un error al guardar la categoría.' });
            }
        },
        error: function(err) {
            console.error(err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar con el servidor.' });
        },
        complete: function() {
            $btn.prop('disabled', false).html('Guardar Categoría');
        }
    });
});

window.CategoriaEstado = function(id, estadoActual) {
    let nuevoEstado = (estadoActual == 1) ? 0 : 1;
    let textoAccion = nuevoEstado === 1 ? "activada" : "desactivada";
    let token = document.querySelector("input[name='_csrf']")?.value || "";

    $.post("views/categorias.php?action=estado", { id: id, estado: nuevoEstado, _csrf: token }, function(resp) {
        resp = resp.trim();
        if (resp === "OK") {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Categoría ${textoAccion} correctamente`,
                showConfirmButton: false,
                timer: 3000
            });
            AbrirPagina("categorias");
        }
    });
};

window.CategoriaEliminar = function(id, nombre) {
    Swal.fire({
        title: '¿Eliminar Categoría?',
        text: `Se eliminará la categoría "${nombre}". Los productos asociados podrían verse afectados.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let token = document.querySelector("input[name='_csrf']")?.value || "";
            $.post("views/categorias.php?action=eliminar", { id: id, _csrf: token }, function(resp) {
                if (resp.trim() === "OK") {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Categoría eliminada',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    AbrirPagina("categorias");
                }
            });
        }
    });
};

} // End guard
