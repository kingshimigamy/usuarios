<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<?php
    error_reporting(0);
    if (is_null($_GET["ci"])) {
        echo '<div class="mensaje-cargando">Cargando un nuevo registro<span class="puntos"></span></div>';
    } else {
        include_once("conex.php");
        $con = conectar();
        $ci = $_GET["ci"];
        $sql = "SELECT * FROM usuario WHERE cedula='$ci'";
        $res = mysqli_query($con, $sql);
        $row = mysqli_fetch_array($res);

        $cedula = $row["cedula"];
        $nombre = $row["nombrecompleto"];
        $login = $row["login"];
        $clave = $row["clave"];
        $nivel = $row["nivel"];
    }
?>
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="vs_targetSchema" content="http://schemas.microsoft.com/intellisense/ie5">

<!-- Se cambia style.css por style2.css -->
<link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body>

<?php if ($_GET["op"] != "m") { ?>
    <form action="cargar.php" method="post">
<?php } elseif ($_GET["op"] == "m") { ?>
    <form action="actualizar.php" method="post">
<?php } ?>

<div class="contenedor-externo">
    <div class="fondo-contraste">
        <table border="1">
            <tr>
                <th colspan="2" align="center">Datos del Usuario</th>
            </tr>
            <tr>
                <th>Dato</th>
                <th>Valor</th>
            </tr>
            <tr>
                <td align="right">Nombre:</td>
                <td><input type="text" size="30" id="nombre" name="nombre" value="<?php echo $nombre ?>" /></td>
            </tr>
            <tr>
                <td align="right">Cedula:</td>
                <td>
                    <input type="text" size="20" id="cedula" name="cedula" maxlength="8" value="<?php echo $cedula ?>" />
                    <?php if ($_GET["op"] == "m") { ?>
                    <input type="hidden" name="cedula_original" value="<?php echo $cedula; ?>" />
                    <?php } ?>
                </td>
            </tr>
            <tr>
                <td align="right">Login:</td>
                <td><input type="text" size="20" id="login" name="login" maxlength="20" value="<?php echo $login ?>" /></td>
            </tr>
            <tr>
                <td align="right">Clave:</td>
                <td><input type="password" size="20" id="clave" name="clave" maxlength="20" value="<?php echo $clave ?>" /></td>
            </tr>
            <tr>
                <td align="right">Nivel:</td>
                <td>
                    <select id="nivel" name="nivel">
                        <option value="" selected>Seleccione...</option>
                        <option value="usuario">usuario</option>
                        <option value="administrador">administrador</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type='submit' value='Enviar' />
                    <input type="reset" value="Cancelar" />
                </td>
            </tr>
        </table>
    </div>
</div>

</form>

<!-- Botón Volver -->
<div class="volver-contenedor">
    <a href='../index.php' class='boton-cerrar'>Volver</a>
</div>

</body>
</html>