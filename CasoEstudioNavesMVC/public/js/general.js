// Funciones generales que se usan en todas las paginas

// Marca en el menu la opcion de la pagina actual
document.addEventListener("DOMContentLoaded", () => {
    const parametros = new URLSearchParams(window.location.search);
    const accion = parametros.get("a");
    const controlador = parametros.get("c");

    let idMenu = "menuInicio";
    if (controlador === "naves" && accion === "asignar") {
        idMenu = "menuAsignar";
    } else if (controlador === "naves") {
        idMenu = "menuConsulta";
    }

    const enlace = document.getElementById(idMenu);
    if (enlace) {
        enlace.classList.add("activo");
    }
});

// Confirmar antes de cerrar sesion
const menuSalir = document.getElementById("menuSalir");
if (menuSalir) {
    menuSalir.addEventListener("click", (e) => {
        if (!confirm("¿Desea cerrar la sesión?")) {
            e.preventDefault();
        }
    });
}

// Muestra un mensaje en el div de alerta
function mostrarAlerta(texto, tipo) {
    const alerta = document.getElementById("alerta");
    if (!alerta) return;

    alerta.textContent = texto;
    alerta.className = "alerta " + tipo; // tipo: "exito" o "error"
}

function ocultarAlerta() {
    const alerta = document.getElementById("alerta");
    if (alerta) {
        alerta.className = "alerta oculto";
    }
}
