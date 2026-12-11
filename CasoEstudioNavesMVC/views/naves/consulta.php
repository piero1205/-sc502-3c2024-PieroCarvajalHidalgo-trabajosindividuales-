<section class="tarjeta">
    <h1>Consulta de Naves</h1>

    <div id="alerta" class="alerta oculto"></div>

    <div class="filtros">
        <div class="campo">
            <label for="filtroEstado">Estado</label>
            <select id="filtroEstado">
                <option value="">Todos</option>
                <option value="Disponible">Disponible</option>
                <option value="En misión">En misión</option>
                <option value="Mantenimiento">Mantenimiento</option>
            </select>
        </div>

        <div class="campo">
            <label for="txtBuscar">Buscar por nombre</label>
            <input type="text" id="txtBuscar" placeholder="Ej: Nebula" maxlength="50" autocomplete="off">
            <small id="errorBuscar" class="texto-error"></small>
        </div>

        <div class="campo campo-boton">
            <button type="button" id="btnLimpiar" class="boton secundario">Limpiar filtros</button>
        </div>
    </div>

    <p id="lblTotal" class="total"></p>

    <div class="tabla-contenedor">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Modelo</th>
                    <th>Capacidad</th>
                    <th>Estado</th>
                    <th>Piloto</th>
                    <th>Destino</th>
                    <th>Fecha de salida</th>
                </tr>
            </thead>
            <tbody id="cuerpoTabla">
                <tr><td colspan="7">Cargando naves...</td></tr>
            </tbody>
        </table>
    </div>
</section>
