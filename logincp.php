<?php
// ==========================================================
// LÓGICA PHP (Debe ir ANTES de cualquier HTML o include)
// ==========================================================
include("sesion.php");
include("recoge.php");

$user = recoge("user");
$password = recoge("password");
$value = recoge("valor");

$userLogin = "admin";
$passwordLogin = "P4ssw0rd";

// 1. Lógica de Login
// Nota: Si $value tiene datos (logout), nos saltamos la comprobación de login vacía
if (empty($value)) {
    if($user == "" || $password == "" || $user != $userLogin || $password != $passwordLogin){
        $_SESSION["conectado"] = false;  
        header("Location:loginconf.php");
        exit(); // Importante detener el script tras redirección
    } else {
        $_SESSION["conectado"] = true;  
        header("Location:index.php");
        exit();
    }
}

// 2. Lógica de Logout (Cerrar sesión)
if($value == "Si" || $value == "Yes"){ // Aceptamos "Si" o "Yes" por compatibilidad
    session_destroy();
    // Aquí NO redirigimos inmediatamente para poder mostrar el mensaje de despedida abajo
} elseif($value == "No"){
    $_SESSION["conectado"] = true;  
    header("Location:index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesión Cerrada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
        }
    </style>
</head>
<body>

    <?php // include("./header.html"); ?>

    <div class="card text-center shadow p-4" style="max-width: 400px; width: 100%;">
        <div class="card-body">
            <h3 class="text-success mb-3">¡Hasta pronto!</h3>
            <p class="mb-4">Has cerrado sesión correctamente.</p>
            <a href="loginconf.php" class="btn btn-primary w-100">Volver al Login</a>
        </div>
    </div>

    <?php // include("./footer.html"); ?>

</body>
</html>