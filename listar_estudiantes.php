<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Conexión BD
$conn = new mysqli("localhost", "root", "", "matriculas");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Filtro por curso
$curso_filtro = isset($_GET['curso']) ? $conn->real_escape_string($_GET['curso']) : "";

// Consulta principal con JOIN para mostrar el usuario que matriculó
$sql = "SELECT e.id AS numero_matricula, e.rut, e.fecha_matricula, e.nombre, e.curso, 
       u.nombre_completo AS usuario_nombre
FROM estudiantes e
INNER JOIN usuarios u ON e.usuario_id = u.id";

if (!empty($curso_filtro)) {
    $sql .= " WHERE e.curso = '$curso_filtro'";
}

$sql .= " ORDER BY e.id ASC";

$result = $conn->query($sql);

// Para desplegar los cursos en el filtro
$cursos_res = $conn->query("SELECT DISTINCT curso FROM estudiantes ORDER BY curso ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Estudiantes</title>
    <style>
        body { 
        font-family: Arial, sans-serif; 
        background: #ffffff; 
        margin: 20px; 
        color: #000; 
    }
    h2 { 
        text-align: center; 
        color: #8b0000; 
    }
    table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-top: 20px; 
        background: #fff; 
        box-shadow: 0 2px 6px rgba(0,0,0,0.2); 
    }
    th, td { 
        border: 1px solid #ddd; 
        padding: 10px; 
        text-align: center; 
    }
    th { 
        background: #8b0000; 
        color: #fff; 
    }
    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #f1f1f1; }
    .actions a { 
        text-decoration: none; 
        color: #fff; 
        background: #8b0000; 
        padding: 6px 10px; 
        border-radius: 5px; 
        margin: 2px; 
        display: inline-block; 
    }
    .actions a:hover { background: #600000; }
    .top-bar { 
        margin-bottom: 20px; 
        display: flex; 
        justify-content: space-between; 
    }
    .top-bar a { 
        background: #8b0000; 
        color: #fff; 
        padding: 8px 15px; 
        text-decoration: none; 
        border-radius: 6px; 
    }
    .top-bar a:hover { background: #600000; }
    </style>
</head>
<body>
    <h2>📋 Listado de Estudiantes</h2>

    <div class="top-bar">
    <a href="menu_principal.php">🏠 Menú Principal</a>
    <a href="matricular.php">➕ Nueva Matrícula</a>
</div>
    <!-- Filtro por curso -->
    <form method="GET">
        <label for="curso">Filtrar por curso: </label>
        <select name="curso" id="curso" onchange="this.form.submit()">
            <option value="">-- Todos --</option>
            <?php while ($c = $cursos_res->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($c['curso']) ?>" 
                    <?= $curso_filtro == $c['curso'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['curso']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <?php if (!empty($curso_filtro)): ?>
            <a href="listar_estudiantes.php" style="margin-left:10px; color:#3498db; font-weight:bold;">❌ Limpiar</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>N° Matrícula</th>
                <th>RUT</th>
                <th>Fecha Matrícula</th>
                <th>Usuario Matriculador</th>
                <th>Nombre Estudiante</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['numero_matricula']) ?></td>
                        <td><?= htmlspecialchars($row['rut']) ?></td>
                        <td><?= htmlspecialchars($row['fecha_matricula']) ?></td>
                        <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td class="acciones">
                            <a href="ver_estudiante.php?rut=<?= urlencode($row['rut']) ?>">👁️ Ver</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No hay estudiantes registrados.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
