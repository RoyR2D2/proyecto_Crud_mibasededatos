<?php
require_once("dbConnection.php");

// Esta es la consulta CLAVE que une las 3 tablas (Contratacion, Boda y Proveedor)
$query = "SELECT c.ID_Boda, b.Fecha_Boda, c.ID_Proveedor, p.Nombre_Discal, c.Costo_Total 
          FROM contratacion c
          JOIN boda b ON c.ID_Boda = b.ID_Boda
          JOIN proveedor p ON c.ID_Proveedor = p.ID_Proveedor
          ORDER BY c.ID_Boda DESC";

$result = mysqli_query($mysqli, $query);
?>

<html>
<head>	
	<title>Listado de Contrataciones</title>
</head>
<body>
	<h2>Listado de Contrataciones (Boda - Proveedor)</h2>
	<p><a href="add.php">Añadir Nueva Contratación</a></p>
	<table width='80%' border=1>
		<tr bgcolor='#DDDDDD'>
			<td><strong>ID Boda</strong></td>
			<td><strong>Fecha Boda</strong></td>
			<td><strong>ID Proveedor</strong></td>
			<td><strong>Nombre Proveedor</strong></td>
			<td><strong>Costo Total (€)</strong></td>
			<td><strong>Acciones</strong></td>
		</tr>
		<?php
		while ($res = mysqli_fetch_assoc($result)) {
			echo "<tr>";
			echo "<td>".$res['ID_Boda']."</td>";
			echo "<td>".$res['Fecha_Boda']."</td>";
			echo "<td>".$res['ID_Proveedor']."</td>";
			echo "<td>".$res['Nombre_Discal']."</td>";
			echo "<td>".$res['Costo_Total']."</td>";	
			// Pasamos los DOS IDs por la URL porque es una clave primaria compuesta
			echo "<td>
            <a href=\"edit.php?id_boda=".$res['ID_Boda']."&id_proveedor=".$res['ID_Proveedor']."\">Editar</a> | 
			<a href=\"delete.php?id_boda=".$res['ID_Boda']."&id_proveedor=".$res['ID_Proveedor']."\" onClick=\"return confirm('¿Seguro que quieres borrar esta contratación?')\">Borrar</a>
            </td>";
		}
		?>
	</table>
</body>
</html>
