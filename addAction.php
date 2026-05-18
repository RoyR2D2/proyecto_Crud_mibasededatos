<html>
<head><title>Añadir Contratación</title></head>
<body>
<?php
require_once("dbConnection.php");

if (isset($_POST['submit'])) {
	$id_boda = mysqli_real_escape_string($mysqli, $_POST['id_boda']);
	$id_proveedor = mysqli_real_escape_string($mysqli, $_POST['id_proveedor']);
	$costo_total = mysqli_real_escape_string($mysqli, $_POST['costo_total']);
		
	if (empty($id_boda) || empty($id_proveedor) || empty($costo_total)) {
		echo "<font color='red'>Por favor, rellena todos los campos.</font><br/>";
		echo "<br/><a href='javascript:self.history.back();'>Volver</a>";
	} else { 
		// Insertar en la BD
		$result = mysqli_query($mysqli, "INSERT INTO contratacion (`ID_Boda`, `ID_Proveedor`, `Costo_Total`) VALUES ('$id_boda', '$id_proveedor', '$costo_total')");
		
		echo "<p><font color='green'>¡Contratación añadida con éxito!</p>";
		echo "<a href='index.php'>Ver Listado</a>";
	}
}
?>
</body>
</html>
