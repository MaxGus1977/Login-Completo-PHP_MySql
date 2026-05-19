<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Netflix Style</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        /* Fondo icónico oscuro con imagen difuminada de catálogo */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), 
                        url('https://assets.nflxext.com/ffe/siteui/vlv3/f841d4c7-10e1-40af-b8b0-6c8cd7477aea/disabled/AR-es-20220502-popsignuptwoweeks-perspective_alpha_website_large.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #fff;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Contenedor principal translúcido */
        .login-container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 60px 68px 40px;
            width: 450px;
            border-radius: 4px;
            box-sizing: border-box;
        }

        h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 28px;
        }

        /* Campos de texto estilo Netflix */
        .form-control-netflix {
            background: #333333;
            border: none;
            border-radius: 4px;
            color: #fff;
            height: 50px;
            line-height: 50px;
            padding: 16px 20px;
            margin-bottom: 16px;
        }

        .form-control-netflix:focus {
            background: #454545;
            color: #fff;
            box-shadow: none;
            border: none;
        }

        /* El famoso botón rojo */
        .btn-netflix {
            background-color: #E50914;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            padding: 16px;
            border-radius: 4px;
            border: none;
            margin-top: 24px;
            transition: background 0.2s ease;
        }

        .btn-netflix:hover {
            background-color: #C11119;
            color: #fff;
        }

        /* Enlaces secundarios y ayuda */
        .login-help {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #b3b3b3;
            margin-top: 10px;
        }

        .login-help a {
            color: #b3b3b3;
            text-decoration: none;
        }

        .login-help a:hover {
            text-decoration: underline;
        }

        /* Texto de pie de formulario */
        .signup-now {
            color: #737373;
            font-size: 14px;
            margin-top: 40px;
        }

        .signup-now a {
            color: #fff;
            text-decoration: none;
        }

        .signup-now a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h2>Inicia sesión</h2>
        
        <form action="ingreso.php" method="post">
            <div class="form-group m-0">
                <input type="text" name="usuario" class="form-control-netflix w-100" placeholder="Nombre de usuario" required>
            </div>
            
            <div class="form-group m-0">
                <input type="password" name="password" class="form-control-netflix w-100" placeholder="Contraseña" required>
            </div>
            
            <button type="submit" name="Enviar" class="btn btn-netflix btn-block">Iniciar sesión</button>
            
            <div class="login-help">
                <div class="form-check p-0">
                    <input type="checkbox" id="rememberMe" style="accent-color: #737373;">
                    <label for="rememberMe" class="ml-1" style="cursor: pointer;">Recuérdame</label>
                </div>
                <a href="recuperar_clave.php">¿Olvidaste tu contraseña?</a>
            </div>
        </form>

        <div class="signup-now">
            ¿Primera vez en el sistema? <a href="alta.php">Regístrate ahora</a>.
        </div>
    </div>

</body>
</html>