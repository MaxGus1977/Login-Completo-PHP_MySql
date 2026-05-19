<?php
// Iniciar sesión para almacenar el estado del login
session_start();

// Conexión centralizada a la base de datos
require_once 'dbconn.php';

if (isset($_POST['Enviar'])) {
    
    // Sanitización estricta del nombre de usuario recibido por el POST
    $usuario = mysqli_real_escape_string($conex, trim($_POST['usuario']));
    $password = $_POST['password'];

    // Buscar si el usuario existe mediante una consulta segura
    $sql = "SELECT * FROM registronuevo WHERE user = '$usuario' LIMIT 1";
    $result = mysqli_query($conex, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $hashedPassword = $row['pass'];

        // Verificar el hash seguro de la contraseña
        if (password_verify($password, $hashedPassword)) {
            // Credenciales correctas: Guardar variables de sesión globales
            $_SESSION["usuario"] = $row['user'];
            $_SESSION["nombre_completo"] = $row['nombre'] . " " . $row['apellido'];
            
            // Cerrar conexión antes de redirigir de forma limpia
            mysqli_close($conex);
            header("Location: accesocorrecto.php");
            exit();
        }
    }
    
    // Si llegó aquí es porque el usuario o la contraseña fallaron.
    // Mostramos un mensaje integrado al estilo visual general de la aplicación.
    mysqli_close($conex);
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Error de Autenticación</title>
        <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css'>
        <style>
            body { background-color: #141414; color: #fff; font-family: Arial, sans-serif; height: 100vh; display: flex; justify-content: center; align-items: center; text-align: center;}
            .error-box { background: #000; padding: 40px; border-radius: 4px; border: 1px solid #333; max-width: 400px; }
            .btn-netflix { background-color: #E50914; color: #fff; font-weight: bold; margin-top: 20px; }
            .btn-netflix:hover { background-color: #C11119; color: #fff; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h3 style='color: #E50914;'>❌ Error de Ingreso</h3>
            <p class='mt-3 text-muted'>El usuario o la contraseña introducidos son incorrectos.</p>
            <a href='index.php' class='btn btn-netflix btn-block'>Volver a intentar</a>
        </div>
    </body>
    </html>";
    exit();

} else {
    // Redirección si se intenta acceder al archivo de forma directa sin pasar por el formulario
    header("Location: index.php");
    exit();
}
?>