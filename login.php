<?php


$servername = "sql5.freesqldatabase.com";
$dbusername = "sql5804283";
$dbpassword = "LGpa5Bm3a1";
$dbname = "sql5804283";

// Crear conexión
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verifica la existencia de los campos
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Prepara y ejecuta consulta
    $stmt = $conn->prepare("SELECT * FROM Usuarios WHERE User=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verifica la contraseña (comparación directa, ajusta si usas password_hash)
        if ($password === $user['Password']) {
            session_regenerate_id();
            $_SESSION['usuario'] = $username;
            header("Location: index.php");
            exit;
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
</head>
<body>
  <h2>Iniciar sesión</h2>
  <form method="POST" action="login.php">
    <input type="text" name="username" placeholder="Usuario" required>
    <br><br>
    <input type="password" name="password" placeholder="Contraseña" required>
    <br><br>
    <button type="submit">Ingresar</button>
  </form>
  <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>
</body>
</html>