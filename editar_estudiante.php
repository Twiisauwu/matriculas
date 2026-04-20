<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "matriculas");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Paso 1: si no se envió rut todavía, mostramos formulario de búsqueda
if (!isset($_GET['rut'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Buscar Estudiante</title>
        <style>
            body { font-family: Arial, sans-serif; text-align:center; margin-top:100px; background:#f5f7fa; }
            input { padding:10px; width:300px; font-size:1rem; border:1px solid #ccc; border-radius:6px; }
            
            /* Botón principal */
            button {
                padding:10px 20px;
                margin-top:15px;
                font-size:1rem;
                cursor:pointer;
                background:#3498db;
                color:white;
                border:none;
                border-radius:6px;
                transition:0.3s;
            }
            button:hover { background:#2980b9; }

            /* Contenedor de botones */
            .buttons { margin-top:20px; }
            .buttons a { text-decoration:none; }
            .buttons button { margin:5px; }
        </style>
    </head>
    <body>
        <h2>🔎 Buscar Estudiante para Editar</h2>
        <form method="GET">
            <label>Ingrese el RUT del estudiante:</label><br><br>
            <input type="text" name="rut" required placeholder="Ej: 12345678-9"><br>
            <button type="submit">Continuar</button>
        </form>
        <div class="buttons">
            <a href="menu_principal.php"><button type="button">⬅ Volver al Menú Principal</button></a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Paso 2: ya tenemos el rut en GET
$rut = $_GET['rut'];

// Verificamos si el estudiante existe
$sql = "SELECT * FROM estudiantes WHERE rut='$rut'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>No Encontrado</title>
        <style>
            body { font-family: Arial, sans-serif; text-align:center; margin-top:100px; }
            p { color:red; font-size:1.2rem; }
            button {
                padding:10px 20px;
                margin-top:15px;
                font-size:1rem;
                cursor:pointer;
                background:#3498db;
                color:white;
                border:none;
                border-radius:6px;
                transition:0.3s;
            }
            button:hover { background:#2980b9; }
        </style>
    </head>
    <body>
        <p>❌ Estudiante no encontrado</p>
        <a href="editar_estudiante.php"><button>⬅ Volver a Buscar</button></a>
    </body>
    </html>
    <?php
    exit;
}

// Si existe, redirigimos a ver_estudiante.php
header("Location: ver_estudiante.php?rut=" . urlencode($rut));
exit;
?>
