// ===== Asignacion de mision =====

const formMision = document.getElementById("formMision");
const selNave = document.getElementById("selNave");
const txtPiloto = document.getElementById("txtPiloto");
const txtDestino = document.getElementById("txtDestino");
const txtFecha = document.getElementById("txtFecha");
const btnAsignar = document.getElementById("btnAsignar");

const patronPiloto = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ .]+$/;
const patronDestino = /^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ .\-]+$/;

// Carga en el dropdown solo las naves disponibles
async function cargarNavesDisponibles() {
    try {
        const respuesta = await fetch("index.php?c=naves&a=disponibles");
        const datos = await respuesta.json();

        if (respuesta.status === 401) {
            window.location.href = "index.php?c=login";
            return;
        }

        if (!datos.ok) {
            mostrarAlerta(datos.mensaje, "error");
            return;
        }

        selNave.innerHTML = "";

        if (datos.naves.length === 0) {
            const opcion = document.createElement("option");
            opcion.value = "";
            opcion.textContent = "No hay naves disponibles";
            selNave.appendChild(opcion);
            selNave.disabled = true;
            mostrarAlerta("No hay naves disponibles para asignar en este momento.", "error");
            return;
        }

        const opcionInicial = document.createElement("option");
        opcionInicial.value = "";
        opcionInicial.textContent = "-- Seleccione una nave --";
        selNave.appendChild(opcionInicial);

        datos.naves.forEach(nave => {
            const opcion = document.createElement("option");
            opcion.value = nave.IdNave;
            opcion.textContent = nave.NombreNave + " (" + nave.Modelo + ", " + nave.Capacidad + " tripulantes)";
            selNave.appendChild(opcion);
        });
    } catch (error) {
        mostrarAlerta("No se pudo conectar con el servidor.", "error");
    }
}

// Muestra la fecha y hora actual del sistema
function mostrarFechaActual() {
    const ahora = new Date();
    const dia = String(ahora.getDate()).padStart(2, "0");
    const mes = String(ahora.getMonth() + 1).padStart(2, "0");
    const anio = ahora.getFullYear();
    const hora = String(ahora.getHours()).padStart(2, "0");
    const minutos = String(ahora.getMinutes()).padStart(2, "0");
    const segundos = String(ahora.getSeconds()).padStart(2, "0");

    txtFecha.value = dia + "/" + mes + "/" + anio + " " + hora + ":" + minutos + ":" + segundos;
}

// ----- Validaciones -----

function mostrarErrorCampo(campo, idError, mensaje) {
    const error = document.getElementById(idError);
    if (mensaje) {
        campo.classList.add("invalido");
        campo.classList.remove("valido");
        error.textContent = mensaje;
        return false;
    }
    campo.classList.remove("invalido");
    campo.classList.add("valido");
    error.textContent = "";
    return true;
}

function validarNave() {
    let mensaje = "";
    if (selNave.value === "") {
        mensaje = "Debe seleccionar una nave.";
    }
    return mostrarErrorCampo(selNave, "errorNave", mensaje);
}

function validarPiloto() {
    const valor = txtPiloto.value.trim();
    let mensaje = "";

    if (valor === "") {
        mensaje = "El piloto es obligatorio.";
    } else if (valor.length < 3) {
        mensaje = "Debe tener al menos 3 caracteres.";
    } else if (valor.length > 50) {
        mensaje = "Máximo 50 caracteres.";
    } else if (!patronPiloto.test(valor)) {
        mensaje = "Solo se permiten letras y espacios.";
    }
    return mostrarErrorCampo(txtPiloto, "errorPiloto", mensaje);
}

function validarDestino() {
    const valor = txtDestino.value.trim();
    let mensaje = "";

    if (valor === "") {
        mensaje = "El destino es obligatorio.";
    } else if (valor.length < 3) {
        mensaje = "Debe tener al menos 3 caracteres.";
    } else if (valor.length > 50) {
        mensaje = "Máximo 50 caracteres.";
    } else if (!patronDestino.test(valor)) {
        mensaje = "Solo se permiten letras, números, espacios y guiones.";
    }
    return mostrarErrorCampo(txtDestino, "errorDestino", mensaje);
}

// Habilita el boton solo si todo el formulario es valido (sin mostrar errores)
function revisarFormulario() {
    const naveOk = selNave.value !== "";
    const pilotoOk = txtPiloto.value.trim().length >= 3 && patronPiloto.test(txtPiloto.value.trim());
    const destinoOk = txtDestino.value.trim().length >= 3 && patronDestino.test(txtDestino.value.trim());

    btnAsignar.disabled = !(naveOk && pilotoOk && destinoOk);
}

// ----- Eventos (validacion en tiempo real) -----

selNave.addEventListener("change", () => {
    validarNave();
    revisarFormulario();
});

txtPiloto.addEventListener("input", () => {
    validarPiloto();
    revisarFormulario();
});

txtDestino.addEventListener("input", () => {
    validarDestino();
    revisarFormulario();
});

// Enviar el formulario con fetch
formMision.addEventListener("submit", async (e) => {
    e.preventDefault();
    ocultarAlerta();

    // Se validan todos los campos otra vez
    const naveOk = validarNave();
    const pilotoOk = validarPiloto();
    const destinoOk = validarDestino();

    if (!naveOk || !pilotoOk || !destinoOk) {
        mostrarAlerta("Revise los campos marcados en rojo.", "error");
        return;
    }

    const nombreNave = selNave.options[selNave.selectedIndex].textContent;

    // Confirmacion antes de ejecutar la accion
    const confirmar = confirm(
        "¿Desea asignar la misión?\n\n" +
        "Nave: " + nombreNave + "\n" +
        "Piloto: " + txtPiloto.value.trim() + "\n" +
        "Destino: " + txtDestino.value.trim()
    );

    if (!confirmar) {
        return;
    }

    btnAsignar.disabled = true;
    btnAsignar.textContent = "Asignando...";

    try {
        const respuesta = await fetch("index.php?c=naves&a=guardarMision", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                idNave: parseInt(selNave.value),
                piloto: txtPiloto.value.trim(),
                destino: txtDestino.value.trim()
            })
        });

        const datos = await respuesta.json();

        if (datos.ok) {
            mostrarAlerta(datos.mensaje + " Redirigiendo...", "exito");
            setTimeout(() => {
                window.location.href = datos.redireccion;
            }, 1500);
        } else {
            mostrarAlerta(datos.mensaje, "error");
            btnAsignar.disabled = false;
            btnAsignar.textContent = "Asignar misión";
            // Se recarga la lista por si la nave ya no esta disponible
            await cargarNavesDisponibles();
            revisarFormulario();
        }
    } catch (error) {
        mostrarAlerta("No se pudo conectar con el servidor.", "error");
        btnAsignar.disabled = false;
        btnAsignar.textContent = "Asignar misión";
    }
});

// Carga inicial
document.addEventListener("DOMContentLoaded", () => {
    mostrarFechaActual();
    setInterval(mostrarFechaActual, 1000); // la fecha se va actualizando
    cargarNavesDisponibles();
});
