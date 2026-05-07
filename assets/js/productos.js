if (!window.productosJsLoaded) {
    window.productosJsLoaded = true;

$(document).off("click", "#btn-crear-producto").on("click", "#btn-crear-producto", function() {
    document.getElementById("form-producto").reset();
    document.getElementById("producto-id").value = "";
    
    // Reset imagen
    document.getElementById("imagen-preview").src = "assets/img/default_perfume.png";
    document.getElementById("wrapper-imagen-local").style.display = "block";
    document.getElementById("wrapper-imagen-web").style.display = "none";
    $('input[name="tipo_imagen"][value="local"]').parent().addClass('active').siblings().removeClass('active');

    const tit = document.getElementById("modal-titulo-producto") || document.getElementById("modal-titulo");
    if (tit) tit.innerHTML = '<i class="fas fa-box-open text-primary mr-2"></i> Crear Producto';
});

$(document).off("click", ".btn-editar-producto").on("click", ".btn-editar-producto", function() {
    let id = $(this).data("id");

    fetch("views/productos.php?action=obtener&id=" + id)
        .then(response => response.json())
        .then(data => {
            if (data && data.id) {
                const tit = document.getElementById("modal-titulo-producto") || document.getElementById("modal-titulo");
                if (tit) tit.innerHTML = '<i class="fas fa-edit text-info mr-2"></i> Editar Producto';

                document.getElementById("producto-id").value    = data.id;
                document.getElementById("id_categoria").value   = data.id_categoria;
                document.getElementById("nombre").value         = data.nombre;
                document.getElementById("descripcion").value    = data.descripcion;
                document.getElementById("precio").value         = data.precio;
                document.getElementById("stock_actual").value   = data.stock;
                document.getElementById("stock_minimo").value   = data.stock_minimo;
                document.getElementById("imagen-actual").value  = data.imagen_url || "";

                // Cargar proveedor si existe el select
                const selProv = document.getElementById("id_proveedor");
                if (selProv) selProv.value = data.id_proveedor || "";

                if (data.imagen_url) {
                    let prev = document.getElementById("imagen-preview");
                    prev.src = data.imagen_url;
                    
                    if (data.imagen_url.startsWith('http')) {
                        document.getElementById("imagen_url_web").value = data.imagen_url;
                        document.getElementById("wrapper-imagen-web").style.display = "block";
                        document.getElementById("wrapper-imagen-local").style.display = "none";
                        $('input[name="tipo_imagen"][value="web"]').parent().addClass('active').siblings().removeClass('active');
                    } else {
                        document.getElementById("wrapper-imagen-web").style.display = "none";
                        document.getElementById("wrapper-imagen-local").style.display = "block";
                        $('input[name="tipo_imagen"][value="local"]').parent().addClass('active').siblings().removeClass('active');
                    }
                } else {
                    document.getElementById("imagen-preview").src = "assets/img/default_perfume.png";
                }

                $("#modal-producto").modal("show");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Producto no encontrado.' });
            }
        })
        .catch(err => {
            console.error("Error cargando producto:", err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Error de conexión.' });
        });
});

$(document).off("submit", "#form-producto").on("submit", "#form-producto", function(e) {
    e.preventDefault();
    let isEditing = document.getElementById("producto-id").value !== "";
    let $btn = $(this).find('button[type="submit"]');
    
    // Prevenir doble click
    $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

    let formData = new FormData(this);

    $.ajax({
        url: "views/productos.php?action=guardar",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(resp) {
            resp = resp.trim();
            if (resp === "OK") {
                $("#modal-producto").modal("hide");
                Swal.fire({
                    icon: 'success',
                    title: isEditing ? '¡Producto Actualizado!' : '¡Producto Creado!',
                    showConfirmButton: false,
                    timer: 1500
                });
                AbrirPagina("productos");
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Hubo un error al guardar el producto.' });
            }
        },
        error: function(err) {
            console.error(err);
            Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo conectar con el servidor.' });
        },
        complete: function() {
            $btn.prop('disabled', false).html('Guardar Producto');
        }
    });
});

window.ProductoCambiarEstado = function(id, estadoActual) {
    let nuevoEstado = (estadoActual == 1) ? 0 : 1;
    let textoAccion = nuevoEstado === 1 ? "activado" : "desactivado";
    let token = document.querySelector("input[name='_csrf']")?.value || "";

    $.post("views/productos.php?action=estado", { id: id, estado: nuevoEstado, _csrf: token }, function(resp) {
        resp = resp.trim();
        if (resp === "OK") {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: `Producto ${textoAccion} correctamente`,
                showConfirmButton: false,
                timer: 3000
            });
            AbrirPagina("productos");
        }
    });
};

window.ProductoEliminar = function(id, nombre) {
    Swal.fire({
        title: '¿Eliminar Producto?',
        text: `Se eliminará el producto "${nombre}". Esta acción puede ser reversible si se reactiva.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e53935',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            let token = document.querySelector("input[name='_csrf']")?.value || "";
            $.post("views/productos.php?action=eliminar", { id: id, _csrf: token }, function(resp) {
                if (resp.trim() === "OK") {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Producto eliminado',
                        showConfirmButton: false,
                        timer: 3000
                    });
                    AbrirPagina("productos");
                }
            });
        }
    });
};

// Cambio de tipo de imagen (Local vs Web)
$(document).on("change", 'input[name="tipo_imagen"]', function() {
    if (this.value === "local") {
        $("#wrapper-imagen-local").show();
        $("#wrapper-imagen-web").hide();
    } else {
        $("#wrapper-imagen-local").hide();
        $("#wrapper-imagen-web").show();
    }
});

// Preview imagen local
document.getElementById('imagen')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagen-preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
        
        let fileName = file.name;
        let label = this.nextElementSibling;
        if(label) label.innerText = fileName;
    }
});

// Preview imagen web
document.getElementById('imagen_url_web')?.addEventListener('input', function() {
    const url = this.value.trim();
    if (url) {
        document.getElementById('imagen-preview').src = url;
    } else {
        document.getElementById('imagen-preview').src = "assets/img/default_perfume.png";
    }
});

} // End guard
