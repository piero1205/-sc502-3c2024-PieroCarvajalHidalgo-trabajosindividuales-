<section class="tarjeta">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION["nombre"]) ?></h1>
    <p>Sistema de administración de naves espaciales de la Federación Galáctica.</p>
    <p>Seleccione una opción del menú para comenzar.</p>
</section>

<section class="accesos">
    <a href="index.php?c=naves&a=consulta" class="tarjeta acceso">
        <h2>🔭 Consulta de Naves</h2>
        <p>Ver todas las naves, filtrar por estado y buscar por nombre.</p>
    </a>
    <a href="index.php?c=naves&a=asignar" class="tarjeta acceso">
        <h2>🛰️ Asignar Misión</h2>
        <p>Asignar un piloto y un destino a una nave disponible.</p>
    </a>
</section>
