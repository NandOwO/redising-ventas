// assets/js/inventario.js

$(document).off("click", ".btn-ajuste").on("click", ".btn-ajuste", function() {
    let id = $(this).data("id");
    let nombre = $(this).data("nombre");

    document.getElementById("ajuste-id-producto").value = id;
    document.getElementById("ajuste-nombre-txt").innerText = nombre;
    document.getElementById("ajuste-cantidad").value = "";
    document.getElementById("ajuste-documento").value = "";
    document.getElementById("ajuste-tipo").value = "ENTRADA";

    $("#modalAjuste").modal("show");
});

$(document).off("click", ".btn-historial").on("click", ".btn-historial", async function() {
    let id = $(this).data("id");
    let nombre = $(this).data("nombre");

    document.getElementById("modal-listas-titulo").innerHTML = `<i class="fas fa-history text-info mr-2"></i> Historial de Movimientos: <span class="text-info">${nombre}</span>`;
    document.getElementById("modal-listas-content").innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>';
    
    $("#modalListas").modal("show");

    try {
        const html = await fetch(`views/inventario.php?action=historial&id=${id}`).then(r => r.text());
        document.getElementById("modal-listas-content").innerHTML = html;
    } catch (err) {
        document.getElementById("modal-listas-content").innerHTML = '<div class="alert alert-danger">Error al cargar el historial.</div>';
    }
});

$(document).off("click", ".btn-ventas").on("click", ".btn-ventas", async function() {
    let id = $(this).data("id");
    let nombre = $(this).data("nombre");

    document.getElementById("modal-listas-titulo").innerHTML = `<i class="fas fa-chart-line text-warning mr-2"></i> Historial de Ventas: <span class="text-warning">${nombre}</span>`;
    document.getElementById("modal-listas-content").innerHTML = '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>';
    
    $("#modalListas").modal("show");

    try {
        const html = await fetch(`views/inventario.php?action=ventas&id=${id}`).then(r => r.text());
        document.getElementById("modal-listas-content").innerHTML = html;
    } catch (err) {
        document.getElementById("modal-listas-content").innerHTML = '<div class="alert alert-danger">Error al cargar las ventas.</div>';
    }
});

$(document).off("click", "#btn-guardar-ajuste").on("click", "#btn-guardar-ajuste", async function() {
    const data = {
        id_producto: document.getElementById("ajuste-id-producto").value,
        tipo: document.getElementById("ajuste-tipo").value,
        cantidad: parseInt(document.getElementById("ajuste-cantidad").value),
        documento: document.getElementById("ajuste-documento").value
    };

    if (!data.cantidad || data.cantidad <= 0) {
        Swal.fire({ icon: "error", title: "Cantidad inválida", text: "La cantidad debe ser mayor a 0" });
        return;
    }

    try {
        const res = await fetch("views/inventario.php?action=registrarAjuste", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const json = await res.json();

        if (json.success) {
            Swal.fire({
                icon: 'success',
                title: 'Movimiento registrado',
                text: 'El stock ha sido actualizado correctamente.',
                timer: 2000,
                showConfirmButton: false
            });
            $("#modalAjuste").modal("hide");
            AbrirPagina("inventario");
        } else {
            Swal.fire({ icon: "error", title: "Error", text: json.message || "No se pudo registrar el ajuste." });
        }
    } catch (err) {
        Swal.fire({ icon: "error", title: "Error de conexión", text: "Hubo un problema al contactar el servidor." });
    }
});
