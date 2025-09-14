<?php
require_once("conex.php");
$con = conectar();
$res = mysqli_query($con, "SELECT * FROM usuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte General</title>
    <link rel="stylesheet" href="style2.css">
    <style>
        .toggle-password {
            cursor: pointer;
            font-size: 14px;
            color: #ccc;
            margin-left: 5px;
        }
    </style>
</head>
<body>

<div class="logo-superior">
    <img src="LOGO.png" alt="Logo" class="logo-mini">
</div>

<div class="listar-contenedor">
    <table border="1">
        <tr>
            <th>#</th><th>Cédula</th><th>Nombre</th><th>Login</th><th>Clave</th><th>Nivel</th>
        </tr>
        <?php $i = 1;
        while ($fila = mysqli_fetch_array($res)) {
            $clave = htmlspecialchars($fila["clave"]);
            $clave_asteriscos = str_repeat('*', strlen($clave));
        ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo mb_convert_case(mb_convert_encoding($fila["cedula"],'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
                <td><?php echo mb_convert_case(mb_convert_encoding($fila["nombrecompleto"],'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
                <td><?php echo $fila["login"]; ?></td>
                <td>
                    <span class="clave-mostrada"><?php echo $clave_asteriscos; ?></span>
                    <span class="clave-real" style="display:none;"><?php echo $clave; ?></span>
                    <span class="toggle-password" onclick="togglePassword(this)">👁</span>
                </td>
                <td><?php echo mb_convert_case(mb_convert_encoding($fila["nivel"],'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

<div class="volver-contenedor">
    <a href='listar.php' class='boton-cerrar'>Volver al Listado</a>
    <a href='generar_pdf_general.php' class='boton-cerrar'>Descargar PDF</a>
</div>

<script>
function togglePassword(el) {
    const row = el.closest('td');
    const mostrada = row.querySelector('.clave-mostrada');
    const real = row.querySelector('.clave-real');
    if (real.style.display === 'none') {
        real.style.display = 'inline';
        mostrada.style.display = 'none';
    } else {
        real.style.display = 'none';
        mostrada.style.display = 'inline';
    }
}
</script>

</body>
</html>
