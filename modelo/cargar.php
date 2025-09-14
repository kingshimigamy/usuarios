<?php
	error_reporting(0);
	$nombre = $_POST["nombre"];
	$cedula = $_POST["cedula"];
	$login = $_POST["login"];
	$clave = $_POST["clave"];
	$nivel = $_POST["nivel"];

	require("conex.php");
	$con = conectar();

	$sql = "INSERT INTO usuario (cedula, nombrecompleto, login, clave, nivel) VALUES ($cedula,'$nombre','$login','$clave','$nivel')";
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Resultado</title>
	<link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body class="cargar-body">

	<div class="cargar-contenedor">
		<?php
			if ($rs = mysqli_query($con, $sql)) {
				echo "<div class='cargar-mensaje-exito'>Registro cargado con Éxito</div>";
			} else {
				echo "<div class='cargar-mensaje-error'>Datos no cargados</div>";
			}
		?>
		<div class="volver-contenedor">
			<a href='listar.php' class='boton-cerrar'>Volver al listado</a>
		</div>
	</div>

</body>
</html>