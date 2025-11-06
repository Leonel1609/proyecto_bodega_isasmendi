<!-- Quiero que al iniciar sesión, se verifique si el usuario y la contraseña son correctos. -->
<?php
session_start();
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $contrasena = mysqli_real_escape_string($conexion, $_POST['contrasena']);

    $query = "SELECT * FROM usuarios WHERE nombre_usuario ='$usuario' AND password_usuario ='$contrasena'";
    $resultado = mysqli_query($conexion, $query);

    if (mysqli_num_rows($resultado) == 1) {
        $_SESSION['usuario'] = $usuario;
        header("Location: inicio.php");
        exit();
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
}
?>