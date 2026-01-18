<?php
// actions/generar_factura.php
session_start();

header('Content-Type: application/json');

if(!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        $equipo_id = $_POST['equipo_id'];
        $descripcion = $_POST['descripcion'];
        $costo = $_POST['costo'];
        $metodo_pago = $_POST['metodo_pago'];
        $fecha_emision = $_POST['fecha_emision'];
        $tecnico_id = $_SESSION['usuario_id'];
        
        // Registrar mantenimiento
        $query = "INSERT INTO mantenimientos (id_equipo, id_tecnico, fecha_mantenimiento, descripcion, costo, estado)
                  VALUES (:id_equipo, :id_tecnico, :fecha, :descripcion, :costo, 'finalizado')";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id_equipo', $equipo_id);
        $stmt->bindParam(':id_tecnico', $tecnico_id);
        $stmt->bindParam(':fecha', $fecha_emision);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':costo', $costo);
        $stmt->execute();
        
        $mantenimiento_id = $db->lastInsertId();
        
        // Generar número de factura
        $numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad($mantenimiento_id, 6, '0', STR_PAD_LEFT);
        
        // Crear factura
        $query = "INSERT INTO facturas (id_mantenimiento, numero_factura, fecha_emision, valor_total, metodo_pago)
                  VALUES (:id_mantenimiento, :numero_factura, :fecha_emision, :valor_total, :metodo_pago)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id_mantenimiento', $mantenimiento_id);
        $stmt->bindParam(':numero_factura', $numero_factura);
        $stmt->bindParam(':fecha_emision', $fecha_emision);
        $stmt->bindParam(':valor_total', $costo);
        $stmt->bindParam(':metodo_pago', $metodo_pago);
        $stmt->execute();
        
        // Actualizar estado del equipo a finalizado
        $query = "UPDATE equipos SET estado = 'inactivo' WHERE id_equipo = :id_equipo";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id_equipo', $equipo_id);
        $stmt->execute();
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'numero_factura' => $numero_factura,
            'id_factura' => $db->lastInsertId()
        ]);
        
    } catch(Exception $e) {
        $db->rollBack();
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>