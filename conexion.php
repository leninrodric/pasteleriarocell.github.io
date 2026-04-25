<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
	$host="localhost";
	$user="root";
	$pass="";
	$bd="pedido";

	$con=new mysqli($host, $user, $pass, $bd);

	if($con->connect_error){
		echo "error de coneccion";
	}else{
		echo "coneccion exitosa";
	}
	?>
</body>
</html>