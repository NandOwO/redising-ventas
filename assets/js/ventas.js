if (!window.ventasJsLoaded) {
    window.ventasJsLoaded = true;

(function () {

    let cuotasGlobal = [];
    modoEdicion = false;
    productosEditar = [];
    let esEmpleado = false;


    document.getElementById("venta-cuotas").addEventListener("input", function() {
        if (this.value > 24) {
            this.value = 24;
            toast("Máximo 24 cuotas permitidas", "warning");
        }
        generarCuotas();
    });
    document.getElementById("venta-pago-inicial").addEventListener("input", generarCuotas);
    document.getElementById("venta-periodicidad").addEventListener("change", generarCuotas);
    document.getElementById("venta-fecha-inicio").addEventListener("change", generarCuotas);
    document.getElementById("venta-intereses").addEventListener("change", () => {
        renderTablaProductos();
    });


    function toast(msg, type = "success") {
        if (window.Swal) {
            Swal.fire({
                toast: true,
                icon: type,
                title: msg,
                position: "top-end",
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            alert(msg);
        }
    }

    let productosVenta = [];
    let cuotasVenta = [];

    document.addEventListener("click", function (e) {

        if (e.target.closest("#btn-crear")) {

            modoEdicion = false;
            productosEditar = [];


            productosVenta = [];
            cuotasVenta = [];
            document.getElementById("venta-dni").value = "";
            document.getElementById("venta-nombre").value = "";
            document.getElementById("venta-id-cliente").value = "";
            document.getElementById("venta-forma").value = "CONTADO";
            document.getElementById("venta-credito").checked = false;
            document.getElementById("section-credito").style.display = "none";
            document.querySelector("#tabla-productos tbody").innerHTML = "";
            document.querySelector("#tabla-cuotas tbody").innerHTML = "";
            document.getElementById("venta-total").innerText = "0.00";
            $("#modal-venta").modal("show");
        }

        if (e.target.closest("#btn-buscar-dni")) {
            buscarClientePorDni();
        }

        if (e.target.closest("#btn-sin-cliente")) {
            document.getElementById("venta-dni").value = "00000000";
            document.getElementById("venta-nombre").value = "PÚBLICO EN GENERAL";
            document.getElementById("venta-id-cliente").value = "1"; // ID 1 para Público en General
            document.getElementById("section-nuevo-cliente").style.display = "none";
            
            // Forzar Boleta o Nota
            const comp = document.getElementById("venta-comprobante");
            if (comp.value === "FACTURA") comp.value = "BOLETA";
            comp.querySelector('option[value="FACTURA"]').disabled = true;
            obtenerCorrelativo();
            toast("Venta como cliente genérico", "info");
        }

        if (e.target.closest(".btn-detalle")) {
            const id = e.target.closest(".btn-detalle").dataset.id;
            verDetalleVenta(id);
        }

        if (e.target.closest(".btn-editar")) {
            const id = e.target.closest(".btn-editar").dataset.id;
            cargarEdicionVenta(id);
        }

        if (e.target.closest(".btn-pagar")) {
            const id = e.target.closest(".btn-pagar").dataset.id;
            verCuotasVenta(id);
        }

        if (e.target.closest(".btn-anular")) {
            const id = e.target.closest(".btn-anular").dataset.id;
            anularVenta(id);
        }

        if (e.target.closest(".btn-ticket")) {
            const id = e.target.closest(".btn-ticket").dataset.id;
            imprimirComprobante(id);
        }


        if (e.target.closest("#btn-productos")) {
            cargarProductosParaVenta();
        }

        if (e.target.closest(".btn-agregar-producto")) {

            const btn = e.target.closest(".btn-agregar-producto");

            let nuevoProd = {
                id_producto: btn.dataset.id,
                nombre_producto: btn.dataset.nombre,
                stock: btn.dataset.stock,
                cantidad: 1,
                precio_unitario: parseFloat(btn.dataset.precio),
                descuento: 0,
                subtotal: parseFloat(btn.dataset.precio)
            };

            if (modoEdicion) {
                productosEditar.push(nuevoProd);
                renderTablaEditarProductos();
                $("#modal-productos").modal("hide");
                return;
            }

            agregarProducto(
                btn.dataset.id,
                btn.dataset.nombre,
                btn.dataset.stock,
                btn.dataset.precio
            );

            $("#modal-productos").modal("hide");
        }


        if (e.target.closest(".btn-eliminar-producto")) {
            const index = e.target.closest(".btn-eliminar-producto").dataset.index;
            productosVenta.splice(index, 1);
            renderTablaProductos();
        }

        if (e.target.closest("#btn-editar-agregar-producto")) {
            cargarProductosParaVenta();
        }
    });

    document.getElementById("venta-comprobante").addEventListener("change", obtenerCorrelativo);

    document.getElementById("venta-forma").addEventListener("change", function() {
        toggleCredito();
        renderTablaProductos();
    });
    document.getElementById("venta-credito").addEventListener("change", function () {
        if (this.checked) {
            document.getElementById("venta-forma").value = "CREDITO";
            document.getElementById("section-credito").style.display = "block";
        } else {
            document.getElementById("venta-forma").value = "CONTADO";
            document.getElementById("section-credito").style.display = "none";
        }
        renderTablaProductos();
    });

    document.getElementById("venta-dni").addEventListener("input", function () {
        const doc = this.value.trim();
        const comp = document.getElementById("venta-comprobante");
        const optFactura = comp.querySelector('option[value="FACTURA"]');
        const optBoleta = comp.querySelector('option[value="BOLETA"]');
        const optNota = comp.querySelector('option[value="NOTA"]');

        if (!optFactura) return;

        if (doc.length === 11) {
            // RUC -> OBLIGATORIO FACTURA
            comp.value = "FACTURA";
            optFactura.disabled = false;
            if(optBoleta) optBoleta.disabled = true;
            if(optNota) optNota.disabled = true;
            obtenerCorrelativo();
        } else if (doc.length === 8) {
            // DNI -> BOLETA o NOTA
            if (comp.value === "FACTURA") comp.value = "BOLETA";
            optFactura.disabled = true;
            if(optBoleta) optBoleta.disabled = false;
            if(optNota) optNota.disabled = false;
            obtenerCorrelativo();
        } else {
            optFactura.disabled = false;
            if(optBoleta) optBoleta.disabled = false;
            if(optNota) optNota.disabled = false;
        }
    });



    async function buscarClientePorDni() {

        const doc = document.getElementById("venta-dni").value.trim();

        if (doc.length !== 8 && doc.length !== 11) {
            toast("Ingrese DNI (8) o RUC (11) válido", "warning");
            return;
        }

        const btn = document.getElementById("btn-buscar-dni");
        const icon = btn.querySelector("i");
        icon.classList.replace("fa-search", "fa-spinner");
        icon.classList.add("fa-spin");
        btn.disabled = true;

        try {

            //buscamos en bd
            const respBD = await fetch(`admin.php?page=ventas&action=buscarClienteBD&documento=${doc}`);
            const dataBD = await respBD.json();

            if (dataBD.exito && dataBD.cliente) {
                document.getElementById("venta-nombre").value = dataBD.cliente.nombre_completo;
                document.getElementById("venta-id-cliente").value = dataBD.cliente.id_cliente;
                
                esEmpleado = dataBD.cliente.es_empleado || false;
                if (esEmpleado) {
                    toast("Empleado detectado: Se aplicará 5% de descuento", "info");
                } else {
                    toast("Cliente encontrado en la base de datos", "success");
                }

                icon.classList.remove("fa-spin");
                icon.classList.replace("fa-spinner", "fa-search");
                btn.disabled = false;
                renderTablaProductos();
                return;
            }

            //consulta en backend (el backend llama a la API externa)
            const respAPI = await fetch(`views/clientes.php?action=buscarDocumento&documento=${doc}`);
            const json = await respAPI.json();

            if (!json.exito) {
                // No existe en BD ni en API
                document.getElementById("section-nuevo-cliente").style.display = "flex";
                document.getElementById("venta-nombre").value = "";
                document.getElementById("venta-id-cliente").value = "";
                esEmpleado = false;
                toast("Cliente no encontrado, por favor regístrelo", "info");
                
                icon.classList.remove("fa-spin");
                icon.classList.replace("fa-spinner", "fa-search");
                btn.disabled = false;
                renderTablaProductos();
                return;
            }

            // Encontrado en API externa (Reniec/Sunat)
            let nombre = json.nombre || "";
            document.getElementById("venta-nombre").value = nombre;
            document.getElementById("venta-id-cliente").value = ""; // Se creará al guardar
            document.getElementById("section-nuevo-cliente").style.display = "flex";
            
            esEmpleado = json.es_empleado || false;
            if (esEmpleado) {
                toast("Empleado detectado: Se aplicará 5% de descuento", "info");
            } else {
                toast("Cliente encontrado en RENIEC/SUNAT, complete los datos", "success");
            }
            
            icon.classList.remove("fa-spin");
            icon.classList.replace("fa-spinner", "fa-search");
            btn.disabled = false;
            renderTablaProductos();
            return;
        } catch (error) {
            console.log(error);
            toast("Error buscando cliente", "error");
        }

        icon.classList.remove("fa-spin");
        icon.classList.replace("fa-spinner", "fa-search");
        btn.disabled = false;
    }

    async function anularVenta(id) {
        Swal.fire({
            title: '¿Anular Venta?',
            text: "Esta acción no se puede deshacer y devolverá el stock.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, anular',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append("id", id);
                data.append("_csrf", document.querySelector('input[name="_csrf"]')?.value || '');

                fetch("admin.php?page=ventas&action=anular", {
                    method: "POST",
                    body: data
                })
                .then(r => r.json())
                .then(json => {
                    if (json.exito) {
                        toast("Venta anulada", "success");
                        AbrirPagina("ventas");
                    } else {
                        toast(json.mensaje || "Error al anular", "error");
                    }
                });
            }
        });
    }

    function imprimirComprobante(id) {
        window.open(`views/ticket.php?id=${id}`, '_blank');
    }




    async function obtenerCorrelativo() {
        const tipo = document.getElementById("venta-comprobante").value;
        let resp = await fetch(`admin.php?page=ventas&action=correlativo&tipo=${tipo}`);
        let json = await resp.json();

        if (json.exito) {
            document.getElementById("venta-nro-doc").value = json.nro_documento;
        }
    }




    function toggleCredito() {
        const select = document.getElementById("venta-forma").value;
        const check = document.getElementById("venta-credito");

        if (select === "CREDITO") {
            check.checked = true;
            document.getElementById("section-credito").style.display = "block";
        } else {
            check.checked = false;
            document.getElementById("section-credito").style.display = "none";
        }
    }



    function generarCuotas(totalManual = null) {
        let total = totalManual;
        if (total === null) {
            const elTotal = document.getElementById("venta-total");
            total = elTotal ? parseFloat(elTotal.innerText) : 0;
        }

        const pagoInicial = parseFloat(document.getElementById("venta-pago-inicial").value) || 0;
        const numCuotas = parseInt(document.getElementById("venta-cuotas").value) || 1;
        const periodicidad = document.getElementById("venta-periodicidad").value;
        const fechaInicio = document.getElementById("venta-fecha-inicio").value;

        const tbody = document.querySelector("#tabla-cuotas tbody");
        if (!tbody) return;
        
        tbody.innerHTML = "";
        cuotasVenta = [];

        if (fechaInicio === "" || numCuotas < 1) return;

        const deuda = total - pagoInicial;
        const montoCuota = deuda / numCuotas;

        let dias = 30;
        if (periodicidad === "QUINCENAL") dias = 15;
        if (periodicidad === "SEMANAL") dias = 7;

        // Usar formato compatible con Date para evitar desfases de zona horaria
        let partesFecha = fechaInicio.split("-");
        let fecha = new Date(partesFecha[0], partesFecha[1] - 1, partesFecha[2], 12, 0, 0);

        for (let i = 1; i <= numCuotas; i++) {
            let f = fecha.toISOString().split("T")[0];

            cuotasVenta.push({
                numero_cuota: i,
                fecha: f,
                monto: montoCuota
            });

            tbody.innerHTML += `
                <tr>
                    <td>${i}</td>
                    <td><input type="date" class="form-control fecha-cuota" value="${f}"></td>
                    <td><input type="number" class="form-control monto-cuota" value="${montoCuota.toFixed(2)}"></td>
                    <td><span class="badge badge-warning">PENDIENTE</span></td>
                </tr>
            `;

            fecha.setDate(fecha.getDate() + dias);
        }
    }




    async function cargarProductosParaVenta() {
        try {
            let resp = await fetch("admin.php?page=productos&action=listarTodos");
            let productos = await resp.json();

            let tbody = document.querySelector("#tabla-buscar-productos tbody");
            tbody.innerHTML = "";

            productos.forEach(p => {
                tbody.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.nombre}</td>
                        <td>${p.stock}</td>
                        <td>S/ ${p.precio}</td>
                        <td>
                            <button class="btn btn-success btn-sm btn-agregar-producto"
                                data-id="${p.id}"
                                data-nombre="${p.nombre}"
                                data-stock="${p.stock}"
                                data-precio="${p.precio}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            $("#modal-productos").modal("show");

        } catch (error) {
            toast("Error cargando productos", "error");
        }
    }

    window.cargarProductosParaVenta = cargarProductosParaVenta;



    function agregarProducto(id, nombre, stock, precio) {
        let stockNum = parseInt(stock) || 0;
        
        // Buscar si ya existe en la lista de venta actual
        let existente = productosVenta.find(p => p.id_producto == id);
        
        if (existente) {
            if (existente.cantidad + 1 > stockNum) {
                toast("Stock insuficiente para este producto (" + stockNum + " disponibles)", "error");
                return;
            }
            existente.cantidad++;
            renderTablaProductos();
            return;
        }

        // Si no existe, validar stock para la primera unidad
        if (stockNum <= 0) {
            toast("No hay stock disponible para " + nombre, "error");
            return;
        }

        const prod = {
            id_producto: id,
            nombre_producto: nombre,
            stock: stockNum,
            cantidad: 1,
            precio_unitario: parseFloat(precio),
            descuento: esEmpleado ? (parseFloat(precio) * 0.05) : 0,
            subtotal: 0 // Se calcula en render
        };

        if (modoEdicion) {
            // En edición manejamos productosEditar
            let extEditar = productosEditar.find(p => p.id_producto == id);
            if (extEditar) {
                if (extEditar.cantidad + 1 > stockNum) {
                    toast("Stock insuficiente", "error");
                    return;
                }
                extEditar.cantidad++;
            } else {
                productosEditar.push(prod);
            }
            renderTablaEditarProductos();
        } else {
            productosVenta.push(prod);
            renderTablaProductos();
        }
    }




    function renderTablaProductos() {
        let html = "";
        let runningTotal = 0;

        console.log("Renderizando tabla. Productos en lista:", productosVenta.length);

        productosVenta.forEach((p, i) => {
            // Recalcular descuento de empleado si es necesario
            if (esEmpleado && (!p.descuento || p.descuento === 0)) {
                p.descuento = p.precio_unitario * 0.05;
            }

            let subtotal = (parseFloat(p.precio_unitario) - parseFloat(p.descuento || 0)) * parseFloat(p.cantidad);
            p.subtotal = subtotal;
            runningTotal += subtotal;

            html += `
                <tr>
                    <td>${p.id_producto}</td>
                    <td>${p.nombre_producto}</td>
                    <td>${p.stock}</td>
                    <td><input type="number" class="form-control cant-prod" data-index="${i}" value="${p.cantidad}"></td>
                    <td><input type="number" class="form-control precio-prod" data-index="${i}" value="${p.precio_unitario}" readonly></td>
                    <td><input type="number" class="form-control desc-prod" data-index="${i}" value="${p.descuento}"></td>
                    <td>S/ ${subtotal.toFixed(2)}</td>
                    <td><button class="btn btn-danger btn-sm btn-eliminar-producto" data-index="${i}"><i class="fas fa-trash"></i></button></td>
                </tr>
            `;
        });

        const formaPago = document.getElementById("venta-forma").value;
        const interesesEl = document.getElementById("venta-intereses");
        const aplicarIntereses = interesesEl ? interesesEl.value : 'NO';
        
        let markup = 0;
        if (formaPago === "CREDITO" && aplicarIntereses === "SI") {
            markup = runningTotal * 0.10;
        }

        const finalTotal = runningTotal + markup;
        const subtotalBase = finalTotal / 1.18;
        const igv = finalTotal - subtotalBase;

        // Actualizar cuerpo de tabla
        const tbody = document.querySelector("#tabla-productos tbody");
        if (tbody) tbody.innerHTML = html;
        
        // Actualizar resumen de totales
        let calculationHtml = `
            <div class="text-right text-muted mb-2" style="font-size: 0.9rem; line-height: 1.5;">
                Subtotal: S/ ${subtotalBase.toFixed(2)}<br>
                IGV (18%): S/ ${igv.toFixed(2)}<br>
                ${markup > 0 ? `Recargo Crédito (10%): S/ ${markup.toFixed(2)}<br>` : ''}
            </div>
            <h3 class="font-weight-bold text-success mb-0">Total a Pagar: S/ <span id="venta-total">${finalTotal.toFixed(2)}</span></h3>
        `;
        
        const totalContainer = document.getElementById("total-container");
        if (totalContainer) {
            totalContainer.innerHTML = calculationHtml;
        }

        // Sincronizar cuotas si es crédito
        if (formaPago === "CREDITO") {
            generarCuotas(finalTotal);
        }

        // Re-vincular eventos de inputs
        document.querySelectorAll(".cant-prod, .precio-prod, .desc-prod").forEach(input => {
            input.addEventListener("input", () => {
                const i = input.dataset.index;
                let nuevaCant = parseFloat(document.querySelector(`.cant-prod[data-index="${i}"]`).value) || 0;
                
                if (nuevaCant > productosVenta[i].stock) {
                    toast("Stock insuficiente (Max: " + productosVenta[i].stock + ")", "warning");
                    nuevaCant = productosVenta[i].stock;
                    document.querySelector(`.cant-prod[data-index="${i}"]`).value = nuevaCant;
                }

                productosVenta[i].cantidad = nuevaCant;
                productosVenta[i].precio_unitario = parseFloat(document.querySelector(`.precio-prod[data-index="${i}"]`).value) || 0;
                productosVenta[i].descuento = parseFloat(document.querySelector(`.desc-prod[data-index="${i}"]`).value) || 0;
                renderTablaProductos();
            });
        });
    }



    async function guardarVenta() {
        let idCliente = document.getElementById("venta-id-cliente").value;
        const dniRuc = document.getElementById("venta-dni").value.trim();
        const nombre = document.getElementById("venta-nombre").value.trim();
        const sectionNuevo = document.getElementById("section-nuevo-cliente");

        // Si no hay id_cliente pero hay datos de nuevo cliente, lo creamos primero
        if (idCliente === "" && sectionNuevo.style.display !== "none" && dniRuc && nombre) {
            try {
                const dataCliente = new FormData();
                dataCliente.append("documento", dniRuc);
                dataCliente.append("nombre", nombre);
                dataCliente.append("direccion", document.getElementById("venta-nuevo-direccion").value);
                dataCliente.append("telefono", document.getElementById("venta-nuevo-telefono").value);
                dataCliente.append("correo", document.getElementById("venta-nuevo-correo").value);
                dataCliente.append("_csrf", document.querySelector('input[name="_csrf"]')?.value || '');

                const respC = await fetch("admin.php?page=ventas&action=crearClienteAuto", {
                    method: "POST",
                    body: dataCliente
                });
                const jsonC = await respC.json();
                if (jsonC.id) {
                    idCliente = jsonC.id;
                    document.getElementById("venta-id-cliente").value = idCliente;
                } else {
                    toast("No se pudo registrar al cliente automáticamente", "error");
                    return;
                }
            } catch (err) {
                toast("Error al registrar cliente", "error");
                return;
            }
        }

        if (idCliente === "") {
            toast("Seleccione un cliente o use 'Venta sin cliente'", "warning");
            return;
        }

        const formaPago = document.getElementById("venta-forma").value;
        const total = parseFloat(document.getElementById("venta-total").innerText) || 0;

        if (formaPago === "CREDITO") {
            const fechaInicio = document.getElementById("venta-fecha-inicio").value;
            if (!fechaInicio) {
                toast("Debe seleccionar la fecha de la primera cuota", "warning");
                return;
            }
        }
        const pagoInicial = parseFloat(document.getElementById("venta-pago-inicial").value) || 0;
        const deuda = total - pagoInicial;


        let cuotas = [];

        if (formaPago === "CREDITO") {
            let filas = document.querySelectorAll("#tabla-cuotas tbody tr");

            if (filas.length === 0) {
                generarCuotas();
                filas = document.querySelectorAll("#tabla-cuotas tbody tr");
            }

            if (filas.length === 0) {
                toast("Debe generar las cuotas para una venta al crédito", "warning");
                return;
            }

            filas.forEach((tr, i) => {
                const fecha = tr.querySelector(".fecha-cuota")?.value || null;
                const monto = parseFloat(tr.querySelector(".monto-cuota")?.value) || 0;

                cuotas.push({
                    numero_cuota: i + 1,
                    fecha: fecha,
                    monto: monto
                });
            });
        }



        const data = new FormData();
        data.append("id_cliente", idCliente);
        data.append("tipo_comprobante", document.getElementById("venta-comprobante").value);
        data.append("nro_documento", document.getElementById("venta-nro-doc").value);
        data.append("forma_pago", formaPago);
        data.append("total", total);
        data.append("pago_inicial", pagoInicial);
        data.append("deuda_total", deuda);
        data.append("num_cuotas", cuotas.length);
        data.append("periodicidad", document.getElementById("venta-periodicidad").value);
        data.append("estado_credito", formaPago === "CREDITO" ? "PENDIENTE" : "");
        data.append("productos", JSON.stringify(productosVenta));
        data.append("cuotas", JSON.stringify(cuotas));

        fetch("admin.php?page=ventas&action=guardar", {
            method: "POST",
            body: data
        })
            .then(r => r.text())
            .then(txt => {
                console.log("RESPUESTA BRUTA DEL SERVIDOR");
                console.log(txt);

                try {
                    const json = JSON.parse(txt);
                    if (json.exito) {
                        toast("Venta registrada", "success");
                        $("#modal-venta").modal("hide");
                        AbrirPagina("ventas");
                    } else {
                        toast(json.mensaje || "Error al guardar", "error");
                    }
                } catch (e) {
                    console.error("NO ES JSON. RESPUESTA COMPLETA:");
                    console.error(txt);
                    toast("ERROR: La respuesta no es JSON (ver consola)", "error");
                }
            });
    }

    async function verCuotasVenta(id) {
        document.getElementById("cuotas-id-venta").value = id;
        fetch(`admin.php?page=ventas&action=detalle&id=${id}`)
            .then(r => r.json())
            .then(json => {
                const tbody = document.getElementById("tabla-cuotas-body");
                tbody.innerHTML = "";
                let encontroPendiente = false;
                json.cuotas.forEach(c => {
                    const pagado = parseFloat(c.monto_pagado || 0);
                    const total = parseFloat(c.monto_cuota || 0);
                    const saldo = total - pagado;
                    
                    let btnPagar = '-';
                    if (c.estado === 'PENDIENTE') {
                        if (!encontroPendiente) {
                            btnPagar = `<button class="btn btn-sm btn-success btn-pagar-cuota" data-id="${c.id_cuota}"><i class="fas fa-check"></i> Pagar</button>`;
                            encontroPendiente = true;
                        } else {
                            btnPagar = `<button class="btn btn-sm btn-secondary" disabled style="opacity:0.6; cursor:not-allowed;" title="Debe pagar la cuota anterior primero"><i class="fas fa-lock"></i> Bloqueado</button>`;
                        }
                    }
                    
                    const isPagada = (c.estado === 'PAGADO' || c.estado === 'PAGADA');

                    tbody.innerHTML += `
                        <tr>
                            <td>${c.numero_cuota}</td>
                            <td>${c.fecha_programada}</td>
                            <td>S/ ${total.toFixed(2)}</td>
                            <td class="text-success">S/ ${pagado.toFixed(2)}</td>
                            <td class="text-danger">S/ ${saldo.toFixed(2)}</td>
                            <td><span class="badge badge-${isPagada ? 'success' : 'warning'}">${c.estado}</span></td>
                            <td>${btnPagar}</td>
                        </tr>
                    `;
                });
                $("#modal-cuotas").modal("show");
            });
    }

    $(document).on("click", ".btn-pagar-cuota", function() {
        const idCuota = $(this).data("id");
        const token = document.querySelector('input[name="_csrf"]')?.value || '';

        Swal.fire({
            title: '¿Confirmar Pago?',
            text: "Se registrará el pago de esta cuota.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, pagar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append("id_cuota", idCuota);
                data.append("_csrf", token);

                fetch("admin.php?page=ventas&action=pagarCuota", {
                    method: "POST",
                    body: data
                })
                .then(r => r.json())
                .then(json => {
                    if (json.exito) {
                        toast("Pago realizado", "success");
                        verCuotasVenta(document.getElementById("cuotas-id-venta").value);
                        // No cerramos el modal para que pueda pagar más
                    } else {
                        toast(json.mensaje || "Error al pagar", "error");
                    }
                });
            }
        });
    });

    async function cargarEdicionVenta(id) {
        modoEdicion = true;
        fetch(`admin.php?page=ventas&action=obtenerVenta&id=${id}`)
            .then(r => r.json())
            .then(json => {
                document.getElementById("edit-id-venta").value = id;
                document.getElementById("edit-cliente").value = json.venta.cliente;
                document.getElementById("edit-vendedor").value = json.venta.vendedor;
                document.getElementById("edit-forma").value = json.venta.forma_pago;
                document.getElementById("edit-comprobante").value = json.venta.tipo_comprobante;
                document.getElementById("edit-nro-doc").value = json.venta.nro_documento;
                document.getElementById("edit-pago-inicial").value = json.venta.pago_inicial;
                document.getElementById("edit-total").innerText = parseFloat(json.venta.total).toFixed(2);
                
                productosEditar = json.detalle.map(d => ({
                    id_producto: d.id_producto,
                    nombre_producto: d.nombre_producto,
                    cantidad: d.cantidad,
                    precio_unitario: d.precio_unitario,
                    descuento: d.descuento,
                    subtotal: d.subtotal,
                    stock: d.stock
                }));
                
                renderTablaEditarProductos();
                $("#modal-editar-venta").modal("show");
            });
    }

    function renderTablaEditarProductos() {
        let html = "";
        let total = 0;
        productosEditar.forEach((p, i) => {
            let sub = (p.cantidad * p.precio_unitario) - p.descuento;
            total += sub;
            html += `
                <tr>
                    <td class="text-left">${p.nombre_producto}</td>
                    <td><input type="number" class="form-control edit-cant" data-index="${i}" value="${p.cantidad}"></td>
                    <td><input type="number" class="form-control edit-prec" data-index="${i}" value="${p.precio_unitario}" readonly></td>
                    <td><input type="number" class="form-control edit-desc" data-index="${i}" value="${p.descuento}"></td>
                    <td>S/ ${sub.toFixed(2)}</td>
                    <td><button class="btn btn-danger btn-sm btn-del-edit" data-index="${i}"><i class="fas fa-trash"></i></button></td>
                </tr>
            `;
        });
        document.querySelector("#tabla-editar-productos tbody").innerHTML = html;
        document.getElementById("edit-total").innerText = total.toFixed(2);
    }

    $(document).on("input", ".edit-cant, .edit-prec, .edit-desc", function() {
        const i = $(this).data("index");
        const row = $(this).closest("tr");
        let nuevaCant = parseFloat(row.find(".edit-cant").val()) || 0;
        
        // Validar stock si tenemos la info
        if (productosEditar[i].stock && nuevaCant > productosEditar[i].stock) {
            toast("Stock insuficiente", "warning");
            nuevaCant = productosEditar[i].stock;
            row.find(".edit-cant").val(nuevaCant);
        }

        productosEditar[i].cantidad = nuevaCant;
        productosEditar[i].precio_unitario = parseFloat(row.find(".edit-prec").val()) || 0;
        productosEditar[i].descuento = parseFloat(row.find(".edit-desc").val()) || 0;
        renderTablaEditarProductos();
    });

    $(document).on("click", ".btn-del-edit", function() {
        const i = $(this).data("index");
        productosEditar.splice(i, 1);
        renderTablaEditarProductos();
    });

    function verDetalleVenta(id) {
        fetch(`admin.php?page=ventas&action=detalle&id=${id}`)
            .then(r => r.json())
            .then(json => {
                let html = `
                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted mb-1">Cliente</h6>
                            <p class="font-weight-bold mb-0">${json.venta.cliente}</p>
                        </div>
                        <div class="col-6 text-right">
                            <h6 class="text-muted mb-1">Documento</h6>
                            <p class="font-weight-bold mb-0">${json.venta.nro_documento}</p>
                        </div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-6">
                            <h6 class="text-muted mb-1">Vendedor</h6>
                            <p class="font-weight-bold mb-0">${json.venta.vendedor}</p>
                        </div>
                        <div class="col-6 text-right">
                            <h6 class="text-muted mb-1">Fecha</h6>
                            <p class="font-weight-bold mb-0">${json.venta.fecha}</p>
                        </div>
                    </div>
                    <hr>
                    <h6 class="font-weight-bold mb-3">Productos</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <thead class="bg-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cant</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                json.detalle.forEach(p => {
                    html += `
                        <tr>
                            <td>${p.nombre_producto}</td>
                            <td class="text-center">${p.cantidad}</td>
                            <td class="text-right">S/ ${parseFloat(p.precio_unitario).toFixed(2)}</td>
                            <td class="text-right font-weight-bold">S/ ${parseFloat(p.subtotal).toFixed(2)}</td>
                        </tr>
                    `;
                });

                html += `
                            </tbody>
                        </table>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-8 text-right"><h6 class="text-muted">Total:</h6></div>
                        <div class="col-4 text-right"><h5 class="font-weight-bold text-success">S/ ${parseFloat(json.venta.total).toFixed(2)}</h5></div>
                    </div>
                `;

                if (json.cuotas && json.cuotas.length > 0) {
                    html += `
                        <hr>
                        <h6 class="font-weight-bold mb-3">Resumen de Cuotas</h6>
                        <div class="table-responsive">
                            <table class="table table-sm text-center">
                                <thead class="bg-light text-muted" style="font-size: 0.8rem;">
                                    <tr>
                                        <th>#</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    json.cuotas.forEach(c => {
                        html += `
                            <tr>
                                <td>${c.numero_cuota}</td>
                                <td>${c.fecha_programada}</td>
                                <td>S/ ${parseFloat(c.monto_cuota).toFixed(2)}</td>
                                <td><span class="badge badge-${c.estado === 'PAGADO' ? 'success' : 'warning'}" style="font-size: 0.7rem;">${c.estado}</span></td>
                            </tr>
                        `;
                    });
                    html += `</tbody></table></div>`;
                }

                document.getElementById("detalle-body").innerHTML = html;
                $("#modal-detalle").modal("show");
            });
    }

    $(document).on("click", "#btn-guardar-edicion", function() {
        const idVenta = document.getElementById("edit-id-venta").value;
        const total = parseFloat(document.getElementById("edit-total").innerText) || 0;
        const token = document.querySelector('input[name="_csrf"]')?.value || '';

        const data = new FormData();
        data.append("id_venta", idVenta);
        data.append("total", total);
        data.append("productos", JSON.stringify(productosEditar));
        data.append("_csrf", token);

        fetch("admin.php?page=ventas&action=guardarEdicion", {
            method: "POST",
            body: data
        })
        .then(r => r.json())
        .then(json => {
            if (json.exito) {
                toast("Venta actualizada", "success");
                $("#modal-editar-venta").modal("hide");
                AbrirPagina("ventas");
            } else {
                toast(json.mensaje || "Error al actualizar", "error");
            }
        });
    });

    document.addEventListener("click", function (e) {
    if (e.target.closest("#btn-guardar-venta")) {
        guardarVenta();
    }
});


})();

document.addEventListener("keyup", function () {
    const input = document.getElementById("buscarVenta");
    if (!input) return;
    const filtro = input.value.toLowerCase();
    const filas = document.querySelectorAll("#tabla-ventas tbody tr");
    filas.forEach(fila => {
        fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? "" : "none";
    });
});


document.getElementById("btn-sin-cliente").addEventListener("click", () => {

    document.getElementById("venta-dni").value = "";
    document.getElementById("venta-nombre").value = "CLIENTE ANÓNIMO";
    document.getElementById("venta-id-cliente").value = 0;

    toast("Venta registrada sin cliente", "info");
});


$(document).on("click", ".btn-anular", function () {
    let id = $(this).data("id");

    Swal.fire({
        title: "¿Anular venta?",
        text: "¿Desea realizar esta acción?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (!result.isConfirmed) return;

        fetch("admin.php?page=ventas&action=anular", {
            method: "POST",
            body: new URLSearchParams({ id: id })
        })
            .then(r => r.json())
            .then(data => {
                Swal.fire("Correcto", data.mensaje, "success");

                actualizarFilaVenta(id);
            })
            .catch(() => {
                Swal.fire("Error", "No se pudo anular la venta", "error");
            });
    });
});




$(document).on("click", ".btn-pagar", function () {

    let idVenta = $(this).data("id");
    $("#cuotas-id-venta").val(idVenta);

    $("#tabla-cuotas-body").html("");
    cuotasGlobal = [];

    $.ajax({
        url: "admin.php?page=ventas&action=detalle",
        data: { id: idVenta },
        dataType: "json",
        success: function (res) {

            let cuotas = res.cuotas;


            cuotas.sort((a, b) => a.numero_cuota - b.numero_cuota);


            cuotasGlobal = cuotas;

            let html = "";

            cuotas.forEach(c => {
                html += `
                    <tr>
                        <td>${c.numero_cuota}</td>
                        <td>${c.fecha_programada}</td>
                        <td>S/ ${parseFloat(c.monto_cuota).toFixed(2)}</td>
                        <td>S/ ${parseFloat(c.monto_pagado).toFixed(2)}</td>
                        <td>S/ ${parseFloat(c.saldo).toFixed(2)}</td>
                        <td>
                            <span class="badge badge-${c.estado === 'PAGADA' ? 'success' :
                        c.estado === 'PARCIAL' ? 'info' : 'warning'
                    }">${c.estado}</span>
                        </td>
                        <td>
                            ${c.estado === "PAGADA"
                        ? '<span class="text-success">✔</span>'
                        : `<button class="btn btn-success btn-sm btn-pagar-cuota" data-id="${c.id_cuota}">
                                        <i class="fas fa-dollar-sign"></i> Pagar
                                   </button>`
                    }
                        </td>
                    </tr>
                `;
            });

            $("#tabla-cuotas-body").html(html);
            $("#modal-cuotas").modal("show");
        }
    });

});





$(document).on("click", ".btn-pagar-cuota", function () {

    let idCuota = $(this).data("id");


    cuotasGlobal.sort((a, b) => a.numero_cuota - b.numero_cuota);

    const cuotaActual = cuotasGlobal.find(c => c.id_cuota == idCuota);

    if (!cuotaActual) {
        Swal.fire("Error", "No se encontró la información de la cuota.", "error");
        return;
    }

    if (cuotaActual.numero_cuota > 1) {

        const cuotaAnterior = cuotasGlobal.find(
            c => c.numero_cuota == (cuotaActual.numero_cuota - 1)
        );

        if (!cuotaAnterior || cuotaAnterior.estado !== "PAGADA") {
            Swal.fire(
                "Pago no permitido",
                "Debes pagar primero las cuotas anteriores.",
                "warning"
            );
            return;
        }
    }

    Swal.fire({
        title: "¿Pagar esta cuota?",
        text: "¿Desea realizar esta acción?",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Sí, pagar",
        cancelButtonText: "Cancelar"
    }).then((r) => {

        if (!r.isConfirmed) return;

        $.ajax({
            url: "admin.php?page=ventas&action=pagarCuota",
            method: "POST",
            data: { id_cuota: idCuota },
            dataType: "json",
            success: function (resp) {

                if (!resp.exito) {
                    Swal.fire("Pago no permitido", resp.mensaje || "No se pudo pagar la cuota.", "warning");
                    return;
                }

                Swal.fire("Correcto", "Cuota pagada", "success");
                cargarCuotasEnModal($("#cuotas-id-venta").val());
                actualizarFilaVenta($("#cuotas-id-venta").val());

                setTimeout(() => {
                    $("#modal-cuotas").modal("hide");
                    $("#modal-cuotas").modal("show");
                }, 200);
            }
        });
    });
});


function actualizarFilaVenta(idVenta) {

    $.ajax({
        url: "admin.php?page=ventas&action=listar",
        method: "GET",
        dataType: "json",
        success: function (lista) {

            let v = lista.find(item => item.id_venta == idVenta);
            if (!v) return;

            let fila = $(`#fila-venta-${idVenta}`);


            fila.find(".col-deuda").text(
                v.deuda_total > 0 ? `S/ ${parseFloat(v.deuda_total).toFixed(2)}` : "-"
            );


            let estadoHtml = "";

            if (v.estado_credito === "ANULADA") {
                estadoHtml = '<span class="badge badge-danger">Anulada</span>';
            } else if (v.forma_pago === "CONTADO" || v.estado_credito === "PAGADO") {
                estadoHtml = '<span class="badge badge-success">Pagada</span>';
            } else if (v.estado_credito === "PARCIAL") {
                estadoHtml = '<span class="badge badge-info">Parcial</span>';
            } else {
                estadoHtml = '<span class="badge badge-warning">Pendiente</span>';
            }

            fila.find(".col-estado").html(estadoHtml);


            fila.find(".col-progreso").html(`
                <div class="d-flex flex-column" style="min-width: 80px;">
                    <span class="badge badge-info mb-1 text-center" style="font-size: 14px;">
                        ${v.progreso_credito}
                    </span>

                    <div class="progress" style="height: 15px; border-radius: 5px;">
                        <div class="progress-bar bg-info" role="progressbar"
                            style="width:${v.progreso_credito_porcentaje}% ; border-radius: 5px;">
                        </div>
                    </div>
               </div>
            `);

            let accionesHtml = `
                <button class="btn btn-info btn-sm btn-detalle" data-id="${v.id_venta}">
                <i class="fas fa-eye"></i>
                </button>
            `;


            if (v.estado_credito !== "ANULADA") {
                accionesHtml += `
                     <button class="btn btn-success btn-sm btn-pagar" data-id="${v.id_venta}">
                     <i class="fas fa-dollar-sign"></i>
                     </button>
                `;
            } else {
                accionesHtml += `
                <button class="btn btn-success btn-sm" disabled>
                   <i class="fas fa-dollar-sign"></i>
                </button>
                `;
            }


            if (v.estado_credito !== "ANULADA") {
                accionesHtml += `
                <button class="btn btn-danger btn-sm btn-anular" data-id="${v.id_venta}">
                <i class="fas fa-ban"></i>
                </button>
                `;
            } else {
                accionesHtml += `
                <button class="btn btn-danger btn-sm" disabled>
                <i class="fas fa-ban"></i>
                </button>
                `;
            }

            accionesHtml += `
            <button class="btn btn-secondary btn-sm btn-ticket" data-id="${v.id_venta}">
            <i class="fas fa-receipt"></i>
            </button>

            <button class="btn btn-dark btn-sm btn-pdf" data-id="${v.id_venta}">
            <i class="fas fa-file-pdf"></i>
            </button>
            `;

            fila.find(".col-acciones").html(accionesHtml);
        }
    });
}



function cargarCuotasEnModal(idVenta) {

    $("#tabla-cuotas-body").html("");
    cuotasGlobal = [];

    $.ajax({
        url: "admin.php?page=ventas&action=detalle",
        data: { id: idVenta },
        dataType: "json",
        success: function (res) {


            res.cuotas.sort((a, b) => a.numero_cuota - b.numero_cuota);

            cuotasGlobal = res.cuotas;

            let html = "";

            res.cuotas.forEach(c => {
                html += `
                    <tr>
                        <td>${c.numero_cuota}</td>
                        <td>${c.fecha_programada}</td>
                        <td>S/ ${parseFloat(c.monto_cuota).toFixed(2)}</td>
                        <td>S/ ${parseFloat(c.monto_pagado).toFixed(2)}</td>
                        <td>S/ ${parseFloat(c.saldo).toFixed(2)}</td>
                        <td>
                            <span class="badge badge-${c.estado === 'PAGADA' ? 'success' :
                        c.estado === 'PARCIAL' ? 'info' : 'warning'
                    }">${c.estado}</span>
                        </td>
                        <td>
                            ${c.estado === 'PAGADA'
                        ? '<span class="text-success">✔</span>'
                        : `<button class="btn btn-success btn-sm btn-pagar-cuota" data-id="${c.id_cuota}">
                                    <i class="fas fa-dollar-sign"></i> Pagar
                                </button>`
                    }
                        </td>
                    </tr>
                `;
            });

            $("#tabla-cuotas-body").html(html);
        }
    });
}




document.addEventListener("click", function (e) {
    let btn = e.target.closest(".btn-editar");
    if (!btn) return;

    let idVenta = btn.dataset.id;


    let idPerfil = ID_PERFIL;
    console.log("ID PERFIL JS:", idPerfil);


    if (parseInt(idPerfil) === 1) {
        abrirEdicionVenta(idVenta);
        return;
    }

    Swal.fire({
        title: "Contraseña requerida",
        text: "Ingrese contraseña de administrador",
        input: "password",
        inputAttributes: {
            autocapitalize: "off",
            autocomplete: "new-password"
        },
        showCancelButton: true,
        confirmButtonText: "Validar"
    }).then(res => {

        if (!res.isConfirmed) return;

        fetch("admin.php?page=ventas&action=validarSupervisor", {
            method: "POST",
            body: new URLSearchParams({ clave: res.value })
        })
            .then(r => r.json())
            .then(json => {

                if (!json.exito) {
                    Swal.fire("Error", "Contraseña incorrecta", "error");
                    return;
                }

                Swal.fire("Correcto", "Acceso concedido", "success");
                abrirEdicionVenta(idVenta);
            });
    });
});


function abrirEdicionVenta(idVenta) {

    fetch(`admin.php?page=ventas&action=obtenerVenta&id=${idVenta}`)
        .then(r => r.json())
        .then(data => {

            $("#edit-id-venta").val(data.venta.id_venta);
            $("#edit-comprobante").val(data.venta.tipo_comprobante);
            $("#edit-nro-doc").val(data.venta.nro_documento);
            $("#edit-cliente").val(data.venta.cliente);
            $("#edit-vendedor").val(data.venta.vendedor);
            $("#edit-forma").val(data.venta.forma_pago);
            $("#edit-pago-inicial").val(data.venta.pago_inicial ?? 0);


            let htmlProd = "";
            let total = 0;

            data.detalle.forEach(p => {

                const descuento = parseFloat(p.descuento || 0);
                let subtotal = ((p.cantidad * p.precio_unitario) - descuento).toFixed(2);
                total += parseFloat(subtotal);

                htmlProd += `
                    <tr data-id="${p.id_producto}">
                        <td>${p.nombre_producto}</td>

                        <td width="80">
                            <input type="number" 
                                   class="form-control edit-cant" 
                                   value="${p.cantidad}" 
                                   min="1">
                        </td>

                        <td width="120">
                            <input type="number" 
                                   class="form-control edit-precio" 
                                   value="${p.precio_unitario}" 
                                   step="0.01">
                        </td>

                        <td width="120">
                            <input type="number"
                                   class="form-control edit-desc"
                                   value="${descuento}"
                                   step="0.01"
                                   min="0">
                        </td>

                        <td width="120" class="edit-subtotal">
                            S/ ${subtotal}
                        </td>

                        <td width="50">
                            <button class="btn btn-danger btn-sm btn-eliminar-producto">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            $("#tabla-editar-productos tbody").html(htmlProd);
            $("#edit-total").text(total.toFixed(2));


            if (data.venta.forma_pago === "CREDITO") {

                $("#seccion-editar-cuotas").show();

                let htmlC = "";

                data.cuotas.forEach(c => {

                    let disabled = (c.estado === "PAGADA") ? "disabled" : "";

                    htmlC += `
                        <tr>
                            <td>${c.numero_cuota}</td>
                            <td>
                                <input type="date" 
                                       class="form-control edit-fecha"
                                       data-id="${c.id_cuota}"
                                       value="${c.fecha_programada}"
                                       ${disabled}>
                            </td>
                            <td>
                                <input type="number" 
                                       step="0.01" 
                                       class="form-control edit-monto"
                                       data-id="${c.id_cuota}"
                                       value="${c.monto_cuota}"
                                       ${disabled}>
                            </td>
                        </tr>
                    `;
                });

                $("#tabla-editar-cuotas tbody").html(htmlC);

            } else {
                $("#seccion-editar-cuotas").hide();
            }

            $("#modal-editar-venta").modal("show");


            agregarEventosRecalculo();
        });
}


function agregarEventosRecalculo() {


    $(document).off("input", ".edit-cant, .edit-precio, .edit-desc");

    $(document).on("input", ".edit-cant, .edit-precio, .edit-desc", function () {

        let fila = $(this).closest("tr");
        let cant = parseFloat(fila.find(".edit-cant").val()) || 0;
        let precio = parseFloat(fila.find(".edit-precio").val()) || 0;
        let descuento = parseFloat(fila.find(".edit-desc").val()) || 0;

        let subtotal = Math.max((cant * precio) - descuento, 0).toFixed(2);
        fila.find(".edit-subtotal").text("S/ " + subtotal);

        // Recalcular total general
        let total = 0;
        $(".edit-subtotal").each(function () {
            total += parseFloat($(this).text().replace("S/ ", "")) || 0;
        });

        $("#edit-total").text(total.toFixed(2));
    });

    $(document).off("click", ".btn-eliminar-producto");
    $(document).on("click", ".btn-eliminar-producto", function () {
        $(this).closest("tr").remove();


        let total = 0;
        $(".edit-subtotal").each(function () {
            total += parseFloat($(this).text().replace("S/ ", "")) || 0;
        });

        $("#edit-total").text(total.toFixed(2));
    });
}


document.getElementById("btn-guardar-edicion").addEventListener("click", guardarEdicionVenta);

function guardarEdicionVenta() {

    let idVenta = $("#edit-id-venta").val();
    let formaPago = $("#edit-forma").val();
    let pagoInicial = parseFloat($("#edit-pago-inicial").val()) || 0;
    let total = parseFloat($("#edit-total").text()) || 0;

    let productos = [];
    $("#tabla-editar-productos tbody tr").each(function () {

        productos.push({
            id_producto: $(this).data("id"),
            cantidad: parseFloat($(this).find(".edit-cant").val()) || 1,
            precio_unitario: parseFloat($(this).find(".edit-precio").val()) || 0,
            descuento: parseFloat($(this).find(".edit-desc").val()) || 0
        });
    });

    let cuotas = [];

    if (formaPago === "CREDITO") {
        $("#tabla-editar-cuotas tbody tr").each(function () {

            cuotas.push({
                id_cuota: $(this).find(".edit-fecha").data("id"),
                fecha: $(this).find(".edit-fecha").val(),
                monto: parseFloat($(this).find(".edit-monto").val()) || 0
            });
        });
    }

    let form = new FormData();
    form.append("id_venta", idVenta);
    form.append("forma_pago", formaPago);
    form.append("pago_inicial", pagoInicial);
    form.append("total", total);
    form.append("productos", JSON.stringify(productos));
    form.append("cuotas", JSON.stringify(cuotas));

    fetch("admin.php?page=ventas&action=guardarEdicion", {
        method: "POST",
        body: form
    })
        .then(r => r.json())
        .then(json => {

            if (!json.exito) {
                Swal.fire("Error", json.mensaje, "error");
                return;
            }

            Swal.fire("Correcto", "Venta actualizada", "success");

            $("#modal-editar-venta").modal("hide");

            AbrirPagina("ventas");
        });
}


$(document).on("click", "#btn-editar-agregar-producto", function () {
    modoEdicion = true;
    cargarProductosParaVenta();
    $("#modal-productos").modal("show");
});


function renderTablaEditarProductos() {
    let tbody = document.querySelector("#tabla-editar-productos tbody");
    let html = "";
    let total = 0;

    productosEditar.forEach((p, i) => {
        let descuento = parseFloat(p.descuento || 0);
        let subtotal = Math.max((p.cantidad * p.precio_unitario) - descuento, 0).toFixed(2);
        total += parseFloat(subtotal);

        html += `
            <tr data-id="${p.id_producto}">
                <td>${p.nombre_producto}</td>

                <td width="80">
                    <input type="number" class="form-control edit-cant"
                           data-index="${i}"
                           value="${p.cantidad}" min="1">
                </td>

                <td width="120">
                    <input type="number" class="form-control edit-precio"
                           data-index="${i}"
                           value="${p.precio_unitario}" step="0.01">
                </td>

                <td width="120">
                    <input type="number" class="form-control edit-desc"
                           data-index="${i}"
                           value="${descuento}" step="0.01" min="0">
                </td>

                <td width="120" class="edit-subtotal">S/ ${subtotal}</td>

                <td width="50">
                    <button class="btn btn-danger btn-sm btn-eliminar-editado"
                            data-index="${i}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;

    document.getElementById("edit-total").innerText = total.toFixed(2);

    agregarEventosRecalculo();
}


document.addEventListener("click", function (e) {
    if (e.target.closest(".btn-eliminar-editado")) {
        let i = e.target.closest(".btn-eliminar-editado").dataset.index;
        productosEditar.splice(i, 1);
        renderTablaEditarProductos();
    }
});
    document.getElementById("buscarProductoVenta")?.addEventListener("input", function() {
        const query = this.value.toLowerCase().trim();
        const filas = document.querySelectorAll("#tabla-buscar-productos tbody tr");
        
        filas.forEach(f => {
            const idCell = f.cells[0];
            const nombreCell = f.cells[1];
            if (!idCell || !nombreCell) return;

            const id = idCell.innerText.toLowerCase();
            const nombre = nombreCell.innerText.toLowerCase();
            
            if (id.includes(query) || nombre.includes(query)) {
                f.style.display = "";
            } else {
                f.style.display = "none";
            }
        });
    });

} // end if