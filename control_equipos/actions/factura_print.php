<?php
// actions/factura_print.php
session_start();

if(!isset($_SESSION['usuario_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    die("Acceso denegado");
}

require_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

// Recibir datos POST
$id_equipo = $_POST['equipo_id'];
$descripcion = $_POST['descripcion'];
$costo = $_POST['costo'];
$metodo_pago = $_POST['metodo_pago'];
$fecha_emision = $_POST['fecha_emision'];

// Validar datos básicos
if(empty($id_equipo) || empty($costo)) {
    die("Datos incompletos");
}

// Obtener datos del equipo y cliente (Solo lectura)
$query = "SELECT e.marca, e.modelo, e.codigo_interno, 
          u.nombre as cliente_nombre, u.apellido as cliente_apellido, u.id_usuario as cliente_cedula,
          u.telefono as cliente_telefono, u.correo as cliente_correo
          FROM equipos e
          JOIN usuarios u ON e.id_usuario = u.id_usuario
          WHERE e.id_equipo = :id";

$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id_equipo);
$stmt->execute();
$info = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$info) {
    die("Equipo no encontrado");
}

// Generar número de factura temporal (Aleatorio o basado en fecha)
$numero_factura = 'FAC-TEMP-' . date('YmdHis');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura <?php echo $numero_factura; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            border: 1px solid #eee;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
        }
        .company-info h2 {
            margin: 0;
            color: #1e3c72;
        }
        .invoice-details {
            text-align: right;
        }
        .client-info {
            margin-bottom: 30px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #1e3c72;
            color: white;
        }
        .total {
            text-align: right;
            font-size: 1.4em;
            font-weight: bold;
            color: #1e3c72;
        }
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 0.8em;
            color: #777;
        }
        @media print {
            .no-print {
                display: none;
            }
            .invoice-box {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: right; margin-bottom: 20px; max-width: 800px; margin: 0 auto 20px auto;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1e3c72; color: white; border: none; cursor: pointer; border-radius: 5px;">Imprimir / Guardar como PDF</button>
    </div>

    <div class="invoice-box">
        <div class="header">
            <div class="company-info">
                <h2>Sistema de Mantenimiento</h2>
                <p>Dirección de la Empresa<br>Tel: (57) 123-456-7890<br>Nit: 123456789</p>
            </div>
            <div class="invoice-details">
                <h3>FACTURA DE VENTA</h3>
                <p><strong>N°:</strong> <?php echo $numero_factura; ?><br>
                <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($fecha_emision)); ?></p>
            </div>
        </div>

        <div class="client-info">
            <h4>Cliente:</h4>
            <p><strong>Nombre:</strong> <?php echo $info['cliente_nombre'] . ' ' . $info['cliente_apellido']; ?><br>
            <strong>Cédula:</strong> <?php echo $info['cliente_cedula']; ?><br>
            <strong>Teléfono:</strong> <?php echo $info['cliente_telefono']; ?><br>
            <strong>Correo:</strong> <?php echo $info['cliente_correo']; ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Equipo Relacionado</th>
                    <th style="text-align: right;">Costo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo nl2br(htmlspecialchars($descripcion)); ?></td>
                    <td><?php echo $info['marca'] . ' ' . $info['modelo']; ?> (<?php echo $info['codigo_interno']; ?>)</td>
                    <td style="text-align: right;">$ <?php echo number_format($costo, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Total a Pagar: $ <?php echo number_format($costo, 0, ',', '.'); ?> COP
        </div>
        
        <p><strong>Método de Pago:</strong> <?php echo ucfirst($metodo_pago); ?></p>

        <div class="footer">
            <p>Esta factura se asimila en todos sus efectos a una letra de cambio de conformidad con el art. 774 del código de comercio.</p>
            <p>Gracias por su preferencia.</p>
        </div>
    </div>
</body>
</html>
