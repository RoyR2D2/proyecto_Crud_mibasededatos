<?php
require_once("dbConnection.php");

if (isset($_POST['update'])) {
	$id_boda = mysqli_real_escape_string($mysqli, $_POST['id_boda']);
	$id_proveedor = mysqli_real_escape_string($mysqli, $_POST['id_proveedor']);
	$costo_total = mysqli_real_escape_string($mysqli, $_POST['costo_total']);	
	
	if (empty($costo_total)) {
		echo "<font color='red'>El costo total no puede estar vacío.</font><br/>";
	} else {
		$result = mysqli_query($mysqli, "UPDATE contratacion SET `Costo_Total` = '$costo_total' WHERE `ID_Boda` = $id_boda AND `ID_Proveedor` = $id_proveedor");
		
		echo "<p><font color='green'>¡Costo actualizado con éxito!</p>";
		echo "<a href='index.php'>Ver Listado</a>";
	}
}
?>