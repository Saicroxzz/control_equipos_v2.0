<?php
// dashboard.php
session_start();

if(!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Obtener estadísticas
$query = "SELECT 
    COUNT(CASE WHEN estado = 'activo' THEN 1 END) as activos,
    COUNT(CASE WHEN estado = 'en_mantenimiento' THEN 1 END) as en_mantenimiento,
    COUNT(CASE WHEN estado = 'inactivo' THEN 1 END) as finalizados
    FROM equipos";
$stmt = $db->prepare($query);
$stmt->execute();
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener equipos según filtro
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';
$query = "SELECT e.*, u.nombre as usuario_nombre, u.apellido as usuario_apellido, u.telefono
          FROM equipos e
          LEFT JOIN usuarios u ON e.id_usuario = u.id_usuario";

if($filtro == 'activo' || $filtro == 'en_mantenimiento' || $filtro == 'inactivo') {
    $query .= " WHERE e.estado = :filtro";
}

$query .= " ORDER BY e.fecha_ingreso DESC";

$stmt = $db->prepare($query);
if($filtro == 'activo' || $filtro == 'en_mantenimiento' || $filtro == 'inactivo') {
    $stmt->bindParam(':filtro', $filtro);
}
$stmt->execute();
$equipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Mantenimiento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Mobile Nav Toggle -->
    <button class="mobile-nav-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="user-avatar">
                <img src="assets/images/Logo.png" alt="Logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                <i class="fas fa-user" style="display:none;"></i>
            </div>
            <h5><?php echo $_SESSION['usuario_nombre']; ?></h5>
            <small class="badge bg-light text-dark"><?php echo strtoupper($_SESSION['usuario_rol']); ?></small>
        </div>
        
        <div class="sidebar-menu">
            <a href="dashboard.php" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="?filtro=activo" class="menu-item">
                <i class="fas fa-box"></i>
                <span>Equipos Ingresados</span>
            </a>
            <a href="?filtro=en_mantenimiento" class="menu-item">
                <i class="fas fa-wrench"></i>
                <span>En Mantenimiento</span>
            </a>
            <a href="?filtro=inactivo" class="menu-item">
                <i class="fas fa-check-circle"></i>
                <span>Finalizados</span>
            </a>
            <a href="#" class="menu-item" data-bs-toggle="modal" data-bs-target="#facturacionModal">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Facturación</span>
            </a>
            <hr style="border-color: rgba(255,255,255,0.1);">
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-chart-line me-2"></i>Panel de Control</h2>
            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#agregarEquipoModal">
                <i class="fas fa-plus me-2"></i>Nuevo Equipo
            </button>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='?filtro=activo'">
                    <div class="stats-icon" style="background-color: #d4edda;">
                        <i class="fas fa-box" style="color: var(--success-green);"></i>
                    </div>
                    <h3><?php echo $stats['activos']; ?></h3>
                    <p class="text-muted mb-0">Equipos Ingresados</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='?filtro=en_mantenimiento'">
                    <div class="stats-icon" style="background-color: #fff3cd;">
                        <i class="fas fa-wrench" style="color: var(--warning-orange);"></i>
                    </div>
                    <h3><?php echo $stats['en_mantenimiento']; ?></h3>
                    <p class="text-muted mb-0">En Mantenimiento</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card" onclick="window.location.href='?filtro=inactivo'">
                    <div class="stats-icon" style="background-color: #d1ecf1;">
                        <i class="fas fa-check-circle" style="color: var(--light-blue);"></i>
                    </div>
                    <h3><?php echo $stats['finalizados']; ?></h3>
                    <p class="text-muted mb-0">Finalizados</p>
                </div>
            </div>
        </div>

        <!-- Lista de Equipos -->
        <h4 class="mb-3">
            <i class="fas fa-laptop me-2"></i>
            <?php 
            if($filtro == 'activo') echo 'Equipos Ingresados';
            elseif($filtro == 'en_mantenimiento') echo 'Equipos en Mantenimiento';
            elseif($filtro == 'inactivo') echo 'Equipos Finalizados';
            else echo 'Todos los Equipos';
            ?>
        </h4>
        
        <div class="row">
            <?php foreach($equipos as $equipo): ?>
            <div class="col-md-6 col-lg-4">
                <div class="equipment-card <?php echo $equipo['estado']; ?>" data-bs-toggle="modal" data-bs-target="#detalleModal<?php echo $equipo['id_equipo']; ?>">
                    <div class="card-header-custom">
                        <div>
                            <strong><?php echo htmlspecialchars($equipo['marca']); ?></strong>
                            <br>
                            <small class="text-muted"><?php echo htmlspecialchars($equipo['modelo']); ?></small>
                        </div>
                        <span class="badge-status badge-<?php echo $equipo['estado']; ?>">
                            <?php echo str_replace('_', ' ', $equipo['estado']); ?>
                        </span>
                    </div>
                    <div class="card-body-custom">
                        <p class="mb-2">
                            <i class="fas fa-barcode me-2"></i>
                            <strong>Código:</strong> <?php echo htmlspecialchars($equipo['codigo_interno']); ?>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-user me-2"></i>
                            <strong>Cliente:</strong> <?php echo htmlspecialchars($equipo['usuario_nombre'] . ' ' . $equipo['usuario_apellido']); ?>
                        </p>
                        <p class="mb-2">
                            <i class="fas fa-calendar me-2"></i>
                            <strong>Ingreso:</strong> <?php echo date('d/m/Y', strtotime($equipo['fecha_ingreso'])); ?>
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-phone me-2"></i>
                            <strong>Teléfono:</strong> <?php echo htmlspecialchars($equipo['telefono']); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Modal de Detalle -->
            <div class="modal fade" id="detalleModal<?php echo $equipo['id_equipo']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header modal-header-custom">
                            <h5 class="modal-title">
                                <i class="fas fa-info-circle me-2"></i>Detalles del Equipo
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3"><i class="fas fa-laptop me-2"></i>Información del Equipo</h6>
                                    <p><strong>Código Interno:</strong> <?php echo htmlspecialchars($equipo['codigo_interno']); ?></p>
                                    <p><strong>Marca:</strong> <?php echo htmlspecialchars($equipo['marca']); ?></p>
                                    <p><strong>Modelo:</strong> <?php echo htmlspecialchars($equipo['modelo']); ?></p>
                                    <p><strong>Fecha Ingreso:</strong> <?php echo date('d/m/Y', strtotime($equipo['fecha_ingreso'])); ?></p>
                                    <p><strong>Estado:</strong> <span class="badge-status badge-<?php echo $equipo['estado']; ?>"><?php echo str_replace('_', ' ', $equipo['estado']); ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3"><i class="fas fa-user me-2"></i>Información del Cliente</h6>
                                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($equipo['usuario_nombre'] . ' ' . $equipo['usuario_apellido']); ?></p>
                                    <p><strong>Cédula:</strong> <?php echo htmlspecialchars($equipo['id_usuario']); ?></p>
                                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($equipo['telefono']); ?></p>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <h6 class="text-primary mb-3"><i class="fas fa-clipboard me-2"></i>Observaciones</h6>
                            <p><?php echo nl2br(htmlspecialchars($equipo['observaciones'] ?: 'Sin observaciones')); ?></p>
                            
                            <h6 class="text-primary mb-3 mt-4"><i class="fas fa-images me-2"></i>Fotos del Equipo</h6>
                            <div class="image-gallery">
                                <?php
                                $img_dir = "assets/uploads/equipos/" . $equipo['id_equipo'] . "/";
                                $images = glob($img_dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
                                
                                if($images && count($images) > 0) {
                                    foreach($images as $image) {
                                        echo '<img src="' . $image . '" alt="Foto equipo" onclick="window.open(this.src)">';
                                    }
                                } else {
                                    echo '<img src="assets/images/placeholder.jpg" alt="Sin imagen" onerror="this.src=\'https://via.placeholder.com/150x150?text=Sin+Imagen\'">';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-warning" onclick="editarEquipo(<?php echo $equipo['id_equipo']; ?>)">
                                <i class="fas fa-edit me-2"></i>Editar
                            </button>
                            <button type="button" class="btn btn-danger" onclick="eliminarEquipo(<?php echo $equipo['id_equipo']; ?>)">
                                <i class="fas fa-trash me-2"></i>Eliminar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($equipos)): ?>
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">No hay equipos para mostrar</h5>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal Agregar Equipo -->
    <div class="modal fade" id="agregarEquipoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Agregar Nuevo Equipo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/agregar_equipo.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cédula del Cliente</label>
                                <input type="number" class="form-control" name="cedula_cliente" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre del Cliente</label>
                                <input type="text" class="form-control" name="nombre_cliente" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Apellido del Cliente</label>
                                <input type="text" class="form-control" name="apellido_cliente" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" class="form-control" name="telefono_cliente" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" name="correo_cliente" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código Interno</label>
                                <input type="text" class="form-control" name="codigo_interno" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marca</label>
                                <input type="text" class="form-control" name="marca" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Modelo</label>
                                <input type="text" class="form-control" name="modelo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Ingreso</label>
                                <input type="date" class="form-control" name="fecha_ingreso" 
                                       max="<?php echo date('Y-m-d'); ?>" 
                                       value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-control" name="estado" required>
                                    <option value="activo">Activo</option>
                                    <option value="en_mantenimiento">En Mantenimiento</option>
                                    <option value="inactivo">Finalizado</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control" name="observaciones" rows="3"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Fotos del Equipo (máximo 5)</label>
                                <input type="file" class="form-control" name="fotos[]" multiple accept="image/*">
                                <small class="text-muted">Puedes seleccionar hasta 5 imágenes</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Guardar Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Funciones anteriores eliminadas para evitar conflictos
    </script>

        <!-- AGREGAR ESTE CÓDIGO AL FINAL DE dashboard.php, ANTES DEL CIERRE DE </body> -->

<!-- Modal de Facturación -->
<div class="modal fade" id="facturacionModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Gestión de Facturación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="facturacionTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="buscar-tab" data-bs-toggle="tab" data-bs-target="#buscar" type="button">
                            <i class="fas fa-search me-2"></i>Buscar Equipo
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="generar-tab" data-bs-toggle="tab" data-bs-target="#generar" type="button">
                            <i class="fas fa-receipt me-2"></i>Generar Factura
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="facturacionTabContent">
                    <!-- Tab Buscar Equipo -->
                    <div class="tab-pane fade show active" id="buscar" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="buscarEquipo" placeholder="Buscar por código interno o cédula del cliente...">
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-primary-custom w-100" onclick="buscarEquipoFacturar()">
                                    <i class="fas fa-search me-2"></i>Buscar
                                </button>
                            </div>
                        </div>
                        
                        <div id="resultadoBusqueda"></div>
                    </div>
                    
                    <!-- Tab Generar Factura -->
                    <div class="tab-pane fade" id="generar" role="tabpanel">
                        <form id="formFactura" action="actions/factura_print.php" method="POST" target="_blank">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Equipo Seleccionado</label>
                                    <input type="text" class="form-control" id="equipoFactura" readonly>
                                    <input type="hidden" name="equipo_id" id="equipoIdFactura">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Cliente</label>
                                    <input type="text" class="form-control" id="clienteFactura" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Descripción del Servicio</label>
                                    <textarea class="form-control" name="descripcion" rows="3" id="descripcionServicio" required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Costo del Servicio (COP)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" name="costo" id="costoServicio" value="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Método de Pago</label>
                                    <select class="form-control" name="metodo_pago" required>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="transferencia">Transferencia</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha de Emisión</label>
                                    <input type="date" class="form-control" name="fecha_emision" 
                                           value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            
                            <div class="alert alert-info">
                                <strong>Total a Pagar:</strong> $ <span id="totalPagar">0</span> COP
                            </div>
                            
                            <button type="button" class="btn btn-primary-custom" onclick="validarYGenerar()">
                                <i class="fas fa-print me-2"></i>Imprimir Factura
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Modal Editar Equipo -->
    <div class="modal fade" id="editarEquipoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Equipo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/editar_equipo.php" method="POST">
                    <input type="hidden" name="id_equipo" id="edit_id_equipo">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Código Interno</label>
                                <input type="text" class="form-control" name="codigo_interno" id="edit_codigo_interno" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Marca</label>
                                <input type="text" class="form-control" name="marca" id="edit_marca" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Modelo</label>
                                <input type="text" class="form-control" name="modelo" id="edit_modelo" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fecha de Ingreso</label>
                                <input type="date" class="form-control" name="fecha_ingreso" id="edit_fecha_ingreso" max="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Estado</label>
                                <select class="form-control" name="estado" id="edit_estado" required>
                                    <option value="activo">Activo</option>
                                    <option value="en_mantenimiento">En Mantenimiento</option>
                                    <option value="inactivo">Finalizado</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control" name="observaciones" id="edit_observaciones" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Actualizar Equipo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Eliminar Equipo -->
    <div class="modal fade" id="eliminarEquipoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirmar Eliminación</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>¿Está seguro de que desea eliminar este equipo? Esta acción no se puede deshacer y borrará todos los datos e imágenes asociados.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="btnConfirmarEliminar" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Eliminar Definitivamente
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }

        function editarEquipo(id) {
            fetch('actions/get_equipo.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if(data.error) {
                        alert(data.error);
                    } else {
                        document.getElementById('edit_id_equipo').value = data.id_equipo;
                        document.getElementById('edit_codigo_interno').value = data.codigo_interno;
                        document.getElementById('edit_marca').value = data.marca;
                        document.getElementById('edit_modelo').value = data.modelo;
                        document.getElementById('edit_fecha_ingreso').value = data.fecha_ingreso;
                        document.getElementById('edit_estado').value = data.estado;
                        document.getElementById('edit_observaciones').value = data.observaciones;
                        
                        // Cerrar modal de detalles si está abierto
                        const detallesModalEl = document.getElementById('detalleModal' + id);
                        if(detallesModalEl) {
                            const modal = bootstrap.Modal.getInstance(detallesModalEl);
                            if(modal) modal.hide();
                        }
                        
                        const modal = new bootstrap.Modal(document.getElementById('editarEquipoModal'));
                        modal.show();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar datos del equipo');
                });
        }

        function eliminarEquipo(id) {
            const btnEliminar = document.getElementById('btnConfirmarEliminar');
            btnEliminar.href = 'actions/eliminar_equipo.php?id=' + id;
            
            // Cerrar modal de detalles si está abierto
            const detallesModalEl = document.getElementById('detalleModal' + id);
            if(detallesModalEl) {
                const modal = bootstrap.Modal.getInstance(detallesModalEl);
                if(modal) modal.hide();
            }

            const modal = new bootstrap.Modal(document.getElementById('eliminarEquipoModal'));
            modal.show();
        }

        function imprimirFactura(id) {
            window.open('actions/factura_print.php?id=' + id, '_blank');
        }

        function verFactura(id) {
             window.open('actions/factura_print.php?id=' + id, '_blank');
        }

        // ... (resto del código de facturación) ...
        // Funciones de facturación
        // ... (resto del código de facturación) ...
        // Funciones de facturación
        function buscarEquipoFacturar() {
            const busqueda = document.getElementById('buscarEquipo').value;
            
            fetch('actions/buscar_equipo.php?q=' + encodeURIComponent(busqueda))
                .then(response => response.json())
                .then(data => {
                    const resultado = document.getElementById('resultadoBusqueda');
                    
                    if(data.length > 0) {
                        let html = '<div class="table-responsive"><table class="table table-hover">';
                        html += '<thead class="table-light"><tr><th>Código</th><th>Equipo</th><th>Cliente</th><th>Estado</th><th>Acción</th></tr></thead><tbody>';
                        
                        data.forEach(equipo => {
                            html += `<tr>
                                <td>${equipo.codigo_interno}</td>
                                <td>${equipo.marca} ${equipo.modelo}</td>
                                <td>${equipo.cliente}</td>
                                <td><span class="badge-status badge-${equipo.estado}">${equipo.estado.replace('_', ' ')}</span></td>
                                <td><button class="btn btn-sm btn-primary-custom" onclick="seleccionarEquipo(${equipo.id_equipo}, '${equipo.marca} ${equipo.modelo}', '${equipo.cliente}')">Seleccionar</button></td>
                            </tr>`;
                        });
                        
                        html += '</tbody></table></div>';
                        resultado.innerHTML = html;
                    } else {
                        resultado.innerHTML = '<div class="alert alert-warning">No se encontraron equipos</div>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function seleccionarEquipo(id, equipo, cliente) {
            document.getElementById('equipoIdFactura').value = id;
            document.getElementById('equipoFactura').value = equipo;
            document.getElementById('clienteFactura').value = cliente;
            
            // Cambiar a tab de generar factura
            const tab = new bootstrap.Tab(document.getElementById('generar-tab'));
            tab.show();
        }

        document.getElementById('costoServicio').addEventListener('input', function() {
            const costo = parseFloat(this.value) || 0;
            // Formato Colombiano para vista previa
            document.getElementById('totalPagar').textContent = costo.toLocaleString('es-CO');
        });

        function validarYGenerar() {
            const form = document.getElementById('formFactura');
            const equipoId = document.getElementById('equipoIdFactura').value;
            const descripcion = document.getElementById('descripcionServicio').value;
            const costo = document.getElementById('costoServicio').value;
            
            if(!equipoId || !descripcion || !costo) {
                alert('Por favor complete todos los campos requeridos');
                return;
            }
            
            // Enviar formulario directamente
            form.submit();
        }

    </script>
</body>
</html>