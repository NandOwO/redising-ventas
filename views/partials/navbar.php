<nav id="mainNavbar" class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0" style="box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
        </li>
    </ul>


    <form class="form-inline ml-3">
        <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" id="buscadorDashboard" type="search" placeholder="Buscar"
                aria-label="Buscar">
            <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
    </form>


    <ul class="navbar-nav ml-auto">

        <li class="nav-item">
            <span id="fechaHoraNavbar" class="nav-link" style="font-weight:bold; color:#4a5568; background:rgba(0,0,0,0.05);
                padding:5px 12px; border-radius:8px; display:flex; align-items:center;">
            </span>
        </li>


        <li class="nav-item">
            <a class="nav-link" href="#" id="darkToggle"><i class="fas fa-moon"></i></a>
        </li>


        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#"><i class="fas fa-expand-arrows-alt"></i></a>
        </li>

        <li class="nav-item">
            <a href="/controllers/LogoutController.php" class="nav-link text-danger font-weight-bold"><i
                    class="fas fa-sign-out-alt"></i> Salir</a>
        </li>
    </ul>


</nav>

<script>
document.getElementById("buscadorDashboard").addEventListener("keyup", function() {
    let texto = this.value.toLowerCase();

    let elementos = document.querySelectorAll(".filtrar");

    elementos.forEach(el => {
        let contenido = el.textContent.toLowerCase();

        if (contenido.includes(texto)) {
            el.style.display = "";
        } else {
            el.style.display = "none";
        }
    });
});


function actualizarFechaHora() {
    const ahora = new Date();

    const opcionesFecha = {
        year: 'numeric',
        month: 'numeric',
        day: 'numeric'
    };
    const fecha = ahora.toLocaleDateString('es-PE', opcionesFecha);

    const horas = ahora.toLocaleTimeString('es-PE', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });

    document.getElementById('fechaHoraNavbar').textContent = `${fecha} ${horas}`;
}

// actualiza cada segundo
setInterval(actualizarFechaHora, 1000);
actualizarFechaHora();

// Modo oscuro interactivo y persistente
const darkToggleBtn = document.getElementById("darkToggle");
const darkIcon = darkToggleBtn.querySelector("i");

function setSystemTheme(isDark) {
    const sidebar = document.getElementById("sidebar");
    const navbar = document.getElementById("mainNavbar");
    const reloj = document.getElementById("fechaHoraNavbar");
    
    if (isDark) {
        document.body.classList.add("dark-mode");
        localStorage.setItem("theme", "dark");
        if(darkIcon) { darkIcon.classList.remove('fa-moon'); darkIcon.classList.add('fa-sun'); }
        
        if (navbar) {
            navbar.classList.remove("navbar-white", "navbar-light");
            navbar.classList.add("navbar-dark");
        }
        if (reloj) {
            reloj.style.color = "#e0e0e0";
            reloj.style.background = "rgba(255,255,255,0.1)";
        }
        if (sidebar) {
            sidebar.classList.remove("sidebar-light-primary", "sidebar-light-danger");
            sidebar.classList.add("sidebar-dark-danger");
        }
    } else {
        document.body.classList.remove("dark-mode");
        localStorage.setItem("theme", "light");
        if(darkIcon) { darkIcon.classList.remove('fa-sun'); darkIcon.classList.add('fa-moon'); }
        
        if (navbar) {
            navbar.classList.remove("navbar-dark");
            navbar.classList.add("navbar-white", "navbar-light");
        }
        if (reloj) {
            reloj.style.color = "#4a5568";
            reloj.style.background = "rgba(0,0,0,0.05)";
        }
        if (sidebar) {
            sidebar.classList.remove("sidebar-dark-primary", "sidebar-dark-danger");
            sidebar.classList.add("sidebar-light-danger");
        }
    }
}

darkToggleBtn.onclick = (e) => {
    e.preventDefault();
    const isDark = !document.body.classList.contains("dark-mode");
    setSystemTheme(isDark);
};

// Asegurar sincronización al cargar vistas (por si el sidebar carga después)
document.addEventListener("DOMContentLoaded", function() {
    if (localStorage.getItem("theme") === "dark") {
        setSystemTheme(true);
    }
});
</script>