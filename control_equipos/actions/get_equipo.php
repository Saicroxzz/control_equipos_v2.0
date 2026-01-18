<?php
// actions/get_equipo.php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['usuario_id'])) {
    echo json_encode(['error' => 'No autorizado']);
    exit();
}

require_once '../config/database.php';

if(isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $id = $_GET['id'];
    
    try {
        $query = "SELECT e.*, u.nombre, u.apellido, u.correo, u.telefono, u.id_usuario as cedula_cliente
                  FROM equipos e
                  LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario
                  WHERE e.id_equipo = :id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $equipo = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($equipo);
        } else {
            echo json_encode(['error' => 'Equipo no encontrado']);
        }
    } catch(Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'ID no proporcionado']);
}
?>
