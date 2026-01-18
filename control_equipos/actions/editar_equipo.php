<?php
// actions/editar_equipo.php
session_start();

if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Obtener datos del equipo
if(isset($_GET['id'])) {
    $id_equipo = $_GET['id'];
    
    $query = "SELECT e.*, u.nombre, u.apellido, u.correo, u.telefono
              FROM equipos e
              LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario
              WHERE e.id_equipo = :id";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id_equipo);
    $stmt->execute();
    $equipo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$equipo) {
        header("Location: ../dashboard.php");
        exit();
    }
}

// Procesar actualización
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $db->beginTransaction();
        
        $id_equipo = $_POST['id_equipo'];
        $codigo_interno = $_POST['codigo_interno'];
        $marca = $_POST['marca'];
        $modelo = $_POST['modelo'];
        $fecha_ingreso = $_POST['fecha_ingreso'];
        $estado = $_POST['estado'];
        $observaciones = $_POST['observaciones'];
        
        $query = "UPDATE equipos SET 
                  codigo_interno = :codigo_interno,
                  marca = :marca,
                  modelo = :modelo,
                  fecha_ingreso = :fecha_ingreso,
                  estado = :estado,
                  observaciones = :observaciones
                  WHERE id_equipo = :id_equipo";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id_equipo', $id_equipo);
        $stmt->bindParam(':codigo_interno', $codigo_interno);
        $stmt->bindParam(':marca', $marca);
        $stmt->bindParam(':modelo', $modelo);
        $stmt->bindParam(':fecha_ingreso', $fecha_ingreso);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':observaciones', $observaciones);
        $stmt->execute();
        
        $db->commit();
        
        $_SESSION['mensaje'] = 'Equipo actualizado exitosamente';
        $_SESSION['tipo_mensaje'] = 'success';
        
    } catch(Exception $e) {
        $db->rollBack();
        $_SESSION['mensaje'] = 'Error al actualizar equipo: ' . $e->getMessage();
        $_SESSION['tipo_mensaje'] = 'danger';
    }
    
    header("Location: ../dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Equipo - Sistema de Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 0;
        }
        .edit-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 40px;
        }
        .header-custom {
            text-align: center;
            margin-bottom: 30px;
            color: #1e3c72;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #4a90e2 0%, #2a5298 100%);
            border: none;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <div class="header-custom">
            <h2><i class="fas fa-edit me-2"></i>Editar Equipo</h2>
            <p class="text-muted">Actualice la información del equipo</p>
        </div>
        
        <form method="POST" action="">
            <input type="hidden" name="id_equipo" value="<?php echo $equipo['id_equipo']; ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Código Interno</label>
                    <input type="text" class="form-control" name="codigo_interno" 
                           value="<?php echo htmlspecialchars($equipo['codigo_interno']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" class="form-control" name="marca" 
                           value="<?php echo htmlspecialchars($equipo['marca']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Modelo</label>
                    <input type="text" class="form-control" name="modelo" 
                           value="<?php echo htmlspecialchars($equipo['modelo']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de Ingreso</label>
                    <input type="date" class="form-control" name="fecha_ingreso" 
                           value="<?php echo $equipo['fecha_ingreso']; ?>" 
                           max="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select class="form-control" name="estado" required>
                        <option value="activo" <?php echo $equipo['estado'] == 'activo' ? 'selected' : ''; ?>>Activo</option>
                        <option value="en_mantenimiento" <?php echo $equipo['estado'] == 'en_mantenimiento' ? 'selected' : ''; ?>>En Mantenimiento</option>
                        <option value="inactivo" <?php echo $equipo['estado'] == 'inactivo' ? 'selected' : ''; ?>>Finalizado</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Observaciones</label>
                    <textarea class="form-control" name="observaciones" rows="4"><?php echo htmlspecialchars($equipo['observaciones']); ?></textarea>
                </div>
            </div>
            
            <div class="d-flex gap-2 justify-content-end">
                <a href="../dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-times me-2"></i>Cancelar
                </a>
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-save me-2"></i>Guardar Cambios
                </button>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>