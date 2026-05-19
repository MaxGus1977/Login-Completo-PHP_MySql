<?php
// Iniciamos sesión por si deseas guardar alertas
session_start();
// Conexión centralizada a la base de datos
require_once 'dbconn.php';

$mensaje_feedback = "";

if (isset($_POST['Enviar'])) {
    // Validar que las contraseñas coincidan y los campos no estén vacíos
    if (
        !empty($_POST['nombre']) && !empty($_POST['apellido']) && 
        !empty($_POST['email']) && !empty($_POST['User']) && 
        !empty($_POST['password']) && ($_POST['password'] === $_POST['Cpassword'])
    ) {
        // Sanitización estricta contra Inyecciones SQL
        $nombre   = mysqli_real_escape_string($conex, trim($_POST['nombre']));
        $apellido = mysqli_real_escape_string($conex, trim($_POST['apellido']));
        $email    = mysqli_real_escape_string($conex, trim($_POST['email']));
        $User     = mysqli_real_escape_string($conex, trim($_POST['User']));
        $password = $_POST['password'];

        // Cifrado seguro de la contraseña
        $pass_cifrada = password_hash($password, PASSWORD_DEFAULT, array("cost" => 10));

        // Verificar primero si el usuario o email ya existen para dar un error limpio
        $verificar = "SELECT email, user FROM registronuevo WHERE email='$email' OR user='$User' LIMIT 1";
        $res_verificar = mysqli_query($conex, $verificar);

        if (mysqli_num_rows($res_verificar) > 0) {
            $mensaje_feedback = "<div class='alert alert-danger'>❌ El nombre de usuario o el email ya se encuentran registrados.</div>";
        } else {
            // Insertar nuevo registro si todo está en orden
            $consulta = "INSERT INTO registronuevo (nombre, apellido, email, user, pass) VALUES ('$nombre','$apellido','$email','$User','$pass_cifrada')";
            $resultado = mysqli_query($conex, $consulta);

            if ($resultado) {
                // Éxito: Mostramos mensaje y redirigimos de forma segura con JS para evitar errores de cabeceras
                $mensaje_feedback = "
                <div class='alert alert-success text-center'>
                    <h4>¡Registro Exitoso! 🎉</h4>
                    <p>Serás redirigido al inicio de sesión en 3 segundos...</p>
                </div>
                <script>
                    setTimeout(function(){
                        window.location.href = 'index.php';
                    }, 3000);
                </script>";
            } else {
                $mensaje_feedback = "<div class='alert alert-danger'>❌ Ocurrió un error inesperado en la base de datos.</div>";
            }
        }
    } else {
        $mensaje_feedback = "<div class='alert alert-danger'>❌ Por favor, complete todos los campos correctamente y verifique que las contraseñas coincidan.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Netflix Style</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.85)), 
                        url('https://assets.nflxext.com/ffe/siteui/vlv3/f841d4c7-10e1-40af-b8b0-6c8cd7477aea/disabled/AR-es-20220502-popsignuptwoweeks-perspective_alpha_website_large.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #fff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .register-container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 40px 50px;
            width: 500px;
            border-radius: 4px;
            box-sizing: border-box;
        }

        h2 {
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .form-control-netflix {
            background: #333333;
            border: none;
            border-radius: 4px;
            color: #fff;
            height: 45px;
            padding: 10px 15px;
            margin-bottom: 14px;
        }

        .form-control-netflix:focus {
            background: #454545;
            color: #fff;
            box-shadow: none;
            border: none;
        }

        .btn-netflix {
            background-color: #E50914;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            padding: 12px;
            border-radius: 4px;
            border: none;
            margin-top: 15px;
            transition: background 0.2s ease;
        }

        .btn-netflix:hover {
            background-color: #C11119;
            color: #fff;
        }

        .alert {
            background-color: #e87c03;
            border: none;
            color: white;
            font-size: 14px;
        }
        .alert-success {
            background-color: #2b7a3a;
        }

        .login-now {
            color: #737373;
            font-size: 15px;
            margin-top: 25px;
            text-align: center;
        }

        .login-now a {
            color: #fff;
            text-decoration: none;
        }

        .login-now a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h2>Registrate</h2>
        
        <?php echo $mensaje_feedback; ?>

        <form action="alta.php" method="post">
            <div class="row">
                <div class="col-md-6 form-group m-0">
                    <input type="text" name="nombre" class="form-control-netflix w-100" placeholder="Nombre" required>
                </div>
                <div class="col-md-6 form-group m-0">
                    <input type="text" name="apellido" class="form-control-netflix w-100" placeholder="Apellido" required>
                </div>
            </div>
            
            <div class="form-group m-0">
                <input type="email" name="email" class="form-control-netflix w-100" placeholder="Correo electrónico" required>
            </div>

            <div class="form-group m-0">
                <input type="text" name="User" class="form-control-netflix w-100" placeholder="Nombre de usuario" required>
            </div>
            
            <div class="form-group m-0">
                <input type="password" name="password" class="form-control-netflix w-100" placeholder="Contraseña" required>
            </div>

            <div class="form-group m-0">
                <input type="password" name="Cpassword" class="form-control-netflix w-100" placeholder="Confirmar contraseña" required>
            </div>
            
            <button type="submit" name="Enviar" class="btn btn-netflix btn-block">Crear Cuenta</button>
        </form>

        <div class="login-now">
            ¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a>.
        </div>
    </div>

</body>
</html>