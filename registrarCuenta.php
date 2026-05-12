<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>registro</title>
</head>

<body>
	<?PHP
	$name = $_REQUEST['name'];
	$user = $_REQUEST['user'];
	$pass = $_REQUEST['pass'];
	
	$link = mysqli_connect("localhost", "root", "");
	mysqli_select_db($link, "inventario");
	mysqli_query($link, "INSERT INTO clientes (nombre, usuario, password, tipo) VALUES ('$name', '$user', '$pass', '1')");
	header("Location: indexUsuario.php");
	?>
</body>
</html>
