<?php
session_start();
// Conexión centralizada a la base de datos
require_once 'dbconn.php';

// Validar si el usuario realmente ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$mensaje_feedback = "";
$usuario_activo = $_SESSION['usuario'];

if (isset($_POST['Cambiar'])) {
    // Validar que ningún campo llegue vacío
    if (!empty($_POST['pass_actual']) && !empty($_POST['pass_nueva']) && !empty($_POST['pass_conf'])) {
        
        $pass_actual = $_POST['pass_actual'];
        $pass_nueva  = $_POST['pass_nueva'];
        $pass_conf   = $_POST['pass_conf'];

        // 1. Verificar si las nuevas contraseñas coinciden entre sí
        if ($pass_nueva !== $pass_conf) {
            $mensaje_feedback = "<div class='alert alert-danger'>❌ Las nuevas contraseñas no coinciden.</div>";
        } else {
            // Sanitizar el nombre de usuario de la sesión
            $usuario_clean = mysqli_real_escape_string($conex, $usuario_activo);
            
            // 2. Obtener el hash actual de la base de datos para verificarlo
            $sql = "SELECT pass FROM registronuevo WHERE user = '$usuario_clean' LIMIT 1";
            $resultado = mysqli_query($conex, $sql);

            if ($resultado && mysqli_num_rows($resultado) == 1) {
                $row = mysqli_fetch_assoc($resultado);
                $hash_actual = $row['pass'];

                // 3. Verificar si la contraseña actual ingresada es correcta
                if (password_verify($pass_actual, $hash_actual)) {
                    
                    // 4. Cifrar la nueva contraseña de forma segura
                    $nuevo_hash = password_hash($pass_nueva, PASSWORD_DEFAULT, array("cost" => 10));
                    
                    // 5. Actualizar en la base de datos
                    $update_sql = "UPDATE registronuevo SET pass = '$nuevo_hash' WHERE user = '$usuario_clean'";
                    
                    if (mysqli_query($conex, $update_sql)) {
                        $mensaje_feedback = "
                        <div class='alert alert-success text-center'>
                            <h4>¡Contraseña actualizada! 🎉</h4>
                            <p>Serás redirigido al panel en 3 segundos...</p>
                        </div>
                        <script>
                            setTimeout(function(){
                                window.location.href = 'accesocorrecto.php';
                            }, 3000);
                        </script>";
                    } else {
                        $mensaje_feedback = "<div class='alert alert-danger'>❌ Error interno al actualizar la base de datos.</div>";
                    }
                } else {
                    $mensaje_feedback = "<div class='alert alert-danger'>❌ La contraseña actual introducida es incorrecta.</div>";
                }
            } else {
                $mensaje_feedback = "<div class='alert alert-danger'>❌ Error al identificar el usuario activo.</div>";
            }
        }
    } else {
        $mensaje_feedback = "<div class='alert alert-danger'>❌ Por favor, complete todos los campos obligatorios.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña - Netflix Style</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), 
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
        }

        .crypto-container {
            background-color: rgba(0, 0, 0, 0.85);
            padding: 40px 50px;
            width: 450px;
            border-radius: 4px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 24px;
        }

        .form-control-netflix {
            background: #333333;
            border: none;
            border-radius: 4px;
            color: #fff;
            height: 50px;
            padding: 10px 15px;
            margin-bottom: 16px;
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
            padding: 14px;
            border-radius: 4px;
            border: none;
            margin-top: 10px;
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

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #b3b3b3;
            text-decoration: none;
            font-size: 15px;
        }

        .back-link:hover {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="crypto-container">
        <h2>Cambiar Contraseña</h2>
        
        <?php echo $mensaje_feedback; ?>

        <form action="cambiar_contra.php" method="post">
            
            <div class="form-group m-0">
                <label class="text-muted small">Contraseña Actual</label>
                <input type="password" name="pass_actual" class="form-control-netflix w-100" placeholder="Introduce tu clave actual" required>
            </div>
            
            <div class="form-group m-0">
                <label class="text-muted small">Nueva Contraseña</label>
                <input type="password" name="pass_nueva" class="form-control-netflix w-100" placeholder="Nueva contraseña" required>
            </div>

            <div class="form-group m-0">
                <label class="text-muted small">Confirmar Nueva Contraseña</label>
                <input type="password" name="pass_conf" class="form-control-netflix w-100" placeholder="Repite la nueva contraseña" required>
            </div>
            
            <button type="submit" name="Cambiar" class="btn btn-netflix btn-block">Guardar Cambios</button>
        </form>

        <a href="accesocorrecto.php" class="back-link">Volver al Panel</a>
    </div>

</body>
</html>