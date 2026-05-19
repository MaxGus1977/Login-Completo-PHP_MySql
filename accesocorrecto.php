<?php
session_start();

// Validar si el usuario realmente ha iniciado sesión
if (!isset($_SESSION['usuario'])) {
    // Si no hay sesión activa, redirigir de inmediato al login (index.php)
    header("Location: index.php");
    exit();
}

// Obtener el nombre del usuario para personalizar la bienvenida
$nombre_usuario = isset($_SESSION['nombre_completo']) ? $_SESSION['nombre_completo'] : $_SESSION['usuario'];
$inicial_usuario = strtoupper(substr($_SESSION['usuario'], 0, 1));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Netflix Style Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            color: #fff;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Barra de navegación flotante estilo Netflix */
        .navbar-netflix {
            background: linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            padding: 15px 4%;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 10;
            transition: background-color 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Efecto solidificarse al hacer scroll hacia abajo */
        .navbar-netflix.scrolled {
            background-color: #141414 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .brand-logo {
            color: #E50914;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: 0.5px;
            text-decoration: none !important;
            text-transform: uppercase;
        }

        .brand-logo:hover {
            color: #B20710;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            margin-left: 25px;
            flex-grow: 1;
        }

        .nav-menu li a {
            color: #e5e5e5;
            text-decoration: none;
            font-size: 14px;
            margin-right: 18px;
            transition: color 0.2s ease;
        }

        .nav-menu li a:hover, .nav-menu li a.active {
            color: #fff;
            font-weight: 500;
        }

        .nav-profile-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Avatar cuadrado representativo de perfiles Netflix */
        .profile-avatar {
            width: 34px;
            height: 34px;
            border-radius: 4px;
            background-color: #1b8ece; /* Color clásico del perfil por defecto */
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #fff;
            font-size: 16px;
            box-shadow: 0 0 5px rgba(0,0,0,0.3);
        }

        .btn-logout {
            background-color: rgba(0, 0, 0, 0.4);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 4px;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background-color: #E50914;
            border-color: #E50914;
            color: #fff;
        }

        /* Cartelera Principal (Hero Banner) */
        .hero-banner {
            height: 75vh;
            position: relative;
            background: linear-gradient(rgba(0, 0, 0, 0.2), rgba(20, 20, 20, 1)), 
                        url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=1920&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            padding: 0 4%;
        }

        .hero-content {
            max-width: 650px;
            z-index: 2;
            margin-top: 50px;
        }

        .hero-badge {
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #aaa;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .hero-badge i {
            color: #E50914;
        }

        .hero-title {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.1;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        }

        .hero-description {
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 25px;
            color: #e5e5e5;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.8);
        }

        .hero-buttons .btn {
            padding: 10px 24px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 4px;
            margin-right: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            transition: opacity 0.2s ease;
        }

        .btn-play {
            background-color: #ffffff;
            color: #000000;
        }

        .btn-play:hover {
            background-color: rgba(255, 255, 255, 0.75);
            color: #000000;
        }

        .btn-info-netflix {
            background-color: rgba(109, 109, 110, 0.7);
            color: #ffffff;
        }

        .btn-info-netflix:hover {
            background-color: rgba(109, 109, 110, 0.4);
            color: #ffffff;
        }

        /* Contenedor de filas del catálogo modular */
        .content-wrapper {
            padding: 0 4% 60px;
            margin-top: -60px;
            position: relative;
            z-index: 3;
        }

        .category-row {
            margin-bottom: 35px;
        }

        .row-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            color: #e5e5e5;
            display: inline-block;
        }

        /* Fila de tarjetas */
        .netflix-row {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 15px 0;
            scrollbar-width: none;
        }

        .netflix-row::-webkit-scrollbar {
            display: none;
        }

        .card-netflix {
            min-width: 240px;
            max-width: 240px;
            background-color: #181818;
            border-radius: 4px;
            overflow: hidden;
            cursor: pointer;
            position: relative;
            aspect-ratio: 16/9;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.4s ease;
        }

        /* Increíble efecto hover escalado de Netflix */
        .card-netflix:hover {
            transform: scale(1.12);
            box-shadow: 0 12px 25px rgba(0,0,0,0.8);
            z-index: 5;
        }

        .card-img-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #222, #333);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 15px;
            text-align: center;
        }

        .card-img-placeholder i {
            font-size: 24px;
            color: #E50914;
            margin-bottom: 8px;
        }

        .card-title {
            font-size: 13px;
            font-weight: 700;
            margin: 0;
            color: #fff;
        }

        .card-subtitle {
            font-size: 11px;
            color: #777;
            margin-top: 3px;
        }

        footer {
            color: #757575;
            padding: 30px 4%;
            font-size: 13px;
            border-top: 1px solid #222;
            text-align: center;
        }
    </style>
</head>
<body>

    <nav class="navbar-netflix" id="mainNav">
        <div class="d-flex align-items-center">
            <a href="#" class="brand-logo">NETFLIX</a>
            <ul class="nav-menu d-none d-md-flex">
                <li><a href="#" class="active">Inicio</a></li>
                <li><a href="#">Módulos</a></li>
                <li><a href="#">Configuración</a></li>
                <li><a href="#">Mi Lista</a></li>
            </ul>
        </div>
        
        <div class="nav-profile-section">
            <span class="d-none d-sm-inline text-muted small">Hola, <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong></span>
            <div class="profile-avatar" title="<?php echo htmlspecialchars($_SESSION['usuario']); ?>">
                <?php echo $inicial_usuario; ?>
            </div>
            <a href="cerrar_sesion.php" class="btn-logout">Cerrar Sesión</a>
        </div>
    </nav>

    <header class="hero-banner">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-bookmark"></i> Módulo Exclusivo original
            </div>
            <h1 class="hero-title">Acceso Concedido</h1>
            <p class="hero-description">
                ¡Enhorabuena! Has superado con éxito las capas de autenticación y cifrado seguro. Tu sesión como administrador de la plataforma se encuentra completamente activa y protegida contra intrusos.
            </p>
            <div class="hero-buttons">
                <button class="btn btn-play" onclick="alert('Iniciando panel principal...');">
                    <i class="fas fa-play"></i> Comenzar
                </button>
                <button class="btn btn-info-netflix" onclick="alert('Sistema v2.5 - Construido de forma modular con dbconn.php');">
                    <i class="fas fa-info-circle"></i> Más información
                </button>
            </div>
        </div>
    </header>

    <main class="content-wrapper">
        
        <div class="category-row">
            <h2 class="row-title">Continuar gestionando</h2>
            <div class="netflix-row">
                
       <div class="card-netflix" onclick="location.href='cambiar_contra.php'">
    <div class="card-img-placeholder">
        <i class="fas fa-user-shield"></i>
        <h4 class="card-title">Mi Perfil</h4>
        <p class="card-subtitle">Cambiar mi contraseña</p>
    </div>
</div>

                <div class="card-netflix" onclick="location.href='#'">
                    <div class="card-img-placeholder">
                        <i class="fas fa-database"></i>
                        <h4 class="card-title">Base de Datos</h4>
                        <p class="card-subtitle">Tablas del sistema</p>
                    </div>
                </div>

                <div class="card-netflix" onclick="location.href='#'">
                    <div class="card-img-placeholder">
                        <i class="fas fa-history"></i>
                        <h4 class="card-title">Historial de Logs</h4>
                        <p class="card-subtitle">Accesos recientes</p>
                    </div>
                </div>

                <div class="card-netflix" onclick="location.href='#'">
                    <div class="card-img-placeholder">
                        <i class="fas fa-server"></i>
                        <h4 class="card-title">Servidor</h4>
                        <p class="card-subtitle">Estado de XAMPP / Servidor</p>
                    </div>
                </div>

            </div>
        </div>

        <div class="category-row">
            <h2 class="row-title">Herramientas Recomendadas</h2>
            <div class="netflix-row">
                
                <div class="card-netflix" onclick="alert('Módulo de Ajustes en desarrollo.')">
                    <div class="card-img-placeholder" style="background: linear-gradient(45deg, #1f1c2c, #928dab);">
                        <i class="fas fa-cogs" style="color: #fff;"></i>
                        <h4 class="card-title">Ajustes</h4>
                        <p class="card-subtitle">Preferencias globales</p>
                    </div>
                </div>

                <div class="card-netflix" onclick="alert('Abriendo soporte...')">
                    <div class="card-img-placeholder" style="background: linear-gradient(45deg, #2c3e50, #3498db);">
                        <i class="fas fa-envelope-open-text" style="color: #fff;"></i>
                        <h4 class="card-title">Soporte Técnico</h4>
                        <p class="card-subtitle">Enviar ticket</p>
                    </div>
                </div>

                <div class="card-netflix" onclick="alert('Estadísticas cargando...')">
                    <div class="card-img-placeholder" style="background: linear-gradient(45deg, #11998e, #38ef7d);">
                        <i class="fas fa-chart-line" style="color: #fff;"></i>
                        <h4 class="card-title">Estadísticas</h4>
                        <p class="card-subtitle">Métricas de uso</p>
                    </div>
                </div>

            </div>
        </div>

    </main>

    <footer>
        <p>© <?php echo date('Y'); ?> Netflix Style Dashboard. Todos los derechos reservados.</p>
        <p style="font-size: 11px; color: #444;">Desarrollado con arquitectura limpia (dbconn.php) y autenticación segura.</p>
    </footer>

    <script>
        window.onscroll = function() {
            var nav = document.getElementById('mainNav');
            if (window.pageYOffset > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        };
    </script>

</body>
</html>