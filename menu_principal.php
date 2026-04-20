<?php
session_start();

// Verifica que haya sesión activa
if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['nombre'];
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            padding: 70px;
            border-radius: 15px;
            width: 500px; /* ancho fijo grande */
        }

        h1 {
            color: #a00;
            font-size: 3.6rem; /* título grande */
            margin-bottom: 50px;
        }

        .usuario {
            font-size: 2.5rem; /* datos grandes */
            margin-bottom: 35px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 25px; /* espacio grande entre botones */
            margin-bottom: 35px;
        }

        .menu a {
            display: block;
            width: 100%; /* ocupar todo el ancho del contenedor */
            padding: 25px 0; /* botón alto */
            border: 3px solid #a00;
            border-radius: 12px;
            text-decoration: none;
            color: #000;
            font-weight: bold;
            font-size: 1.4rem; /* texto grande */
            transition: 0.3s;
        }

        .menu a:hover {
            background-color: #a00;
            color: #fff;
        }

        .logout a {
            display: block;
            width: 100%;
            padding: 25px 0;
            border: 3px solid #a00;
            border-radius: 12px;
            text-decoration: none;
            color: #000;
            font-weight: bold;
            font-size: 1.5rem;
            transition: 0.3s;
        }

        .logout a:hover {
            background-color: #a00;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="usuario">
            <strong><?php echo $nombre; ?></strong><br>
            Rol: <?php echo $rol; ?>
        </div>

        <h1>MENÚ PRINCIPAL</h1>

        <div class="menu">
            <a href="validar_rut.php">📌 MATRICULAR</a>
            <a href="listar_estudiantes.php">📋 LISTAR MATRÍCULAS</a>
            <a href="editar_estudiante.php">✏️ EDITAR DATOS</a>
            <a href="eliminar_estudiante.php">🗑️ ELIMINAR MATRÍCULA</a>
        </div>

        <div class="logout">
            <a href="logout.php">🚪 CERRAR SESIÓN</a>
        </div>
    </div>

</body>
</html>
