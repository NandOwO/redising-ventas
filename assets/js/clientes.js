// assets/js/clientes.js

if (!window.clientesJsLoaded) {
    window.clientesJsLoaded = true;
$(document).off("click", "#btn-crear-cliente").on("click", "#btn-crear-cliente", function() {
    document.getElementById("form-cliente").reset();
    document.getElementById("cliente-id").value = "";
    document.getElementById("modal-titulo-cliente").innerHTML = '<i class="fas fa-user-plus text-primary mr-2"></i> Crear Cliente';
});

$(document).off("click", ".btn-editar-cliente").on("click", ".btn-editar-cliente", function() {
    let id = $(this).data("id");

    fetch("views/clientes.php?action=obtener&id=" + id)
        .then(response => response.json())
        .then(data => {
            if(data && data.id) {
                document.getElementById("modal-titulo-cliente").innerHTML = '<i class="fas fa-user-edit text-info mr-2"></i> Editar Cliente';
                document.getElementById("cliente-id").value = data.id;
                document.getElementById("documento").value = data.documento;
                document.getElementById("nombre").value = data.nombre;
                document.getElementById("telefono").value = data.telefono || "";
                document.getElementById("correo").value = data.correo || "";
                $("#modal-cliente").modal("show");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Cliente no encontrado.' });
            }
        })
        .catch(err => {
            console.error("Error cargando cliente:", err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión.' });
        });
});

$(document).off("submit", "#form-cliente").on("submit", "#form-cliente", function(e) {
    e.preventDefault();
    let isEditing = document.getElementById("cliente-id").value !== "";
    let $btn = $(this).find('button[type="submit"]');
    
    // Prevenir doble click
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    $.ajax({
        url: "views/clientes.php?action=guardar",
        method: "POST",
        data: $(this).serialize(),
        success: function(resp) {
            resp = resp.trim();
            if (resp === "OK") {
                $("#modal-cliente").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? '¡Cliente Actualizado!' : '¡Cliente Creado!',
                    showConfirmButton: false,
                    timer: 1500
                });
                AbrirPagina("clientes");
            } else if (resp === "EXISTE") {
                Swal.fire({ icon: 'warning', title: 'Documento Duplicado', text: 'El DNI o RUC ingresado ya está registrado en otro cliente.' });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Hubo un error al guardar el cliente.' });
            }
        },
        error: function(err) {
            console.error(err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar con el servidor.' });
        },
        complete: function() {
            $btn.prop('disabled', false).html('Guardar Cliente');
        }
    });
});

window.ClienteCambiarEstado = function(id, estadoActual) {
    let nuevoEstado = (estadoActual == 1) ? 0 : 1;
    let textoAccion = nuevoEstado === 1 ? "activado" : "desactivado";

    $.post("views/clientes.php?action=estado", { id: id, estado: nuevoEstado }, function(resp) {
        resp = resp.trim();
        if (resp === "OK") {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Cliente ${textoAccion} correctamente`,
                showConfirmButton: false,
                timer: 3000
            });
            AbrirPagina("clientes");
        }
    });
};

window.ClienteEliminar = function(id, nombre) {
    Swal.fire({
        title: '¿Eliminar Cliente?',
        text: `Se eliminará al cliente "${nombre}".`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("views/clientes.php?action=eliminar", { id: id }, function(resp) {
                if (resp.trim() === "OK") {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Cliente eliminado',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    AbrirPagina("clientes");
                }
            });
        }
    });
};

window.buscarDocumento = function() {
    let doc = document.getElementById('documento').value;
    if (doc.length === 8 || doc.length === 11) {
        let btn = document.getElementById("btn-buscar-doc");
        let originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        
        $.ajax({
            url: "views/clientes.php?action=buscarDocumento",
            method: "GET",
            data: { documento: doc },
            dataType: "json",
            success: function(resp) {
                btn.innerHTML = originalIcon;
                if(resp.success) {
                    document.getElementById('nombre').value = resp.nombre;
                } else {
                    Swal.fire({ icon: 'warning', title: 'Aviso', text: 'Documento no encontrado o API no disponible' });
                }
            },
            error: function() {
                btn.innerHTML = originalIcon;
                Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión con la API' });
            }
        });
    } else {
        Swal.fire({ icon: 'warning', title: 'Aviso', text: 'El documento debe tener 8 (DNI) u 11 (RUC) dígitos' });
    }
};

} // End of guard
