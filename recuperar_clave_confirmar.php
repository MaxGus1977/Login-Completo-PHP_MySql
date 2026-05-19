<?php 
session_start();

if (isset($_GET['e']) && isset($_GET['t'])) {
    
// Incluimos el archivo de conexión externo que acabamos de crear
    require_once 'dbconn.php';

   // SEGURIDAD: Sanitizamos los parámetros GET para evitar Inyecciones SQL
    $email = mysqli_real_escape_string($conex, $_GET['e']);
    $token = mysqli_real_escape_string($conex, $_GET['t']);

    // Buscar la solicitud correspondiente
    $c = "SELECT CLAVE_NUEVA FROM recuperar WHERE EMAIL='$email' AND TOKEN='$token' LIMIT 1 ";
    $f = mysqli_query($conex, $c);
    $a = mysqli_fetch_assoc($f);

    if (!$a) {
        echo "<div style='font-family:Arial; color:red; padding:20px;'>❌ La solicitud de recuperación no es válida o ya caducó.</div>";
        mysqli_close($conex);
        die();
    }

    // Obtener la clave temporal guardada en la tabla temporal
    $clave = $a['CLAVE_NUEVA'];
    
    // Encriptar la contraseña de forma segura
    $clave_ = password_hash($clave, PASSWORD_DEFAULT, array("cost" => 10));
    
    // Actualizar la tabla principal de usuarios con la nueva contraseña encriptada
    $c2 = "UPDATE registronuevo SET pass='$clave_' WHERE email='$email' LIMIT 1";
    mysqli_query($conex, $c2);

    // Consumir el token (Borrar la solicitud para que no pueda volver a usarse)
    $c3 = "DELETE FROM recuperar WHERE EMAIL='$email' LIMIT 1";
    mysqli_query($conex, $c3);

    mysqli_close($conex);

    // Éxito total
    echo "
    <div style='font-family:Arial; text-align:center; padding:40px;'>
        <h2 style='color:green;'>✅ Contraseña Actualizada</h2>
        <p>Tu contraseña temporal ha sido activada con éxito.</p>
        <p>Ya puedes iniciar sesión en la plataforma usando la contraseña numérica provista en el email.</p>
        <br>
        <a href='index.php' style='background:#ff6600; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Ir al Login</a>
    </div>";

} else {
    echo "Parámetros insuficientes para la confirmación.";
}
?>