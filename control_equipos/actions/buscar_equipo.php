<?php
// actions/buscar_equipo.php
session_start();

if(!isset($_SESSION['usuario_id'])) {
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$busqueda = isset($_GET['q']) ? $_GET['q'] : '';

$query = "SELECT e.id_equipo, e.codigo_interno, e.marca, e.modelo, e.estado,
          CONCAT(u.nombre, ' ', u.apellido) as cliente
          FROM equipos e
          LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario
          WHERE e.codigo_interno LIKE :busqueda 
          OR e.id_usuario LIKE :busqueda
          OR CONCAT(u.nombre, ' ', u.apellido) LIKE :busqueda
          LIMIT 10";

$stmt = $db->prepare($query);
$busqueda_param = "%{$busqueda}%";
$stmt->bindParam(':busqueda', $busqueda_param);
$stmt->execute();

$equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($equipos);
?>