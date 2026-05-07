// assets/js/proveedores.js

$(document).off("click", "#btn-crear-proveedor").on("click", "#btn-crear-proveedor", function() {
    document.getElementById("form-proveedor").reset();
    document.getElementById("proveedor-id").value = "";
    document.getElementById("modal-titulo-proveedor").innerHTML = '<i class="fas fa-truck-loading text-primary mr-2"></i> Crear Proveedor';
});

$(document).off("click", ".btn-editar-proveedor").on("click", ".btn-editar-proveedor", function() {
    let id = $(this).data("id");

    fetch("views/proveedores.php?action=obtener&id=" + id)
        .then(response => response.json())
        .then(data => {
            if(data && data.id_proveedor) {
                document.getElementById("modal-titulo-proveedor").innerHTML = '<i class="fas fa-edit text-info mr-2"></i> Editar Proveedor';
                document.getElementById("proveedor-id").value = data.id_proveedor;
                document.getElementById("nombre_proveedor").value = data.nombre_proveedor;
                document.getElementById("ruc").value = data.ruc;
                document.getElementById("representante").value = data.representante || "";
                document.getElementById("telefono").value = data.telefono || "";
                document.getElementById("correo").value = data.correo || "";
                document.getElementById("direccion").value = data.direccion || "";

                $("#modal-proveedor").modal("show");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Proveedor no encontrado.' });
            }
        })
        .catch(err => {
            console.error("Error cargando proveedor:", err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión.' });
        });
});

$(document).off("submit", "#form-proveedor").on("submit", "#form-proveedor", function(e) {
    e.preventDefault();
    let isEditing = document.getElementById("proveedor-id").value !== "";

    $.ajax({
        url: "views/proveedores.php?action=guardar",
        method: "POST",
        data: $(this).serialize(),
        success: function(resp) {
            resp = resp.trim();
            if (resp === "OK") {
                $("#modal-proveedor").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? '¡Proveedor Actualizado!' : '¡Proveedor Creado!',
                    showConfirmButton: false,
                    timer: 1500
                });
                AbrirPagina("proveedores");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Hubo un error al guardar el proveedor.' });
            }
        },
        error: function(err) {
            console.error(err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar con el servidor.' });
        }
    });
});

window.ProveedorCambiarEstado = function(id, estadoActual) {
    let nuevoEstado = (estadoActual == 1) ? 0 : 1;
    let textoAccion = nuevoEstado === 1 ? "activado" : "desactivado";

    const token = document.querySelector('input[name="_csrf"]').value;
    $.post("views/proveedores.php?action=estado", { id: id, estado: nuevoEstado, _csrf: token }, function(resp) {
        resp = resp.trim();
        if (resp === "OK") {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Proveedor ${textoAccion} correctamente`,
                showConfirmButton: false,
                timer: 3000
            });
            AbrirPagina("proveedores");
        }
    });
};

window.ProveedorEliminar = function(id, nombre) {
    Swal.fire({
        title: '¿Eliminar Proveedor?',
        text: `Se eliminará el proveedor "${nombre}". Esta acción desactivará el registro en el sistema.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const token = document.querySelector('input[name="_csrf"]').value;
            $.post("views/proveedores.php?action=eliminar", { id: id, _csrf: token }, function(resp) {
                if (resp.trim() === "OK") {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Proveedor eliminado',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    AbrirPagina("proveedores");
                }
            });
        }
    });
};
