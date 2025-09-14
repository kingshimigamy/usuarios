<?php
require_once('conex.php');
$contreg = 1;
$con = conectar();
$res = mysqli_query($con, "SELECT * FROM usuario");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Listado Usuarios</title>
  <link rel="stylesheet" href="style2.css" />
</head>
<body>

<div class="listar-contenedor">
  <table border="1">
    <tr>
      <th>Id</th>
      <th>Cédula</th>
      <th>Nombre Completo</th>
      <th>Login</th>
      <th>Nivel de usuario</th>
      <th colspan="3">Edición</th>
    </tr>
    <?php while ($fila = mysqli_fetch_array($res)) { ?>
      <tr>
        <td><?php echo($contreg); ?></td>
        <td><?php echo($fila[1]); ?></td>
       <td><?php echo ($fila[2]); ?></td>
        <td><?php echo($fila[3]); ?></td>
        <td><?php echo ($fila[5]); ?></td>
        <td>
          <a href='eliminar.php?cedula=<?php echo ($fila[1]) ?>'>
            <input type='button' name='eliminar' value='Eliminar' />
          </a>
        </td>
        <td>
          <a href='formulario.php?ci=<?php echo ($fila[1]) ?>&op=m'>
            <input type='button' name='modificar' value='Modificar' />
          </a>
        </td>
        <td>
          <a href='reporte_individual.php?cedula=<?php echo utf8_encode($fila[1]) ?>'>
            <input type='button' name='reporte_ind' value='Reporte' />
          </a>
        </td>
      </tr>
    <?php $contreg++; } ?>
  </table>
</div>

<br />

<div class="volver-contenedor">
  <a href='../index.php'>
    <input type='button' name='inicio' value='Menú Principal' class="boton-volver" />
  </a>
  <a href='reporte_general.php'>
    <input type='button' name='reporte_general' value='Reporte General' class="boton-volver" />
  </a>
</div>

<?php desconectar($con); ?>

</body>
</html>