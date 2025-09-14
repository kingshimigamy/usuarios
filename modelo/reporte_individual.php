<?php
if (!isset($_GET["cedula"]) || empty(trim($_GET["cedula"]))) {
    die("<h2 style='color:red; text-align:center;'>❌ No se especificó ninguna cédula válida.</h2>");
}

$cedula = trim($_GET["cedula"]);

require_once("conex.php");
$con = conectar();

if (!$con) {
    die("<h2 style='color:red; text-align:center;'>❌ Error de conexión a la base de datos.</h2>");
}

// Escapar la cédula para evitar inyección SQL
$cedula_esc = mysqli_real_escape_string($con, $cedula);

$sql = "SELECT * FROM usuario WHERE cedula = '$cedula_esc'";
$res = mysqli_query($con, $sql);

if (!$res) {
    die("<h2 style='color:red; text-align:center;'>❌ Error en la consulta SQL: " . mysqli_error($con) . "</h2>");
}

if ($row = mysqli_fetch_array($res)) {
    $clave = htmlspecialchars($row["clave"]);
    $clave_asteriscos = str_repeat('*', strlen($clave));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Individual</title>
    <link rel="stylesheet" href="style2.css">
    <style>
        .logo-fijo {
            position: fixed;
            top: 15px;
            right: 15px;
            width: 80px;
            height: auto;
            z-index: 1000;
        }
    </style>
</head>
<body>

<img src="LOGO.png" alt="Logo" class="logo-fijo">

<div class="contenedor-central">

    <div class="fondo-contraste">
        <table>
            <tr><th colspan="2" style="text-align:center;">REPORTE INDIVIDUAL DE USUARIO</th></tr>
            <tr>
                <td style="text-align:center;"><strong>Cédula:</strong></td>
                <td style="text-align:center;"><?php echo mb_convert_case(mb_convert_encoding($row["cedula"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
            </tr>
            <tr>
                <td style="text-align:center;"><strong>Nombre:</strong></td>
                <td style="text-align:center;"><?php echo mb_convert_case(mb_convert_encoding($row["nombrecompleto"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
            </tr>
            <tr>
                <td style="text-align:center;"><strong>Login:</strong></td>
                <td style="text-align:center;"><?php echo htmlspecialchars($row["login"]); ?></td>
            </tr>
            <tr>
                <td style="text-align:center;"><strong>Clave:</strong></td>
                <td style="text-align:center;">
                    <span class="clave-mostrada"><?php echo $clave_asteriscos; ?></span>
                    <span class="clave-real" style="display:none;"><?php echo htmlspecialchars($clave); ?></span>
                    <span class="toggle-password" onclick="togglePassword(this)" style="cursor:pointer; font-size:16px;">👁</span>
                </td>
            </tr>
            <tr>
                <td style="text-align:center;"><strong>Nivel:</strong></td>
                <td style="text-align:center;"><?php echo mb_convert_case(mb_convert_encoding($row["nivel"], 'ISO-8859-1'), MB_CASE_TITLE, 'ISO-8859-1'); ?></td>
            </tr>
        </table>
    </div>

    <div class="volver-contenedor" style="text-align:center; margin-top: 15px;">
        <a href='listar.php' class='boton-cerrar'>Volver al Listado</a>
        <a href='generar_pdf_individual.php?cedula=<?php echo urlencode($cedula); ?>' class='boton-cerrar'>Descargar PDF</a>
    </div>

</div>

<script>
function togglePassword(el) {
    const td = el.closest('td');
    const mostrada = td.querySelector('.clave-mostrada');
    const real = td.querySelector('.clave-real');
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

<?php
} else {
    echo "<h2 style='color:red; text-align:center;'>❌ No se encontró el usuario con cédula: " . htmlspecialchars($cedula) . "</h2>";
}
?>