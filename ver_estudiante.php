<?php
$conn = new mysqli("localhost", "root", "", "matriculas");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$rut = $_GET['rut'] ?? null;

if (!$rut) {
    die("<p style='color:red;'>❌ No se proporcionó un RUT válido.</p>
         <p><a href='listar_estudiantes.php'>⬅ Volver al Listado</a></p>");
}

$result = $conn->query("SELECT * FROM estudiantes WHERE rut='$rut'");

if ($result && $result->num_rows > 0) {
    $estudiante = $result->fetch_assoc();
} else {
    die("<p style='color:red;'>❌ No se encontró ningún estudiante con el RUT <b>" . htmlspecialchars($rut) . "</b>.</p>
         <p><a href='listar_estudiantes.php'>⬅ Volver al Listado</a></p>");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $campo => $valor) {
        $_POST[$campo] = $conn->real_escape_string($valor);
    }

    $rut_original = $_POST['rut_original'];
    $rut_nuevo = $_POST['rut'];

    $campos = [];
    foreach ($_POST as $campo => $valor) {
        if ($campo !== "rut_original") {
            $campos[] = "$campo='$valor'";
        }
    }

    $sql = "UPDATE estudiantes SET " . implode(", ", $campos) . " WHERE rut='$rut_original'";

    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Datos actualizados correctamente</p>";
        $result = $conn->query("SELECT * FROM estudiantes WHERE rut='$rut_nuevo'");
        $estudiante = $result->fetch_assoc();
    } else {
        echo "<p style='color:red;'>❌ Error al actualizar: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ficha del Estudiante</title>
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
.student-card { 
    background: #fff; 
    padding: 20px; 
    border-radius: 10px; 
    box-shadow: 0 2px 6px rgba(0,0,0,0.2); 
    border: 2px solid #8b0000;
}
.section { margin-bottom: 25px; }
.section h3 { 
    background: #8b0000; 
    color: #fff; 
    padding: 8px; 
    border-radius: 6px; 
    font-size: 16px; 
}
table { width: 100%; margin-top: 10px; border-collapse: collapse; }
th { 
    text-align: left; 
    width: 25%; 
    padding: 6px; 
    background: #f9f9f9; 
    border-bottom: 1px solid #ddd;
    color: #8b0000;
}
td { 
    width: 75%; 
    padding: 6px; 
    border-bottom: 1px solid #ddd;
}
input[type="text"], input[type="date"], select, textarea {
    width: 90%;
    box-sizing: border-box;
    padding: 8px;
    border: 1px solid #8b0000;
    border-radius: 4px;
    font-size: 14px;
}
textarea { resize: vertical; min-height: 60px; }
.actions { text-align: center; margin-top: 20px; }
.actions button { 
    background: #8b0000; 
    color: white; 
    border: none; 
    padding: 10px 20px; 
    border-radius: 6px; 
    cursor: pointer; 
}
.actions button:hover { 
    background: #600000; 
}
.button-back { margin-bottom: 20px; display: inline-block; }
.button-back button { 
    background: #8b0000; 
    color: white; 
    padding: 8px 15px; 
    border: none; 
    border-radius: 5px; 
    cursor: pointer; 
}
.button-back button:hover { 
    background: #600000; 
}
label { margin-right: 10px; }

</style>
</head>
<body>

<h2>📋 Ficha del Estudiante</h2>

<a href="listar_estudiantes.php" class="button-back">
    <button type="button">⬅ Volver al Listado</button>
</a>

<div class="student-card">
<form method="POST">

    <input type="hidden" name="rut_original" value="<?php echo $estudiante['rut']; ?>">

    <!-- Identificación -->
    <div class="section">
        <h3>🧾 Identificación</h3>
        <table>
            <tr>
                <th>N° Matrícula</th>
                <td><input type="text" value="<?php echo $estudiante['id']; ?>" readonly></td>
            </tr>
            <tr><th>RUT</th><td><input type="text" name="rut" value="<?php echo $estudiante['rut']; ?>"></td></tr>
            <tr>
  <th>Nombre Completo</th>
  <td><input type="text" name="nombre" value="<?php echo htmlspecialchars($estudiante['nombre']); ?>"></td>
</tr>

            <tr><th>Fecha de Nacimiento</th><td><input type="date" name="fecha_nacimiento" value="<?php echo $estudiante['fecha_nacimiento']; ?>"></td></tr>
            <tr><th>Procedencia</th><td><input type="text" name="procedencia" value="<?php echo $estudiante['procedencia']; ?>"></td></tr>
            <tr><th>Pueblo Originario</th>
                <td>
                    <label><input type="radio" name="pueblo_originario" value="Sí" <?php if($estudiante['pueblo_originario']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="pueblo_originario" value="No" <?php if($estudiante['pueblo_originario']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Con Quién Vive</th><td><input type="text" name="con_quien_vive" value="<?php echo $estudiante['con_quien_vive']; ?>"></td></tr>
            <tr><th>Curso</th>
                <td>
                    <select name="curso" required>
                        <?php 
                        $cursos = ["Pre-Kínder","Kínder","1° Básico","2° Básico","3° Básico","4° Básico","5° Básico","6° Básico","7° Básico","8° Básico"];
                        foreach ($cursos as $c) {
                            $sel = ($estudiante['curso']==$c) ? "selected" : "";
                            echo "<option value='$c' $sel>$c</option>";
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr><th>Nacionalidad</th><td><input type="text" name="nacionalidad" value="<?php echo $estudiante['nacionalidad']; ?>"></td></tr>
            <tr><th>Fecha Matrícula</th><td><input type="date" name="fecha_matricula" value="<?php echo $estudiante['fecha_matricula']; ?>"></td></tr>
           <tr><th>Curso Repetido</th>
    <td>
        <select name="curso_repetido">
            <?php 
            $cursos_repetidos = ["N/A","Pre-Kínder","Kínder","1° Básico","2° Básico","3° Básico","4° Básico","5° Básico","6° Básico","7° Básico","8° Básico"];
            foreach ($cursos_repetidos as $cr) {
                $sel = ($estudiante['curso_repetido'] == $cr) ? "selected" : "";
                echo "<option value='$cr' $sel>$cr</option>";
            }
            ?>
        </select>
    </td>
</tr>

        </table>
    </div>

    <!-- Sociales -->
    <div class="section">
        <h3>🏡 Antecedentes Sociales</h3>
        <table>
            <tr><th>Puntaje FPS</th><td><input type="text" name="puntaje_fps" value="<?php echo $estudiante['puntaje_fps']; ?>"></td></tr>
            <tr><th>Sector</th><td><input type="text" name="sector" value="<?php echo $estudiante['sector']; ?>"></td></tr>
            <tr><th>Pertenencia Vivienda</th><td><input type="text" name="vivienda" value="<?php echo $estudiante['vivienda']; ?>"></td></tr>
            <tr><th>Ingreso Familiar</th><td><input type="text" name="ingreso_familiar" value="<?php echo $estudiante['ingreso_familiar']; ?>"></td></tr>
            <tr><th>Medio Transporte</th><td><input type="text" name="transporte" value="<?php echo $estudiante['transporte']; ?>"></td></tr>
            <tr><th>Tipo Vivienda</th><td><input type="text" name="tipo_vivienda" value="<?php echo $estudiante['tipo_vivienda']; ?>"></td></tr>
            <tr><th>Beneficiario Programa Gobierno</th>
                <td>
                    <label><input type="radio" name="programa_gobierno" value="Sí" <?php if($estudiante['programa_gobierno']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="programa_gobierno" value="No" <?php if($estudiante['programa_gobierno']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
        </table>
    </div>

    <!-- Salud -->
    <div class="section">
        <h3>🩺 Antecedentes de Salud</h3>
        <table>
            <tr><th>Grupo Sanguíneo</th><td><input type="text" name="grupo_sanguineo" value="<?php echo $estudiante['grupo_sanguineo']; ?>"></td></tr>
            <tr><th>Sistema de Salud</th><td><input type="text" name="sistema_salud" value="<?php echo $estudiante['sistema_salud']; ?>"></td></tr>
            <tr><th>Alergias o Enfermedad</th>
                <td>
                    <label><input type="radio" name="alergias" value="Sí" <?php if($estudiante['alergias']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="alergias" value="No" <?php if($estudiante['alergias']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Detalle Alergias o Enfermedades</th><td><textarea name="alergias_detalle"><?php echo $estudiante['alergias_detalle']; ?></textarea></td></tr>
            <tr><th>Medicamentos</th>
                <td>
                    <label><input type="radio" name="medicamentos" value="Sí" <?php if($estudiante['medicamentos']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="medicamentos" value="No" <?php if($estudiante['medicamentos']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Detalle Medicamentos</th><td><textarea name="medicamentos_detalle"><?php echo $estudiante['medicamentos_detalle']; ?></textarea></td></tr>
            <tr><th>Dificultad Educación Física</th>
                <td>
                    <label><input type="radio" name="dificultad_ef" value="Sí" <?php if($estudiante['dificultad_ef']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="dificultad_ef" value="No" <?php if($estudiante['dificultad_ef']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Documentación Dificultad</th><td><input type="text" name="documento_ef" value="<?php echo $estudiante['documento_ef']; ?>"></td></tr>
        </table>
    </div>

    <!-- Académicos -->
    <div class="section">
        <h3>📚 Antecedentes Académicos</h3>
        <table>
            <tr><th>Escuela Especial</th>
                <td>
                    <label><input type="radio" name="escuela_especial" value="Sí" <?php if($estudiante['escuela_especial']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="escuela_especial" value="No" <?php if($estudiante['escuela_especial']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Detalle Escuela Especial</th><td><textarea name="escuela_especial_detalle"><?php echo $estudiante['escuela_especial_detalle']; ?></textarea></td></tr>
            <tr><th>Documentación</th><td><input type="text" name="documentacion" value="<?php echo $estudiante['documentacion']; ?>"></td></tr>
            <tr><th>Necesidad Educativa Especial</th>
                <td>
                    <label><input type="radio" name="necesidad_especial" value="Sí" <?php if($estudiante['necesidad_especial']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="necesidad_especial" value="No" <?php if($estudiante['necesidad_especial']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
        </table>
    </div>

    <!-- Tecnológicos -->
    <div class="section">
        <h3>💻 Antecedentes Tecnológicos</h3>
        <table>
            <tr><th>Internet</th>
                <td>
                    <label><input type="radio" name="internet" value="Sí" <?php if($estudiante['internet']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="internet" value="No" <?php if($estudiante['internet']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Equipos</th><td><input type="text" name="equipos" value="<?php echo $estudiante['equipos']; ?>"></td></tr>
        </table>
    </div>

    <!-- Derechos -->
    <div class="section">
        <h3>⚖️ Derechos e Institucional</h3>
        <table>
            <tr><th>Autoriza Imagen</th>
                <td>
                    <label><input type="radio" name="autoriza_imagen" value="Sí" <?php if($estudiante['autoriza_imagen']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="autoriza_imagen" value="No" <?php if($estudiante['autoriza_imagen']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Acepta Uniforme</th>
                <td>
                    <label><input type="radio" name="acepta_uniforme" value="Sí" <?php if($estudiante['acepta_uniforme']=="Sí") echo "checked"; ?>> Sí</label>
                    <label><input type="radio" name="acepta_uniforme" value="No" <?php if($estudiante['acepta_uniforme']=="No") echo "checked"; ?>> No</label>
                </td>
            </tr>
            <tr><th>Tipo Estudiante</th>
                <td>
                    <label><input type="radio" name="tipo_estudiante" value="Normal" <?php if($estudiante['tipo_estudiante']=="Normal") echo "checked"; ?>> Normal</label>
                    <label><input type="radio" name="tipo_estudiante" value="Antiguo" <?php if($estudiante['tipo_estudiante']=="Antiguo") echo "checked"; ?>> Antiguo</label>
                </td>
            </tr>
            <tr><th>Seguro Escolar/Privado</th><td><input type="text" name="seguro" value="<?php echo $estudiante['seguro']; ?>"></td></tr>
        </table>
    </div>

    <div class="actions">
        <button type="submit">💾 Guardar Cambios</button>
    </div>

</form>
</div>

</body>
</html>
