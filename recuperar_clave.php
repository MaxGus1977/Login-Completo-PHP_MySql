<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - Proyecto Final</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body { background-color: #f2f2f2; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { width: 400px; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); }
        .card-header { background-color: #f2f2f2; text-align: center; border-bottom: none; }
        .btn-primary { background-color: #ff6600; border: none; }
        .btn-primary:hover { background-color: #e65c00; }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <h2>Recuperar Clave</h2>
            <p class="text-muted">Introduce tu correo para enviarte una nueva contraseña temporal.</p>
        </div>
        <div class="card-body">
            <form action="procesar_recupero.php" method="post">
                <div class="form-group">
                    <label tribes="email">Correo Electrónico</label>
                    <input type="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
                </div>
                <div class="form-group">
                    <input type="submit" value="Enviar Enlace" class="btn btn-primary btn-block">
                </div>
            </form>
            <a href="index.php" class="btn btn-link btn-block text-muted">Volver al Inicio de Sesión</a>
        </div>
    </div>
</body>
</html>