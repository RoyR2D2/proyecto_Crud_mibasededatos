<html>
<head><title>Añadir Contratación</title></head>
<body>
	<h2>Añadir Contratación</h2>
	<p><a href="index.php">Volver al inicio</a></p>

	<form action="addAction.php" method="post" name="add">
		<table width="25%" border="0">
			<tr> 
				<td>ID Boda</td>
				<td><input type="number" name="id_boda" required></td>
			</tr>
			<tr> 
				<td>ID Proveedor</td>
				<td><input type="number" name="id_proveedor" required></td>
			</tr>
			<tr> 
				<td>Costo Total (€)</td>
				<td><input type="number" step="0.01" name="costo_total" required></td>
			</tr>
			<tr> 
				<td></td>
				<td><input type="submit" name="submit" value="Añadir"></td>
			</tr>
		</table>
	</form>
</body>
</html>
