<?php
require_once("dbConnection.php");

$id_boda = $_GET['id_boda'];
$id_proveedor = $_GET['id_proveedor'];

$result = mysqli_query($mysqli, "SELECT * FROM contratacion WHERE ID_Boda = $id_boda AND ID_Proveedor = $id_proveedor");
$resultData = mysqli_fetch_assoc($result);

$costo_total = $resultData['Costo_Total'];
?>
<html>
<head><title>Editar Contratación</title></head>
<body>
    <h2>Editar Costo de Contratación</h2>
    <p><a href="index.php">Volver al inicio</a></p>
	
	<form name="edit" method="post" action="editAction.php">
		<table border="0">
			<tr> 
				<td>ID Boda</td>
				<td><input type="text" name="id_boda" value="<?php echo $id_boda; ?>" readonly></td>
			</tr>
			<tr> 
				<td>ID Proveedor</td>
				<td><input type="text" name="id_proveedor" value="<?php echo $id_proveedor; ?>" readonly></td>
			</tr>
			<tr> 
				<td>Costo Total (€)</td>
				<td><input type="number" step="0.01" name="costo_total" value="<?php echo $costo_total; ?>"></td>
			</tr>
			<tr>
				<td></td>
				<td><input type="submit" name="update" value="Actualizar"></td>
			</tr>
		</table>
	</form>
</body>
</html>
