<?php
require_once("dbConnection.php");

$id_boda = $_GET['id_boda'];
$id_proveedor = $_GET['id_proveedor'];

$result = mysqli_query($mysqli, "DELETE FROM contratacion WHERE ID_Boda = $id_boda AND ID_Proveedor = $id_proveedor");

header("Location:index.php");
?>
