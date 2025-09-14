<?php
	//Esto solo lo inclui para mostrar los errores y saber que pasaba
    error_reporting(E_ALL);
	//
	require_once('configurar.php');
	//
    function conectar()
	{
		$conexion = mysqli_connect(servidor, usuario, pass) or die ("No se ha podido conectar al servidor de Base de datos");	
		$db = mysqli_select_db($conexion, based) or die ( "Upps! Pues va a ser que no se ha podido conectar a la base de datos" );
		//mysql_query("set names 'UTF8'");
		return $conexion;
	}
	//
	function desconectar($c){
	 	mysqli_close($c);
	}
?>