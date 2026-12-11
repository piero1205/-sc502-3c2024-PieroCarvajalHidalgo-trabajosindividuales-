<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicio de sesión del sistema de naves espaciales">
    <title>Iniciar sesión - Federación Galáctica</title>
    <link rel="stylesheet" href="public/css/estilos.css">
</head>
<body class="pagina-login">

<div class="caja-login">
    <h1>🚀 Federación Galáctica</h1>
    <p class="subtitulo">Sistema de Administración de Naves</p>

    <?php if ($error !== ""): ?>
        <div class="alerta error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="index.php?c=login&a=validar" method="POST" id="formLogin">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" maxlength="50" required
               value="<?= htmlspecialchars($_POST["usuario"] ?? "") ?>">

        <label for="contrasenna">Contraseña</label>
        <input type="password" id="contrasenna" name="contrasenna" maxlength="50" required>

        <button type="submit" id="btnIngresar" class="boton">Ingresar</button>
    </form>
</div>

</body>
</html>
