<?php
// actions/historial_facturas.php
session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['usuario_id'])) {
    echo json_encode([]);
    exit();
}

require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT f.id_factura, f.numero_factura, f.fecha_emision, f.valor_total, f.metodo_pago,
          CONCAT(e.marca, ' ', e.modelo) as equipo,
          CONCAT(u.nombre, ' ', u.apellido) as cliente
          FROM facturas f
          INNER JOIN mantenimientos m ON f.id_mantenimiento = m.id_mantenimiento
          INNER JOIN equipos e ON m.id_equipo = e.id_equipo
          INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
          ORDER BY f.fecha_emision DESC
          LIMIT 50";

$stmt = $db->prepare($query);
$stmt->execute();

$facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($facturas);
?>