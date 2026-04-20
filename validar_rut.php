<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "matriculas");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$msg = "";
$estudiante = null;

// Paso 1: si se envió el formulario, procesamos el RUT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rut = $conn->real_escape_string($_POST['rut']);
    $sql = "SELECT nombre, curso FROM estudiantes WHERE rut='$rut' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $estudiante = $result->fetch_assoc();
        $msg = "✅ El estudiante <strong>" . htmlspecialchars($estudiante['nombre']) .
               "</strong> ya está matriculado en el curso <strong>" .
               htmlspecialchars($estudiante['curso']) . "</strong>.";
    } else {
        // Si NO existe → Redirigimos al formulario oficial
        header("Location: matricular.php?rut=" . urlencode($rut));
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validar RUT</title>
    <style>
        body { font-family: Arial, sans-serif; text-align:center; margin-top:60px; background:#f7f7f7; }
        h2 { color:#2c3e50; }
        input { padding:10px; width:280px; font-size:1rem; margin-top:10px; }
        button { padding:10px 20px; margin-top:15px; font-size:1rem; cursor:pointer; border:none; border-radius:6px; }
        .btn-primary { background:#27ae60; color:white; }
        .btn-primary:hover { background:#219150; }
        .btn-secondary { background:#3498db; color:white; margin-left:10px; }
        .btn-secondary:hover { background:#2980b9; }
        .msg { font-size:1.1rem; margin-top:20px; }
        .msg.success { color:green; }
    </style>
</head>
<body>
    <h2>🔎 Validar RUT para Matrícula</h2>

    <form method="POST">
        <label>Ingrese el RUT del estudiante:</label><br>
        <input type="text" name="rut" required placeholder="Ej: 12345678-9"
               value="<?php echo isset($_POST['rut']) ? htmlspecialchars($_POST['rut']) : ''; ?>"><br>
        <button type="submit" class="btn-primary">Validar</button>
        <a href="menu_principal.php"><button type="button" class="btn-secondary">🏠 Menú Principal</button></a>
    </form>

    <?php if ($msg): ?>
        <p class="msg success"><?php echo $msg; ?></p>
    <?php endif; ?>
</body>
</html>
