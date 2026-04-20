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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Captura de datos
    $rut = $_POST['rut'];
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $curso_procedencia_2025 = $_POST['curso_procedencia_2025'];
    $procedencia = $_POST['procedencia'];
    $pueblo_originario = $_POST['pueblo_originario'];
    $con_quien_vive = $_POST['con_quien_vive'];
    $curso = $_POST['curso'];
    $nacionalidad = $_POST['nacionalidad'];
    $fecha_matricula = $_POST['fecha_matricula'];
    $curso_repetido = $_POST['curso_repetido'];
    $puntaje_fps = (int)$_POST['puntaje_fps'];
    $sector = $_POST['sector'];
    $vivienda = $_POST['vivienda'];
    $ingreso_familiar = (int)$_POST['ingreso_familiar'];
    $transporte = $_POST['transporte'];
    $tipo_vivienda = $_POST['tipo_vivienda'];
    $programa_gobierno = $_POST['programa_gobierno'];
    $grupo_sanguineo = $_POST['grupo_sanguineo'];
    $sistema_salud = $_POST['sistema_salud'];
    $alergias = $_POST['alergias'];
    $alergias_detalle = $_POST['alergias_detalle'];
    $medicamentos = $_POST['medicamentos'];
    $medicamentos_detalle = $_POST['medicamentos_detalle'];
    $dificultad_ef = $_POST['dificultad_ef'];
    $documento_ef = $_POST['documento_ef'];
    $escuela_especial = $_POST['escuela_especial'];
    $escuela_especial_detalle = $_POST['escuela_especial_detalle'];
    $documentacion = $_POST['documentacion'];
    $necesidad_especial = $_POST['necesidad_especial'];
    $internet = $_POST['internet'];

    // Procesar equipos (checkboxes)
    $equipos = isset($_POST['equipos']) ? (is_array($_POST['equipos']) ? implode(",", $_POST['equipos']) : $_POST['equipos']) : "";

    $autoriza_imagen = $_POST['autoriza_imagen'];
    $acepta_uniforme = $_POST['acepta_uniforme'];
    $seguro = $_POST['seguro'];
    $tipo_estudiante = $_POST['tipo_estudiante'];
    $usuario_id = (int)$_SESSION['usuario_id'];

    // Consulta preparada
    $stmt = $conn->prepare("INSERT INTO estudiantes 
        (rut, nombre, fecha_nacimiento, curso_procedencia_2025, procedencia, pueblo_originario, con_quien_vive, curso, nacionalidad, fecha_matricula, curso_repetido,
         puntaje_fps, sector, vivienda, ingreso_familiar, transporte, tipo_vivienda, programa_gobierno,
         grupo_sanguineo, sistema_salud, alergias, alergias_detalle, medicamentos, medicamentos_detalle, dificultad_ef, documento_ef,
         escuela_especial, escuela_especial_detalle, documentacion, necesidad_especial,
         internet, equipos, autoriza_imagen, acepta_uniforme, seguro, usuario_id, tipo_estudiante) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "sssssssssssissssssssssssssssssssssssi",
        $rut, $nombre, $fecha_nacimiento, $curso_procedencia_2025, $procedencia,
        $pueblo_originario, $con_quien_vive, $curso, $nacionalidad, $fecha_matricula,
        $curso_repetido,
        $puntaje_fps,        // i
        $sector, $vivienda,
        $ingreso_familiar,   // i
        $transporte, $tipo_vivienda, $programa_gobierno, $grupo_sanguineo, $sistema_salud,
        $alergias, $alergias_detalle, $medicamentos, $medicamentos_detalle, $dificultad_ef,
        $documento_ef, $escuela_especial, $escuela_especial_detalle, $documentacion, $necesidad_especial,
        $internet, $equipos, $autoriza_imagen, $acepta_uniforme, $seguro,
        $usuario_id,         // i
        $tipo_estudiante
    );

    if ($stmt->execute()) {
        header("Location: listar_estudiantes.php");
        exit;
    } else {
        echo "❌ Error al matricular: " . $stmt->error;
    }

    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Matrícula Estudiantes</title>
  <!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Matrícula Estudiantes</title>
  <style>
    * { box-sizing: border-box; }

    body { 
      font-family: Arial, sans-serif; 
      background: #fafafa; 
      margin: 0; 
      padding: 20px; 
      color: #333; 
    }

    h2 { 
      text-align: center; 
      color: #8b0000; /* Rojo institucional */
      margin-top: 0; 
    }

    .link-btn { 
      display: inline-block; 
      background: #8b0000; 
      color: #fff; 
      padding: 10px 16px; 
      border-radius: 8px; 
      text-decoration: none; 
      margin-bottom: 20px;
      transition: background 0.3s ease;
    }
    .link-btn:hover { background: #600000; }

    .card {
      width: 800px; 
      margin: 20px auto; 
      background: #fff; 
      padding: 24px 30px;
      border-radius: 14px; 
      box-shadow: 0 3px 8px rgba(0,0,0,0.12); 
      border: 1px solid #ddd;
    }

    h4 { 
      margin-bottom: 15px; 
      color: #8b0000; 
      border-bottom: 2px solid #8b0000; 
      padding-bottom: 6px; 
      font-size: 18px; 
    }

    .card label { 
      display: block; 
      margin-top: 12px; 
      margin-bottom: 6px; 
      font-weight: bold; 
      text-align: left; 
    }

    .card input[type="text"],
    .card input[type="number"],
    .card input[type="date"],
    .card input[type="email"],
    .card select,
    .card textarea {
        width: 100%; 
        padding: 10px 12px; 
        margin-bottom: 14px; 
        border: 1px solid #bbb; 
        border-radius: 6px; 
        font-size: 14px; 
        background: #fff;
    }

    .card input[type="radio"], 
    .card input[type="checkbox"] { 
        width: auto; 
        margin-right: 6px; 
        display: inline-block; 
        vertical-align: middle; 
    }

    button { 
      background: #8b0000; 
      color: white; 
      border: none; 
      cursor: pointer; 
      margin-top: 15px; 
      font-size: 16px; 
      padding: 12px 20px; 
      border-radius: 8px; 
      transition: background 0.3s ease;
    }
    button:hover { background: #600000; }

    .card:last-of-type { text-align: center; }
  </style>
</head>
<body>
  <a href="menu_principal.php" class="link-btn">🏠 Volver al Menú Principal</a>
  <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?> 👋</h2>
  <form method="POST">
    <div class="card">
  <h4>Identificación</h4>

  <label for="tipo_estudiante">Tipo de Estudiante:</label>
  <select id="tipo_estudiante" name="tipo_estudiante" required>
    <option value="nuevo">Nuevo</option>
    <option value="antiguo">Antiguo</option>
  </select>

  <label for="rut">RUT:</label>
 <input id="rut" type="text" name="rut" required 
   value="<?php echo isset($_GET['rut']) ? htmlspecialchars($_GET['rut']) : ''; ?>">


  <label for="nombre">Nombre Completo:</label>
  <input id="nombre" type="text" name="nombre" required>

  <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
  <input id="fecha_nacimiento" type="date" name="fecha_nacimiento">

  <label for="procedencia">Procedencia:</label>
  <input id="procedencia" type="text" name="procedencia">

  <label for="pueblo_originario">Pueblo Originario:</label>
  <input id="pueblo_originario" type="text" name="pueblo_originario">

  <label for="con_quien_vive">¿Con quién vive?:</label>
  <input id="con_quien_vive" type="text" name="con_quien_vive">

  <label for="curso">Curso</label>
<select name="curso" required>
    <option value="">-- Seleccione --</option>
    <option value="Pre-Kínder">Pre-Kínder</option>
    <option value="Kínder">Kínder</option>
    <option value="1° Básico">1° Básico</option>
    <option value="2° Básico">2° Básico</option>
    <option value="3° Básico">3° Básico</option>
    <option value="4° Básico">4° Básico</option>
    <option value="5° Básico">5° Básico</option>
    <option value="6° Básico">6° Básico</option>
    <option value="7° Básico">7° Básico</option>
    <option value="8° Básico">8° Básico</option>
</select>

  <label for="nacionalidad">Nacionalidad:</label>
  <input id="nacionalidad" type="text" name="nacionalidad">

  <label for="fecha_matricula">Fecha Matrícula:</label>
  <input id="fecha_matricula" type="date" name="fecha_matricula">

  <tr>
  <th>Curso Repetido</th>
  <td>
    <select name="curso_repetido" required>
      <option value="N/A">N/A</option>
      <option value="Pre-Kínder">Pre-Kínder</option>
      <option value="Kínder">Kínder</option>
      <option value="1° Básico">1° Básico</option>
      <option value="2° Básico">2° Básico</option>
      <option value="3° Básico">3° Básico</option>
      <option value="4° Básico">4° Básico</option>
      <option value="5° Básico">5° Básico</option>
      <option value="6° Básico">6° Básico</option>
      <option value="7° Básico">7° Básico</option>
      <option value="8° Básico">8° Básico</option>
    </select>
  </td>
</tr>

  <tr>
    <th>Curso de Procedencia 2025</th>
    <td>
        <select name="curso_procedencia_2025" required>
            <option value="">Seleccione...</option>
            <option value="Ninguno">Ninguno</option>
            <option value="Pre-Kínder A">Pre-Kínder A</option>
            <option value="Pre-Kínder B">Pre-Kínder B</option>
            <option value="Kínder A">Kínder A</option>
            <option value="Kínder B">Kínder B</option>
            <option value="1°A">1°A</option>
            <option value="1°B">1°B</option>
            <option value="1°C">1°C</option>
            <option value="2°A">2°A</option>
            <option value="2°B">2°B</option>
            <option value="3°A">3°A</option>
            <option value="3°B">3°B</option>
            <option value="4°A">4°A</option>
            <option value="4°B">4°B</option>
            <option value="4°C">4°C</option>
            <option value="5°A">5°A</option>
            <option value="5°B">5°B</option>
            <option value="5°C">5°C</option>
            <option value="6°A">6°A</option>
            <option value="6°B">6°B</option>
            <option value="6°C">6°C</option>
            <option value="7°A">7°A</option>
            <option value="7°B">7°B</option>
            <option value="7°C">7°C</option>
            <option value="7°D">7°D</option>
        </select>
    </td>
</tr>

</div>

<div class="card">
  <h4>Antecedentes Apoderado Oficial</h4>

  <label>Nombre Completo:</label>
  <input type="text" name="apo_ofi_nombre">

  <label>RUT:</label>
  <input type="text" name="apo_ofi_rut">

  <label>Dirección:</label>
  <input type="text" name="apo_ofi_direccion">

  <label>Comuna:</label>
  <input type="text" name="apo_ofi_comuna">

  <label>Correo Electrónico:</label>
  <input type="email" name="apo_ofi_correo">

  <label>Nivel Educacional:</label>
  <input type="text" name="apo_ofi_nivel">

  <label>Parentesco:</label>
  <input type="text" name="apo_ofi_parentesco">

  <label>Fecha de Nacimiento:</label>
  <input type="date" name="apo_ofi_fecha">

  <label>Teléfono:</label>
  <input type="text" name="apo_ofi_telefono">

  <label>En caso de emergencia, avisar a:</label>
  <input type="text" name="apo_ofi_emergencia">
</div>

<div class="card">
  <h4>Antecedentes Apoderado Suplente</h4>

  <label>Nombre Completo:</label>
  <input type="text" name="apo_sup_nombre">

  <label>RUT:</label>
  <input type="text" name="apo_sup_rut">

  <label>Dirección:</label>
  <input type="text" name="apo_sup_direccion">

  <label>Comuna:</label>
  <input type="text" name="apo_sup_comuna">

  <label>Correo Electrónico:</label>
  <input type="email" name="apo_sup_correo">

  <label>Nivel Educacional:</label>
  <input type="text" name="apo_sup_nivel">

  <label>Parentesco:</label>
  <input type="text" name="apo_sup_parentesco">

  <label>Fecha de Nacimiento:</label>
  <input type="date" name="apo_sup_fecha">

  <label>Teléfono:</label>
  <input type="text" name="apo_sup_telefono">
</div>


    <!-- Puedes duplicar la .card para las otras secciones manteniendo el mismo estilo -->
    <div class="card">
      <h4>Antecedentes Sociales</h4>

      <label for="puntaje_fps">Puntaje FPS:</label>
  <input id="puntaje_fps" type="number" name="puntaje_fps">

  <label>Sector:</label>
  <input type="radio" name="sector" value="urbano"> Urbano
  <input type="radio" name="sector" value="rural"> Rural

  <label>Pertenencia de Vivienda:</label>
  <input type="radio" name="vivienda" value="propia"> Propia
  <input type="radio" name="vivienda" value="allegado"> Allegado
  <input type="radio" name="vivienda" value="arrendado"> Arrendado

  <label for="ingreso_familiar">Ingreso Familiar (aprox):</label>
  <input id="ingreso_familiar" type="number" name="ingreso_familiar">

  <label>Medio de transporte:</label>
  <input type="radio" name="transporte" value="publico"> Público
  <input type="radio" name="transporte" value="colegio"> Colegio
  <input type="radio" name="transporte" value="privado"> Privado
  <input type="radio" name="transporte" value="pie"> A pie

  <label>Tipo de vivienda:</label>
  <input type="radio" name="tipo_vivienda" value="casa"> Casa
  <input type="radio" name="tipo_vivienda" value="departamento"> Departamento

   <label>¿Es beneficiario de algún programa del gobierno?</label>
  <input type="radio" name="programa_gobierno" value="Sí"> Sí
  <input type="radio" name="programa_gobierno" value="No"> No
</div>

    <div class="card">
      <h4>Antecedentes de Salud</h4>
      <label>Grupo Sanguíneo:</label>
      <input type="text" name="grupo_sanguineo">

      <label>Sistema de Salud:</label>
      <input type="radio" name="sistema_salud" value="CESFAM"> CESFAM
      <input type="radio" name="sistema_salud" value="Hospital"> Hospital
      <input type="radio" name="sistema_salud" value="Clínica"> Clínica

      <label>Alergias:</label>
      <input type="radio" name="alergias" value="Sí"> Sí
      <input type="radio" name="alergias" value="No"> No
      <input type="text" name="alergias_detalle" placeholder="Especificar si es sí">

      <label>Medicamentos Permanentes:</label>
      <input type="radio" name="medicamentos" value="Sí"> Sí
      <input type="radio" name="medicamentos" value="No"> No
      <input type="text" name="medicamentos_detalle" placeholder="Especificar si es sí">

       <label>¿Tiene alguna dificultad para realizar educación física?</label>
      <input type="radio" name="dificultad_ef" value="Sí"> Sí
      <input type="radio" name="dificultad_ef" value="No"> No

  <label>Documentación que acredite esto:</label>
  <input type="text" name="documento_ef" placeholder="Ejemplo: Certificado médico">
</div>
    
    </div>

     

    <div class="card">
      <h4>Antecedentes Académicos</h4>
      <label>Escuela especial/lenguaje:</label>
      <input type="radio" name="escuela_especial" value="Sí"> Sí
      <input type="radio" name="escuela_especial" value="No"> No
      <input type="text" name="escuela_especial_detalle" placeholder="Especificar si es sí">

       <label>¿Posee alguna necesidad educativa especial? ¿Cuál?</label>
  <input type="text" name="necesidad_especial" placeholder="Especificar si corresponde">
  <label>Documentación complementaria:</label>
      <input type="radio" name="documentacion" value="Sí"> Sí
      <input type="radio" name="documentacion" value="No"> No
      <input type="radio" name="documentacion" value="No Aplica"> No Aplica
    </div>
</div>

      

    <div class="card">
      <h4>Antecedentes Tecnológicos</h4>
      <label>Internet en el hogar:</label>
      <input type="radio" name="internet" value="Sí"> Sí
      <input type="radio" name="internet" value="No"> No

      <label>Equipos Tecnológicos:</label>
      <input type="checkbox" name="equipos[]" value="ninguno"> Ninguno
      <input type="checkbox" name="equipos[]" value="celular"> Celular
      <input type="checkbox" name="equipos[]" value="tablet"> Tablet
      <input type="checkbox" name="equipos[]" value="computador"> Computador
    </div>

    <div class="card">
      <h4>Derechos e Institucional</h4>
      <label>Autoriza uso de imagen:</label>
      <input type="radio" name="autoriza_imagen" value="Sí"> Sí
      <input type="radio" name="autoriza_imagen" value="No"> No

      <label>Acepta uso de uniforme:</label>
      <input type="radio" name="acepta_uniforme" value="Sí"> Sí
      <input type="radio" name="acepta_uniforme" value="No"> No
       <label>¿Aplica al seguro escolar o posee seguro privado?</label>
  <input type="radio" name="seguro" value="Escolar"> Seguro Escolar
  <input type="radio" name="seguro" value="Privado"> Seguro Privado
</div>
   
     </div>
   
    <div class="card" style="text-align: center;">
      <button type="submit">💾 Guardar Matrícula</button>
    </div>
  </form>


</body>
</html>