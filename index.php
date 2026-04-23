<?php
$host = '127.0.0.1'; // Asegúrate de tener el puerto correcto aquí si tu MySQL no usa 3306
$dbname = 'asistencia_db';
$usuario = 'root';
$contrasena = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $contrasena);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombres = $_POST['nombre'];
    $fecha = $_POST['fecha'];
    $estado = $_POST['estado'];

    $sql = "INSERT INTO registros (nombre, fecha, estado) VALUES (:nombre, :fecha, :estado)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nombre' => $nombre, 'fecha' => $fecha, 'estado' => $estado]);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$sql_select = "SELECT * FROM registros ORDER BY fecha DESC, id DESC";
$stmt = $pdo->query($sql_select);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Asistencia Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>📝 Control de Asistencia</h1>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="nombre">Nombre Completo</label>
            <input type="text" id="nombre" name="nombre" required placeholder="Ej. Juan Pérez">
        </div>
        <div class="form-group">
            <label for="fecha">Fecha</label>
            <input type="date" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label for="estado">Estado de Ingreso</label>
            <select id="estado" name="estado" required>
                <option value="Presente">Presente</option>
                <option value="Tardanza">Tardanza</option>
                <option value="Ausente">Ausente</option>
            </select>
        </div>
        <div class="form-group">
            <button type="submit" id="btnGuardar">Registrar Asistencia</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>Estudiante / Empleado</th>
                <th>Fecha del Registro</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($registros) > 0): ?>
                <?php foreach ($registros as $fila): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($fila['nombre']); ?></strong></td>
                        <td><?php echo date('d/m/Y', strtotime($fila['fecha'])); ?></td>
                        <td>
                            <span class="badge status-<?php echo $fila['estado']; ?>">
                                <?php echo $fila['estado']; ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 30px; color: #94a3b8;">
                        No hay registros de asistencia aún. ¡Agrega el primero!
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
    // Prevenir el doble click
    document.querySelector('form').addEventListener('submit', function() {
        const btn = document.getElementById('btnGuardar');
        btn.disabled = true;
        btn.innerHTML = 'Guardando...';
    });
</script>

</body>
</html>