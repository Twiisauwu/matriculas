<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rut = $_POST['rut'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE rut='$rut'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if ($password === $user['password']) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre_completo'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: menu_principal.php");
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso usuarios</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      display: flex;
      height: 100vh;
    }

    /* Lado izquierdo */
    .left-side {
      flex: 1;
      background: url('fondo.jpg') no-repeat center center;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2rem;
      font-weight: bold;
      background-color: #0a47a3; /* fallback si no hay imagen */
    }

  .left {
  flex: 1;
  background: url('fondo.jpg') no-repeat center center;
  background-size: cover;
  display: flex;
  justify-content: center;   /* Centra horizontal */
  align-items: center;       /* Centra vertical */
  color: white;
  font-size: 2.5rem;
  font-weight: bold;
  text-align: center;
}


    /* Lado derecho */
    .right-side {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-box {
      width: 80%;
      max-width: 400px;
    }

    .login-box h2 {
      margin-bottom: 20px;
      text-align: center;
      color: #333;
    }

    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }

    .login-box label {
      font-size: 0.9rem;
      color: #555;
    }

    .login-box button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 25px;
      background: #d631ffff;
      color: white;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      margin-top: 10px;
    }

   

    .extra {
      margin-top: 15px;
      text-align: center;
      font-size: 0.9rem;
      color: #666;
    }

    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
    }
  </style>
</head>
<body>

  <!-- Lado izquierdo -->
  <div class="left">
  </div>

  <!-- Lado derecho -->
  <div class="right-side">
    <div class="login-box">
      <h2>Acceso Matriculador</h2>
      <form method="POST">
        <input type="text" name="rut" placeholder="RUT" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Iniciar sesión</button>
      </form>
      <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
      <div class="extra">
      </div>
    </div>
  </div>

</body>
</html>
