<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualizar Usuario</title>
    <link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body class="actualizar-body">

<div class="actualizar-contenedor">
    <?php
    // CAPTURAMOS LOS DATOS
    $nombre = $_POST["nombre"];
    $cedula_nueva = $_POST["cedula"];
    $cedula_original = $_POST["cedula_original"];
    $login = $_POST["login"];
    $clave = $_POST["clave"];
    $nivel = $_POST["nivel"];

    // CONECTAMOS
    require_once("conex.php");
    $con = conectar();

    if (!$con) {
        echo "<div class='actualizar-mensaje-error'>❌ Error al conectar con la base de datos.</div>";
    } else {
        // SQL
        $sql = "UPDATE usuario SET 
                    cedula = '$cedula_nueva',
                    nombrecompleto = '$nombre',
                    login = '$login',
                    clave = '$clave',
                    nivel = '$nivel'
                WHERE cedula = '$cedula_original'";

        // RESULTADO
        if ($con->query($sql) === TRUE) {
            echo "<div class='actualizar-mensaje-exito'>✅ Registro actualizado correctamente</div>";
        } else {
            echo "<div class='actualizar-mensaje-error'>❌ Error al actualizar: " . $con->error . "</div>";
            echo "<div class='actualizar-detalle-sql'>Consulta SQL: $sql</div>";
        }

        desconectar($con);
    }
    ?>

    <div class="volver-contenedor">
        <a href='listar.php' class='boton-cerrar'>Volver al listado</a>
    </div>
</div>

</body>
</html>