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
if (!isset($_GET['rut']) && !isset($_POST['eliminar'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Buscar Estudiante</title>
        <style>
            body { font-family: Arial, sans-serif; text-align:center; margin-top:100px; background:#f5f7fa; }
            input { padding:10px; width:300px; font-size:1rem; border:1px solid #ccc; border-radius:6px; }
            button {
                padding:10px 20px;
                margin-top:15px;
                font-size:1rem;
                cursor:pointer;
                border:none;
                border-radius:6px;
                background:#3498db;
                color:white;
                transition:0.3s;
            }
            button:hover { background:#2980b9; }
            .btn-secondary { background:#95a5a6; }
            .btn-secondary:hover { background:#7f8c8d; }
        </style>
    </head>
    <body>
        <h2>🔎 Buscar Estudiante</h2>
        <form method="GET">
            <label>Ingrese el RUT del estudiante:</label><br>
            <input type="text" name="rut" required placeholder="Ej: 12345678-9"><br>
            <button type="submit">Continuar</button>
        </form>
        <br>
        <a href="menu_principal.php"><button type="button" class="btn-secondary">⬅ Volver al Menú Principal</button></a>
    </body>
    </html>
    <?php
    exit;
}

// Paso 2: si se presionó eliminar
if (isset($_POST['eliminar'])) {
    $rut = $_POST['rut'];
    $conn->query("DELETE FROM estudiantes WHERE rut='$rut'");
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Estudiante Eliminado</title>
        <style>
            body { font-family: Arial, sans-serif; text-align:center; margin-top:100px; background:#f5f7fa; }
            h2 { color:green; }
            .btn {
                padding:10px 20px;
                margin:10px;
                font-size:1rem;
                cursor:pointer;
                border:none;
                border-radius:6px;
                color:white;
                transition:0.3s;
            }
            .btn-blue { background:#3498db; }
            .btn-blue:hover { background:#2980b9; }
            .btn-gray { background:#95a5a6; }
            .btn-gray:hover { background:#7f8c8d; }
        </style>
    </head>
    <body>
        <h2>✅ Estudiante eliminado correctamente</h2>
        <a href="editar_estudiante.php"><button class="btn btn-blue">🔎 Buscar Otro</button></a>
        <a href="menu_principal.php"><button class="btn btn-gray">🏠 Menú Principal</button></a>
    </body>
    </html>
    <?php
    exit;
}

// Paso 3: ya tenemos el rut en GET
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
            body { font-family: Arial, sans-serif; text-align:center; margin-top:100px; background:#f5f7fa; }
            p { color:red; font-size:1.2rem; }
            button {
                padding:10px 20px;
                margin-top:15px;
                font-size:1rem;
                cursor:pointer;
                border:none;
                border-radius:6px;
                background:#3498db;
                color:white;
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

$estudiante = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Opciones Estudiante</title>
    <style>
        body { font-family: Arial, sans-serif; text-align:center; margin-top:50px; background:#f5f7fa; }
        .card {
            display:inline-block;
            padding:20px;
            border:1px solid #ccc;
            border-radius:12px;
            background:#fff;
            width:420px;
            box-shadow:0 3px 6px rgba(0,0,0,0.1);
        }
        h2 { color:#2c3e50; }
        .btn {
            display:inline-block;
            padding:10px 20px;
            margin:10px;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:1rem;
            color:white;
            transition:0.3s;
        }
        .btn-view { background:#3498db; }
        .btn-view:hover { background:#2980b9; }
        .btn-delete { background:#e74c3c; }
        .btn-delete:hover { background:#c0392b; }
        .btn-back { background:#95a5a6; }
        .btn-back:hover { background:#7f8c8d; }
    </style>
</head>
<body>
    <div class="card">
        <h2>👤 <?php echo $estudiante['nombre_completo']; ?></h2>
        <p><b>RUT:</b> <?php echo $estudiante['rut']; ?></p>
        <p><b>Curso:</b> <?php echo $estudiante['curso']; ?></p>
        <br>
        <a href="ver_estudiante.php?rut=<?php echo urlencode($rut); ?>">
            <button class="btn btn-view">👀 Ver / Editar</button>
        </a>
        <form method="POST" 
              onsubmit="return confirm('⚠️ ¿Seguro que deseas eliminar a este estudiante y todos sus datos?');" 
              style="display:inline;">
            <input type="hidden" name="rut" value="<?php echo $rut; ?>">
            <button type="submit" name="eliminar" class="btn btn-delete">🗑 Eliminar</button>
        </form>
        <br><br>
        <a href="menu_principal.php"><button class="btn btn-back">🏠 Menú Principal</button></a>
    </div>
</body>
</html>
