<section class="tarjeta formulario">
    <h1>Asignar Misión</h1>
    <p>Seleccione una nave disponible y complete los datos de la misión.</p>

    <div id="alerta" class="alerta oculto"></div>

    <form id="formMision" novalidate>
        <div class="campo">
            <label for="selNave">Nave</label>
            <select id="selNave" name="idNave">
                <option value="">Cargando naves...</option>
            </select>
            <small id="errorNave" class="texto-error"></small>
        </div>

        <div class="campo">
            <label for="txtPiloto">Piloto</label>
            <input type="text" id="txtPiloto" name="piloto" maxlength="50" placeholder="Nombre del piloto" autocomplete="off">
            <small id="errorPiloto" class="texto-error"></small>
        </div>

        <div class="campo">
            <label for="txtDestino">Destino</label>
            <input type="text" id="txtDestino" name="destino" maxlength="50" placeholder="Ej: Marte" autocomplete="off">
            <small id="errorDestino" class="texto-error"></small>
        </div>

        <div class="campo">
            <label for="txtFecha">Fecha de salida (fecha actual del sistema)</label>
            <input type="text" id="txtFecha" readonly>
        </div>

        <div class="botones">
            <a href="index.php?c=naves&a=consulta" class="boton secundario">Cancelar</a>
            <button type="submit" id="btnAsignar" class="boton" disabled>Asignar misión</button>
        </div>
    </form>
</section>
