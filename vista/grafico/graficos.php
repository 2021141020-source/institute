<?php
// =============================================
// CONFIGURACIÓN INICIAL Y RESPUESTA JSON
// =============================================
header('Content-type: application/json');
include_once 'conexion.php'; // Aquí cargas el archivo donde está la clase de conexión

$objeto = new Conexion();// Este objeto permite acceder al método Conectar().
$conexion = $objeto->Conectar();

// =============================================
// ARRAY PARA GUARDAR LOS RESULTADOS
// =============================================
$result = array();

// CONSULTA SQL PARA OBTENER STOCK DE PRODUCTOS
$consulta = "SELECT nom_prod, sum(stock) FROM productos GROUP BY nom_prod ORDER BY sum(stock) DESC";
$resultado = $conexion->prepare($consulta);
$resultado->execute();
// RECORRER LOS RESULTADOS Y GUARDARLOS EN EL ARRAY
while ($fila = $resultado->fetch(PDO::FETCH_ASSOC)){
    array_push($result, array($fila["nom_prod"], $fila["sum(stock)"] ));
}

print json_encode($result, JSON_NUMERIC_CHECK);
$conexion=null;