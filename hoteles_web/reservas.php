<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Reservas - Sistema de Hoteles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">🏨 Sistema de Hoteles</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="hoteles.php">Hoteles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reservas.php">Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="habitaciones.php">Habitaciones</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Gestión de Reservas</h1>
        
        <?php
        require_once 'config.php';
        
        // Procesar formulario de nueva reserva
        if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
            try {
                // Generar número de reserva único
                $numeroReserva = 'RES' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                $stmt = $pdo->prepare("INSERT INTO reserva (fkeldHabitacion, fkeldCliente, numeroReserva, precioReserva, fechaInicioReserva, fechaFinReserva) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['habitacion'], 
                    $_POST['cliente'], 
                    $numeroReserva, 
                    $_POST['precio'], 
                    $_POST['fecha_inicio'], 
                    $_POST['fecha_fin']
                ]);
                echo '<div class="alert alert-success">Reserva creada exitosamente. Número de reserva: ' . $numeroReserva . '</div>';
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger">Error al crear reserva: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <!-- Formulario para agregar reserva -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Crear Nueva Reserva</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="cliente" class="form-label">Cliente</label>
                            <select class="form-control" id="cliente" name="cliente" required>
                                <option value="">Seleccionar...</option>
                                <?php
                                $stmt = $pdo->query("SELECT identificacion, nombreCliente, apellidoCliente FROM cliente");
                                while ($row = $stmt->fetch()) {
                                    echo "<option value='{$row['identificacion']}'>{$row['nombreCliente']} {$row['apellidoCliente']} ({$row['identificacion']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="habitacion" class="form-label">Habitación</label>
                            <select class="form-control" id="habitacion" name="habitacion" required>
                                <option value="">Seleccionar...</option>
                                <?php
                                $stmt = $pdo->query("
                                    SELECT hab.idHabitacion, hab.codigoHabitacion, hab.tipoHabitacion, h.nombreHotel
                                    FROM habitacion hab
                                    LEFT JOIN hotel h ON hab.fkeldHotel = h.idHotel
                                    LEFT JOIN reserva r ON hab.idHabitacion = r.fkeldHabitacion 
                                        AND CURDATE() BETWEEN r.fechaInicioReserva AND r.fechaFinReserva
                                    WHERE r.idReserva IS NULL
                                    ORDER BY h.nombreHotel, hab.codigoHabitacion
                                ");
                                while ($row = $stmt->fetch()) {
                                    echo "<option value='{$row['idHabitacion']}'>{$row['nombreHotel']} - {$row['codigoHabitacion']} ({$row['tipoHabitacion']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="precio" class="form-label">Precio</label>
                            <input type="number" step="0.01" class="form-control" id="precio" name="precio" required>
                        </div>
                        <div class="col-md-2">
                            <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                        </div>
                        <div class="col-md-2">
                            <label for="fecha_fin" class="form-label">Fecha Fin</label>
                            <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Crear Reserva</button>
                </form>
            </div>
        </div>

        <!-- Lista de reservas -->
        <div class="card">
            <div class="card-header">
                <h5>Lista de Reservas</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Cliente</th>
                                <th>Hotel</th>
                                <th>Habitación</th>
                                <th>Fecha Inicio</th>
                                <th>Fecha Fin</th>
                                <th>Precio</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT r.numeroReserva, r.fechaInicioReserva, r.fechaFinReserva, r.precioReserva,
                                           c.nombreCliente, c.apellidoCliente,
                                           h.nombreHotel,
                                           hab.codigoHabitacion, hab.tipoHabitacion,
                                           CASE 
                                               WHEN CURDATE() < r.fechaInicioReserva THEN 'Pendiente'
                                               WHEN CURDATE() BETWEEN r.fechaInicioReserva AND r.fechaFinReserva THEN 'Activa'
                                               ELSE 'Finalizada'
                                           END as estado
                                    FROM reserva r
                                    LEFT JOIN cliente c ON r.fkeldCliente = c.identificacion
                                    LEFT JOIN habitacion hab ON r.fkeldHabitacion = hab.idHabitacion
                                    LEFT JOIN hotel h ON hab.fkeldHotel = h.idHotel
                                    ORDER BY r.fechaInicioReserva DESC
                                ");
                                
                                while ($row = $stmt->fetch()) {
                                    $estadoClass = '';
                                    switch($row['estado']) {
                                        case 'Pendiente': $estadoClass = 'text-info'; break;
                                        case 'Activa': $estadoClass = 'text-success'; break;
                                        case 'Finalizada': $estadoClass = 'text-muted'; break;
                                    }
                                    
                                    echo "<tr>";
                                    echo "<td>{$row['numeroReserva']}</td>";
                                    echo "<td>{$row['nombreCliente']} {$row['apellidoCliente']}</td>";
                                    echo "<td>{$row['nombreHotel']}</td>";
                                    echo "<td>{$row['codigoHabitacion']} ({$row['tipoHabitacion']})</td>";
                                    echo "<td>{$row['fechaInicioReserva']}</td>";
                                    echo "<td>{$row['fechaFinReserva']}</td>";
                                    echo "<td>€{$row['precioReserva']}</td>";
                                    echo "<td class='{$estadoClass}'><strong>{$row['estado']}</strong></td>";
                                    echo "</tr>";
                                }
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="8" class="text-danger">Error al cargar reservas: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Estadísticas de reservas -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Reservas por Estado</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $pdo->query("
                                SELECT 
                                    SUM(CASE WHEN CURDATE() < fechaInicioReserva THEN 1 ELSE 0 END) as pendientes,
                                    SUM(CASE WHEN CURDATE() BETWEEN fechaInicioReserva AND fechaFinReserva THEN 1 ELSE 0 END) as activas,
                                    SUM(CASE WHEN CURDATE() > fechaFinReserva THEN 1 ELSE 0 END) as finalizadas
                                FROM reserva
                            ");
                            $stats = $stmt->fetch();
                            
                            echo "<p><span class='text-info'>Pendientes:</span> {$stats['pendientes']}</p>";
                            echo "<p><span class='text-success'>Activas:</span> {$stats['activas']}</p>";
                            echo "<p><span class='text-muted'>Finalizadas:</span> {$stats['finalizadas']}</p>";
                        } catch(PDOException $e) {
                            echo '<p class="text-danger">Error al cargar estadísticas</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h6>Ingresos por Hotel</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $pdo->query("
                                SELECT h.nombreHotel, SUM(r.precioReserva) as ingresos
                                FROM reserva r
                                LEFT JOIN habitacion hab ON r.fkeldHabitacion = hab.idHabitacion
                                LEFT JOIN hotel h ON hab.fkeldHotel = h.idHotel
                                GROUP BY h.idHotel
                                ORDER BY ingresos DESC
                            ");
                            
                            while ($row = $stmt->fetch()) {
                                echo "<p><strong>{$row['nombreHotel']}:</strong> €{$row['ingresos']}</p>";
                            }
                        } catch(PDOException $e) {
                            echo '<p class="text-danger">Error al cargar ingresos</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validar que la fecha de fin sea posterior a la de inicio
        document.getElementById('fecha_fin').addEventListener('change', function() {
            const fechaInicio = document.getElementById('fecha_inicio').value;
            const fechaFin = this.value;
            
            if (fechaInicio && fechaFin && fechaFin <= fechaInicio) {
                alert('La fecha de fin debe ser posterior a la fecha de inicio');
                this.value = '';
            }
        });
    </script>
</body>
</html>

