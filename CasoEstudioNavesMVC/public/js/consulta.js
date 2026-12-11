// ===== Consulta de naves =====

const filtroEstado = document.getElementById("filtroEstado");
const txtBuscar = document.getElementById("txtBuscar");
const errorBuscar = document.getElementById("errorBuscar");
const btnLimpiar = document.getElementById("btnLimpiar");
const cuerpoTabla = document.getElementById("cuerpoTabla");
const lblTotal = document.getElementById("lblTotal");

const estadosPermitidos = ["", "Disponible", "En misión", "Mantenimiento"];
const patronBusqueda = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ \-]*$/;

let temporizador = null; // para no hacer una peticion por cada tecla

// Valida los filtros antes de consultar
function validarFiltros() {
    const texto = txtBuscar.value.trim();

    if (!estadosPermitidos.includes(filtroEstado.value)) {
        mostrarAlerta("El estado seleccionado no es válido.", "error");
        return false;
    }

    if (texto.length > 50) {
        marcarError("Máximo 50 caracteres.");
        return false;
    }

    if (!patronBusqueda.test(texto)) {
        marcarError("Solo se permiten letras, números, espacios y guiones.");
        return false;
    }

    // Todo bien
    txtBuscar.classList.remove("invalido");
    errorBuscar.textContent = "";
    return true;
}

function marcarError(mensaje) {
    txtBuscar.classList.add("invalido");
    errorBuscar.textContent = mensaje;
}

// Consulta las naves al controlador usando fetch
async function cargarNaves() {
    if (!validarFiltros()) {
        return;
    }

    const parametros = new URLSearchParams({
        c: "naves",
        a: "listar",
        estado: filtroEstado.value,
        nombre: txtBuscar.value.trim()
    });

    try {
        const respuesta = await fetch("index.php?" + parametros.toString());
        const datos = await respuesta.json();

        if (respuesta.status === 401) {
            window.location.href = "index.php?c=login";
            return;
        }

        if (!datos.ok) {
            mostrarAlerta(datos.mensaje, "error");
            return;
        }

        dibujarTabla(datos.naves);
    } catch (error) {
        mostrarAlerta("No se pudo conectar con el servidor.", "error");
    }
}

// Dibuja las filas de la tabla con los datos recibidos
function dibujarTabla(naves) {
    cuerpoTabla.innerHTML = "";

    if (naves.length === 0) {
        const fila = document.createElement("tr");
        const celda = document.createElement("td");
        celda.colSpan = 7;
        celda.textContent = "No se encontraron naves con esos filtros.";
        fila.appendChild(celda);
        cuerpoTabla.appendChild(fila);
        lblTotal.textContent = "";
        return;
    }

    naves.forEach(nave => {
        const fila = document.createElement("tr");

        agregarCelda(fila, nave.NombreNave);
        agregarCelda(fila, nave.Modelo);
        agregarCelda(fila, nave.Capacidad + " tripulantes");

        // El estado se muestra con un color segun el valor
        const celdaEstado = document.createElement("td");
        const etiqueta = document.createElement("span");
        etiqueta.textContent = nave.Estado;
        etiqueta.className = "estado " + claseEstado(nave.Estado);
        celdaEstado.appendChild(etiqueta);
        fila.appendChild(celdaEstado);

        agregarCelda(fila, nave.PilotoAsignado || "Sin asignar");
        agregarCelda(fila, nave.Destino || "-");
        agregarCelda(fila, formatearFecha(nave.FechaSalida));

        cuerpoTabla.appendChild(fila);
    });

    lblTotal.textContent = "Total de naves: " + naves.length;
}

function agregarCelda(fila, texto) {
    const celda = document.createElement("td");
    celda.textContent = texto; // textContent evita que se inyecte HTML
    fila.appendChild(celda);
}

function claseEstado(estado) {
    if (estado === "Disponible") return "disponible";
    if (estado === "En misión") return "mision";
    return "mantenimiento";
}

// Convierte "2026-12-11 13:05:00" a "11/12/2026 13:05"
function formatearFecha(fecha) {
    if (!fecha) return "-";

    const partes = fecha.split(" ");
    const f = partes[0].split("-");
    const hora = partes[1] ? partes[1].substring(0, 5) : "";
    return f[2] + "/" + f[1] + "/" + f[0] + " " + hora;
}

// ----- Eventos -----

// Filtrar cuando cambia el estado
filtroEstado.addEventListener("change", () => {
    ocultarAlerta();
    cargarNaves();
});

// Buscar mientras escribe (validacion en tiempo real)
txtBuscar.addEventListener("input", () => {
    ocultarAlerta();
    clearTimeout(temporizador);

    if (!validarFiltros()) {
        return;
    }

    temporizador = setTimeout(cargarNaves, 300);
});

btnLimpiar.addEventListener("click", () => {
    filtroEstado.value = "";
    txtBuscar.value = "";
    ocultarAlerta();
    cargarNaves();
});

// Carga inicial
document.addEventListener("DOMContentLoaded", () => {
    // Si venimos de asignar una mision mostramos el mensaje
    const parametros = new URLSearchParams(window.location.search);
    if (parametros.get("asignada") === "1") {
        mostrarAlerta("La misión se asignó correctamente.", "exito");
    }

    cargarNaves();
});
