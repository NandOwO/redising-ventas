// assets/js/perfiles.js

function prepararNuevoPerfil() {
    // Resetea el formulario para un nuevo perfil
    document.getElementById("form-perfil-unificado").reset();
    document.getElementById("id-perfil").value = "";
    document.getElementById("titulo-formulario").innerHTML = '<i class="fas fa-user-shield text-warning mr-2"></i> Crear Nuevo Rol';
    seleccionarTodosPermisos(false);

    // Resaltar en la lista (remover active de todos)
    document.querySelectorAll(".perfil-item").forEach(el => el.classList.remove("bg-light"));
}

function cargarPerfil(id, nombre) {
    // Actualizar UI
    document.getElementById("titulo-formulario").innerHTML = `<i class="fas fa-edit text-info mr-2"></i> Editando: <span class="text-primary">${nombre}</span>`;
    
    // Resaltar en la lista
    document.querySelectorAll(".perfil-item").forEach(el => el.classList.remove("bg-light"));
    event.currentTarget.classList.add("bg-light");

    // Traer datos de perfil y permisos
    fetch(`views/perfiles.php?action=obtener_permisos&id=${id}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById("id-perfil").value = data.idPerfil;
            document.getElementById("nombre-perfil").value = data.nombrePerfil;
            document.getElementById("descripcion-perfil").value = data.descripcion || "";

            // Marcar checkboxes correspondientes
            const checkboxes = document.querySelectorAll(".permiso-checkbox");
            checkboxes.forEach(cb => {
                cb.checked = data.permisosActuales.includes(parseInt(cb.value));
            });
        })
        .catch(err => {
            console.log("ERROR obteniendo permisos:", err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudieron cargar los datos del perfil.' });
        });
}

function seleccionarTodosPermisos(seleccionar) {
    const checkboxes = document.querySelectorAll(".permiso-checkbox");
    checkboxes.forEach(cb => cb.checked = seleccionar);
}

// Enviar el formulario unificado (Perfil + Permisos)
$("#form-perfil-unificado").on("submit", function (e) {
    e.preventDefault();
    
    const isEditing = document.getElementById("id-perfil").value !== "";
    const nombre = document.getElementById("nombre-perfil").value;

    $.ajax({
        url: "views/perfiles.php?action=guardar_perfil",
        type: "POST",
        data: $(this).serialize(),
        success: function (resp) {
            let data = {};
            try {
                // El backend puede enviar JSON {"status": "OK", "sidebar": "..."}
                data = typeof resp === "string" ? JSON.parse(resp) : resp;
            } catch (err) {
                console.log("Resp:", resp);
            }

            if (data.status === "OK") {
                // Notificación elegante
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? '¡Perfil Actualizado!' : '¡Perfil Creado!',
                    text: `El rol "${nombre}" y sus permisos han sido guardados.`,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Si se recibe nuevo sidebar (por si se editan permisos propios), se actualiza
                if(data.sidebar) {
                    $(".main-sidebar").replaceWith(data.sidebar);
                }

                // Recargar vista para reflejar lista a la izquierda
                AbrirPagina("perfiles");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo guardar el perfil.' });
            }
        },
        error: function() {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión con el servidor.' });
        }
    });
});

// Cambiar Estado (Activar / Desactivar)
function PerfilCambiarEstado(id, estadoActual) {
    let accion = (estadoActual == 1) ? "anular" : "activar";
    let textoAccion = (estadoActual == 1) ? "desactivado" : "activado";

    $.post(`views/perfiles.php?action=${accion}`, { id: id }, function (resp) {
        if (resp.trim() === "OK") {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Perfil ${textoAccion} correctamente`,
                showConfirmButton: false,
                timer: 3000
            });
            AbrirPagina("perfiles");
        } else if (resp.trim() === "CON_USUARIOS") {
            Swal.fire({ 
                icon: 'warning', 
                title: 'Operación denegada', 
                text: 'No se puede desactivar este perfil porque tiene usuarios activos asociados. Desactiva los usuarios primero.' 
            });
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo cambiar el estado.' });
        }
    });
}

// Eliminar
function PerfilEliminar(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto! El perfil será eliminado (marcado inactivo permanente).",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("views/perfiles.php?action=eliminar", { id: id }, function (resp) {
                if (resp.trim() === "OK") {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Perfil eliminado correctamente',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    AbrirPagina("perfiles");
                } else if (resp.trim() === "CON_USUARIOS") {
                    Swal.fire({ 
                        icon: 'warning', 
                        title: 'Operación denegada', 
                        text: 'No se puede eliminar este perfil porque tiene usuarios activos asociados.' 
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo eliminar el perfil. Verifica que no esté en uso.' });
                }
            });
        }
    });
}
