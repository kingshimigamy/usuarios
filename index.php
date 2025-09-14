<?php 

session_start();

// Solo puede entrar si está logueado
if (!isset($_SESSION["usuario"])) {
    header("Location: index.html");
    exit();
}
?>
<link rel="stylesheet" href="style.css">
<?php
echo "<h2>Menú de Opciones</h2>";
echo "<ul>";
echo "<b><a href='modelo/formulario.php'>Cargar</a></b>";
echo "<ul>";
echo "<b><a href='modelo/listar.php'>Listar</a></b>";
echo "</ul>";
echo "<a href='index.html' class='boton-cerrar'>Cerrar Sesión</a>";
?>