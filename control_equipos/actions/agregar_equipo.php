<?php
// actions/agregar_equipo.php
session_start();

if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Insertar o actualizar usuario
        $cedula = $_POST['cedula_cliente'];
        $nombre_cliente = $_POST['nombre_cliente'];
        $apellido_cliente = $_POST['apellido_cliente'];
        $telefono = $_POST['telefono_cliente'];
        $correo = $_POST['correo_cliente'];
        
        $query = "INSERT INTO usuarios (id_usuario, nombre, apellido, correo, telefono) 
                  VALUES (:cedula, :nombre, :apellido, :correo, :telefono)
                  ON DUPLICATE KEY UPDATE 
                  nombre = :nombre, apellido = :apellido, telefono = :telefono";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':cedula', $cedula);
        $stmt->bindParam(':nombre', $nombre_cliente);
        $stmt->bindParam(':apellido', $apellido_cliente);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->execute();
        
        // Insertar equipo
        $codigo_interno = $_POST['codigo_interno'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $fecha_ingreso = $_POST['fecha_ingreso'];
        $estado = $_POST['estado'];
        $observaciones = $_POST['observaciones'];
        
        $query = "INSERT INTO equipos (id_usuario, codigo_interno, marca, modelo, fecha_ingreso, estado, observaciones)
                  VALUES (:id_usuario, :codigo_interno, :marca, :modelo, :fecha_ingreso, :estado, :observaciones)";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id_usuario', $cedula);
        $stmt->bindParam(':codigo_interno', $codigo_interno);
        $stmt->bindParam(':marca', $marca);
        $stmt->bindParam(':modelo', $modelo);
        $stmt->bindParam(':fecha_ingreso', $fecha_ingreso);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':observaciones', $observaciones);
        $stmt->execute();
        
        $equipo_id = $db->lastInsertId();
        
        // Procesar imágenes
        if(isset($_FILES['fotos']) && $_FILES['fotos']['error'][0] != UPLOAD_ERR_NO_FILE) {
            $upload_dir = '../assets/uploads/equipos/' . $equipo_id . '/';
            
            if(!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            $max_files = 5;
            
            for($i = 0; $i < min(count($_FILES['fotos']['name']), $max_files); $i++) {
                if($_FILES['fotos']['error'][$i] == UPLOAD_ERR_OK) {
                    $file_type = $_FILES['fotos']['type'][$i];
                    
                    if(in_array($file_type, $allowed_types)) {
                        $extension = pathinfo($_FILES['fotos']['name'][$i], PATHINFO_EXTENSION);
                        $filename = 'foto_' . ($i + 1) . '_' . time() . '.' . $extension;
                        $filepath = $upload_dir . $filename;
                        
                        move_uploaded_file($_FILES['fotos']['tmp_name'][$i], $filepath);
                        
                        // Guardar referencia en tabla de imágenes (si existe)
                        // Por ahora las imágenes se guardan en el sistema de archivos
                    }
                }
            }
        }
        
        $db->commit();
        
        $_SESSION['mensaje'] = 'Equipo agregado exitosamente';
        $_SESSION['tipo_mensaje'] = 'success';
        
    } catch(Exception $e) {
        $db->rollBack();
        $_SESSION['mensaje'] = 'Error al agregar equipo: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'danger';
    }
    
    header("Location: ../dashboard.php");
    exit();
}
?>