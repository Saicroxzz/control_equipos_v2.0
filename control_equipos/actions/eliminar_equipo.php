<?php
// actions/eliminar_equipo.php
session_start();

if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

if(isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $id_equipo = $_GET['id'];
        
        // Iniciar transacción para asegurar integridad de datos
        $db->beginTransaction();
        
        // 1. Primero obtener los mantenimientos relacionados
        $query = "SELECT id_mantenimiento FROM mantenimientos WHERE id_equipo = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id_equipo);
        $stmt->execute();
        $mantenimientos = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // 2. Eliminar facturas relacionadas a los mantenimientos
        if(!empty($mantenimientos)) {
            $placeholders = str_repeat('?,', count($mantenimientos) - 1) . '?';
            $query = "DELETE FROM facturas WHERE id_mantenimiento IN ($placeholders)";
            $stmt = $db->prepare($query);
            $stmt->execute($mantenimientos);
        }
        
        // 3. Eliminar mantenimientos del equipo
        $query = "DELETE FROM mantenimientos WHERE id_equipo = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id_equipo);
        $stmt->execute();
        
        // 4. Eliminar imágenes de la base de datos (aunque CASCADE debería hacerlo)
        $query = "DELETE FROM equipos_imagenes WHERE id_equipo = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id_equipo);
        $stmt->execute();
        
        // 5. Eliminar archivos físicos de imágenes
        $upload_dir = '../assets/uploads/equipos/' . $id_equipo . '/';
        if(is_dir($upload_dir)) {
            $files = glob($upload_dir . '*');
            foreach($files as $file) {
                if(is_file($file)) {
                    unlink($file);
                }
            }
            rmdir($upload_dir);
        }
        
        // 6. Finalmente, eliminar el equipo de la base de datos
        $query = "DELETE FROM equipos WHERE id_equipo = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id_equipo);
        $stmt->execute();
        
        // Confirmar transacción
        $db->commit();
        
        $_SESSION['mensaje'] = 'Equipo eliminado exitosamente con todos sus datos relacionados';
        $_SESSION['tipo_mensaje'] = 'success';
        
    } catch(Exception $e) {
        // Revertir cambios en caso de error
        if($db->inTransaction()) {
            $db->rollBack();
        }
        $_SESSION['mensaje'] = 'Error al eliminar equipo: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'danger';
    }
}

header("Location: ../dashboard.php");
exit();
?>