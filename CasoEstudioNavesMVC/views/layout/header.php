<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de administración de naves espaciales de la Federación Galáctica">
    <title><?= htmlspecialchars($titulo) ?> - Federación Galáctica</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body>

<header class="encabezado">
    <div class="logo">🚀 Federación Galáctica</div>

    <nav class="menu">
        <a href="index.php?c=dashboard" id="menuInicio">Inicio</a>
        <a href="index.php?c=naves&a=consulta" id="menuConsulta">Consulta de Naves</a>
        <a href="index.php?c=naves&a=asignar" id="menuAsignar">Asignar Misión</a>
        <a href="index.php?c=login&a=salir" id="menuSalir" class="salir">Cerrar sesión</a>
    </nav>

    <div class="usuario">👤 <?= htmlspecialchars($_SESSION["nombre"]) ?></div>
</header>

<main class="contenido">
