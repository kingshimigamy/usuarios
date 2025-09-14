<?php
session_start();
require_once("modelo/conex.php"); // Conexión a la BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["uname"]);
    $clave = trim($_POST["pass"]);

    $con = conectar();

    $sql = "SELECT * FROM usuario WHERE login = '$usuario' AND clave = '$clave'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) === 1) {
        $_SESSION["usuario"] = $usuario;
        header("Location: index.php"); // → Si entra bien, va al menú
        exit();
    } else {
        echo "<script>alert('⚠️ Usuario o clave incorrectos'); window.location.href='index.html';</script>";
        exit();
    }
}
?>