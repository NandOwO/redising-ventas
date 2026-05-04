// assets/js/usuarios.js
if (!window.usuariosJsLoaded) {
    window.usuariosJsLoaded = true;

    // ─────────────────────────────────────────────────────────────
    // ABRIR MODAL — CREAR NUEVO
    // ─────────────────────────────────────────────────────────────
    $(document).off("click", "#btn-crear-usuario").on("click", "#btn-crear-usuario", function () {
        document.getElementById("form-usuario").reset();
        document.getElementById("id-usuario").value     = "";
        document.getElementById("modal-titulo-usuario").innerHTML =
            '<i class="fas fa-user-plus text-primary mr-2"></i> Crear Usuario';
        const hint = document.getElementById("clave-hint");
        if (hint) hint.textContent = "(obligatoria al crear)";
        const v = document.getElementById("password-validator");
        if (v) v.style.display = "none";
        $("#modal-usuario").modal("show");
    });

    // ─────────────────────────────────────────────────────────────
    // ABRIR MODAL — EDITAR
    // ─────────────────────────────────────────────────────────────
    $(document).off("click", ".btn-editar-usuario").on("click", ".btn-editar-usuario", function () {
        const id = $(this).data("id");

        fetch("views/usuarios.php?action=obtener&id=" + id)
            .then(r => { if (!r.ok) throw new Error("HTTP " + r.status); return r.json(); })
            .then(data => {
                if (!data || !data.id_usuario) {
                    Swal.fire({ icon: "error", title: "Error", text: "Usuario no encontrado." });
                    return;
                }

                document.getElementById("modal-titulo-usuario").innerHTML =
                    '<i class="fas fa-user-edit text-info mr-2"></i> Editar Usuario';

                // Campos de la BD → inputs del formulario
                const set = (id, val) => {
                    const el = document.getElementById(id);
                    if (el) el.value = val || "";
                };

                set("id-usuario",          data.id_usuario);
                set("usuario-dni",         data.dni);
                set("usuario-nombre",      data.nombre);
                set("usuario-apellidos",   data.apellidos);
                set("usuario-correo",      data.correo);
                set("usuario-telefono",    data.telefono);
                set("usuario-cargo",       data.cargo);
                set("usuario-username",    data.usuario);
                set("usuario-clave",       ""); // nunca precargar

                // Perfil: setTimeout para asegurar que el select ya está en el DOM
                setTimeout(() => {
                    const sel = document.getElementById("usuario-id-perfil");
                    if (sel) sel.value = data.id_perfil || "";
                }, 30);

                // Fechas: recortar a YYYY-MM-DD (compatible con input[type=date])
                const fmtFecha = v => (v && v.length >= 10) ? v.substring(0, 10) : "";
                set("usuario-fecha-inicio", fmtFecha(data.fecha_inicio_contrato));
                set("usuario-fecha-fin",    fmtFecha(data.fecha_fin_contrato));

                const hint = document.getElementById("clave-hint");
                if (hint) hint.textContent = "(dejar vacío para no cambiar)";
                const v = document.getElementById("password-validator");
                if (v) v.style.display = "none";

                $("#modal-usuario").modal("show");
            })
            .catch(err => {
                console.error("Error cargando usuario:", err);
                Swal.fire({ icon: "error", title: "Error de conexión", text: "No se pudo obtener los datos del usuario." });
            });
    });

    // ─────────────────────────────────────────────────────────────
    // SUBMIT FORM — CREAR / EDITAR
    // ─────────────────────────────────────────────────────────────
    $(document).off("submit", "#form-usuario").on("submit", "#form-usuario", function (e) {
        e.preventDefault();
        const clave     = (document.getElementById("usuario-clave").value || "").trim();
        const isEditing = document.getElementById("id-usuario").value !== "";

        if (clave !== "") {
            const rules = [
                { test: v => v.length >= 8,                                                  msg: "Mínimo 8 caracteres" },
                { test: v => /[A-Z]/.test(v),                                                msg: "Al menos una mayúscula" },
                { test: v => /[a-z]/.test(v),                                                msg: "Al menos una minúscula" },
                { test: v => /[0-9]/.test(v),                                                msg: "Al menos un número" },
                { test: v => /[!@#$%^&*()\-_=+\[\]{};':"\\|,.<>/?`~]/.test(v),             msg: "Al menos un carácter especial" },
            ];
            const fail = rules.find(r => !r.test(clave));
            if (fail) {
                Swal.fire({ icon: "warning", title: "Contraseña débil", text: fail.msg });
                return;
            }
        } else if (!isEditing) {
            Swal.fire({ icon: "warning", title: "Contraseña requerida", text: "Debe ingresar una contraseña para crear un nuevo usuario." });
            return;
        }

        $.ajax({
            url: "views/usuarios.php?action=guardar_usuario",
            method: "POST",
            data: $(this).serialize(),
            success: function (resp) {
                resp = resp.trim();
                if (resp === "OK") {
                    $("#modal-usuario").modal("hide");
                    Swal.fire({ icon: "success", title: isEditing ? "¡Usuario actualizado!" : "¡Usuario creado!", showConfirmButton: false, timer: 1500 });
                    AbrirPagina("usuarios");
                } else if (resp === "EXISTE") {
                    Swal.fire({ icon: "warning", title: "Ya existe", text: "El usuario o correo ya está registrado." });
                } else {
                    Swal.fire({ icon: "error", title: "Error", text: "No se pudo guardar el usuario. Respuesta: " + resp });
                }
            },
            error: function (xhr) {
                console.error("AJAX error:", xhr.responseText);
                Swal.fire({ icon: "error", title: "Error de servidor", text: "Revisa la consola para más detalles." });
            }
        });
    });

    // ─────────────────────────────────────────────────────────────
    // CAMBIAR ESTADO
    // ─────────────────────────────────────────────────────────────
    window.UsuarioCambiarEstado = function (id, estadoActual) {
        const nuevoEstado = (parseInt(estadoActual) === 1) ? 0 : 1;
        const texto       = nuevoEstado === 1 ? "activado" : "desactivado";

        const csrf = document.querySelector("#form-usuario [name='_csrf']")?.value || "";

        $.post("views/usuarios.php?action=estado", { id_usuario: id, estado: nuevoEstado, _csrf: csrf }, function (resp) {
            resp = resp.trim();
            if (resp === "OK") {
                Swal.fire({ toast: true, position: "top-end", icon: "success", title: `Usuario ${texto}`, showConfirmButton: false, timer: 2500 });
                AbrirPagina("usuarios");
            } else if (resp === "NO_CHANGE") {
                Swal.fire({ icon: "warning", title: "Operación bloqueada", text: "Por seguridad, no es posible desactivar a un usuario Administrador." });
            } else {
                Swal.fire({ icon: "error", title: "Error", text: "No se pudo cambiar el estado." });
            }
        });
    };

    // ─────────────────────────────────────────────────────────────
    // ELIMINAR
    // ─────────────────────────────────────────────────────────────
    window.UsuarioEliminar = function (id, nombre) {
        Swal.fire({
            title: "¿Eliminar usuario?",
            text: `Se eliminará a "${nombre}" del sistema.`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#e53935",
            cancelButtonColor: "#6c757d",
            confirmButtonText: "Sí, eliminar",
            cancelButtonText: "Cancelar"
        }).then(result => {
            if (!result.isConfirmed) return;
            const csrf = document.querySelector("#form-usuario [name='_csrf']")?.value || "";
            $.post("views/usuarios.php?action=eliminar", { id_usuario: id, _csrf: csrf }, function (resp) {
                resp = resp.trim();
                if (resp === "OK") {
                    Swal.fire({ toast: true, position: "top-end", icon: "success", title: "Usuario eliminado", showConfirmButton: false, timer: 2500 });
                    AbrirPagina("usuarios");
                } else if (resp === "NO_ADMIN") {
                    Swal.fire({ icon: "warning", title: "Operación no permitida", text: "No se puede eliminar un usuario Administrador." });
                } else {
                    Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar." });
                }
            });
        });
    };

    // ─────────────────────────────────────────────────────────────
    // BÚSQUEDA DNI → RENIEC API
    // ─────────────────────────────────────────────────────────────
    $(document).off("click", "#btn-buscar-dni-usuario").on("click", "#btn-buscar-dni-usuario", async function () {
        const dni  = (document.getElementById("usuario-dni")?.value || "").trim();
        const icon = document.getElementById("icon-buscar-dni");
        const btn  = this;

        if (!/^\d{8}$/.test(dni)) {
            Swal.fire({ icon: "warning", title: "DNI inválido", text: "Ingrese exactamente 8 dígitos numéricos.", timer: 2500, showConfirmButton: false });
            return;
        }

        if (icon) icon.className = "fas fa-spinner fa-spin mr-1";
        btn.disabled = true;

        try {
            const res  = await fetch(`views/usuarios.php?action=buscarDni&documento=${dni}`);
            const data = await res.json();

            if (data.exito) {
                const nombre    = document.getElementById("usuario-nombre");
                const apellidos = document.getElementById("usuario-apellidos");
                if (nombre)    nombre.value    = data.nombres   || "";
                if (apellidos) apellidos.value = data.apellidos || "";
                Swal.fire({ toast: true, position: "top-end", icon: "success", title: "Persona encontrada en RENIEC", showConfirmButton: false, timer: 2200 });
            } else {
                Swal.fire({ icon: "warning", title: "No encontrado", text: data.mensaje || "DNI no encontrado en RENIEC." });
            }
        } catch (err) {
            console.error(err);
            Swal.fire({ icon: "error", title: "Error de conexión", text: "No se pudo consultar la API RENIEC." });
        }

        if (icon) icon.className = "fas fa-search mr-1";
        btn.disabled = false;
    });

    // ─────────────────────────────────────────────────────────────
    // TOGGLE OJO CONTRASEÑA — delegación jQuery (SPA-safe)
    // ─────────────────────────────────────────────────────────────
    $(document).off("click", "#btn-toggle-clave").on("click", "#btn-toggle-clave", function () {
        const ip = document.getElementById("usuario-clave");
        const ic = document.getElementById("icon-eye");
        if (!ip || !ic) return;
        ip.type = ip.type === "password" ? "text" : "password";
        ic.className = ip.type === "password" ? "fas fa-eye" : "fas fa-eye-slash";
    });

    // ─────────────────────────────────────────────────────────────
    // VALIDADOR CONTRASEÑA — delegación jQuery (SPA-safe)
    // ─────────────────────────────────────────────────────────────
    const PASS_RULES_MAP = {
        "req-len":   v => v.length >= 8,
        "req-upper": v => /[A-Z]/.test(v),
        "req-lower": v => /[a-z]/.test(v),
        "req-num":   v => /[0-9]/.test(v),
        "req-spec":  v => /[!@#$%^&*()\-_=+\[\]{};':"\\|,.<>/?`~]/.test(v),
    };

    $(document).off("input", "#usuario-clave").on("input", "#usuario-clave", function () {
        const val       = this.value;
        const validator = document.getElementById("password-validator");
        if (!validator) return;
        validator.style.display = val.length > 0 ? "block" : "none";
        Object.entries(PASS_RULES_MAP).forEach(([id, fn]) => {
            const el = document.getElementById(id);
            if (!el) return;
            const ok = fn(val);
            el.className = ok ? "text-success" : "text-danger";
            const icon = el.querySelector("i");
            if (icon) icon.className = ok ? "fas fa-check-circle mr-1" : "fas fa-times-circle mr-1";
        });
    });

    // ─────────────────────────────────────────────────────────────
    // ALERTA AL ASIGNAR ROL DE ADMINISTRADOR
    // ─────────────────────────────────────────────────────────────
    $(document).off("change", "#usuario-id-perfil").on("change", "#usuario-id-perfil", function () {
        const text = this.options[this.selectedIndex].text.toUpperCase();
        if (text === "ADMINISTRADOR") {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "warning",
                title: "Privilegios Máximos",
                text: "Estás asignando control total del sistema a este usuario.",
                showConfirmButton: false,
                timer: 4500
            });
        }
    });

} // end guard
