// assets/js/reportes.js
if (!window.reportesJsLoaded) {
    window.reportesJsLoaded = true;

    function cargarTopVendidos() {
        fetch("views/reportes.php?action=topVendidos")
            .then(res => res.json())
            .then(data => {
                const tbody = document.getElementById("tbody-top-vendidos");
                tbody.innerHTML = "";

                if (!data || data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-4"><em>No hay datos disponibles</em></td></tr>`;
                    return;
                }

                data.forEach(item => {
                    tbody.innerHTML += `
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="align-middle pl-3 text-secondary">#${item.id}</td>
                            <td class="align-middle text-left font-weight-bold text-dark">${item.nombre}</td>
                            <td class="align-middle"><span class="badge badge-info px-2 py-1" style="border-radius: 6px;">${item.cantidad_vendida} u.</span></td>
                            <td class="align-middle font-weight-bold text-success pr-3">S/ ${parseFloat(item.ingresos).toFixed(2)}</td>
                        </tr>`;
                });
            })
            .catch(err => console.error("ERROR cargando Top Vendidos:", err));
    }

    function cargarBajoStock() {
        fetch("views/reportes.php?action=bajoStock")
            .then(res => res.json())
            .then(data => {
                const tbody = document.getElementById("tbody-bajo-stock");
                tbody.innerHTML = "";

                if (!data || data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-4"><em>No hay productos con bajo stock</em></td></tr>`;
                    return;
                }

                data.forEach(item => {
                    tbody.innerHTML += `
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="align-middle pl-3 text-secondary">#${item.id}</td>
                            <td class="align-middle text-left font-weight-bold text-dark">${item.nombre}</td>
                            <td class="align-middle"><span class="badge badge-danger px-2 py-1" style="border-radius: 6px;">${item.stock}</span></td>
                            <td class="align-middle text-secondary pr-3">${item.stock_minimo}</td>
                        </tr>`;
                });
            })
            .catch(err => console.error("ERROR cargando Bajo Stock:", err));
    }

    function cargarVendedorTop() {
        fetch("views/reportes.php?action=vendedorTop")
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById("tbody-vendedor");

                if (data.error) {
                    tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-4">${data.error}</td></tr>`;
                    return;
                }

                tbody.innerHTML = `
                    <tr style="background: transparent;">
                        <td class="align-middle text-left pl-4 font-weight-bold text-dark" style="font-size: 1.1rem;"><i class="fas fa-user-circle text-primary mr-2"></i> ${data.vendedor}</td>
                        <td class="align-middle"><span class="badge badge-light border border-secondary px-3 py-2 text-dark" style="border-radius: 8px; font-size: 0.95rem;">${data.total_productos} productos</span></td>
                        <td class="align-middle pr-4"><span class="badge badge-success px-3 py-2" style="border-radius: 8px; font-size: 1rem;">S/ ${parseFloat(data.total_ventas).toFixed(2)}</span></td>
                    </tr>
                `;
            })
            .catch(err => console.error("ERROR cargando Vendedor Top:", err));
    }

    window.exportarPDF = function(tipo) {
        if (tipo === "top") window.open("admin.php?page=reportes&action=exportTopPDF");
        else if (tipo === "bajo") window.open("admin.php?page=reportes&action=export_bajo_pdf");
    };

    window.exportarExcel = function(tipo) {
        if (tipo === "top") window.open("admin.php?page=reportes&action=exportTopExcel");
        else if (tipo === "bajo") window.open("admin.php?page=reportes&action=export_bajo_excel");
    };

    // Initialize calls
    cargarTopVendidos();
    cargarBajoStock();
    cargarVendedorTop();
} else {
    // If already loaded, just re-fetch the data to update the view
    window.cargarTopVendidos?.();
    window.cargarBajoStock?.();
    window.cargarVendedorTop?.();
}
