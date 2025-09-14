<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Eliminar Usuario</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body class="eliminar-body">

<div class="eliminar-contenedor">
    <?php
    if (isset($_GET["cedula"])) {
        $cedula = $_GET["cedula"];

        require_once("conex.php");
        $con = conectar();

        if (!$con) {
            echo "<div class='eliminar-mensaje-error'>❌ Error al conectar con la base de datos.</div>";
        } else {
            $sql = "DELETE FROM usuario WHERE cedula = '$cedula'";
            if ($con->query($sql) === TRUE) {
                echo "<div class='eliminar-mensaje-exito'>✅ Usuario con cédula $cedula eliminado correctamente.</div>";
            } else {
                echo "<div class='eliminar-mensaje-error'>❌ Error al eliminar: " . $con->error . "</div>";
                echo "<div class='eliminar-detalle-sql'>Consulta SQL: $sql</div>";
            }
            desconectar($con);
        }
    } else {
        echo "<div class='eliminar-mensaje-error'>❌ No se recibió ninguna cédula para eliminar.</div>";
    }
    ?>

    <div class="volver-contenedor">
        <a href='listar.php' class='boton-cerrar'>Regresar</a>
    </div>
</div>

</body>
</html>