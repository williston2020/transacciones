<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Habitaciones - Sistema de Hoteles</title>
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
                        <a class="nav-link" href="reservas.php">Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="habitaciones.php">Habitaciones</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Gestión de Habitaciones</h1>
        
        <?php
        require_once 'config.php';
        
        // Procesar formulario de nueva habitación
        if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO habitacion (codigoHabitacion, tipoHabitacion, fkeldHotel) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['codigo'], $_POST['tipo'], $_POST['hotel']]);
                echo '<div class="alert alert-success">Habitación agregada exitosamente.</div>';
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger">Error al agregar habitación: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <!-- Formulario para agregar habitación -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Agregar Nueva Habitación</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="codigo" class="form-label">Código de Habitación</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" required>
                        </div>
                        <div class="col-md-4">
                            <label for="tipo" class="form-label">Tipo de Habitación</label>
                            <select class="form-control" id="tipo" name="tipo" required>
                                <option value="">Seleccionar...</option>
                                <option value="Individual">Individual</option>
                                <option value="Doble">Doble</option>
                                <option value="Triple">Triple</option>
                                <option value="Suite">Suite</option>
                                <option value="Presidencial">Presidencial</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="hotel" class="form-label">Hotel</label>
                            <select class="form-control" id="hotel" name="hotel" required>
                                <option value="">Seleccionar...</option>
                                <?php
                                $stmt = $pdo->query("SELECT idHotel, nombreHotel FROM hotel");
                                while ($row = $stmt->fetch()) {
                                    echo "<option value='{$row['idHotel']}'>{$row['nombreHotel']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Agregar Habitación</button>
                </form>
            </div>
        </div>

        <!-- Lista de habitaciones -->
        <div class="card">
            <div class="card-header">
                <h5>Lista de Habitaciones</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Código</th>
                                <th>Tipo</th>
                                <th>Hotel</th>
                                <th>Estado</th>
                                <th>Reservas Activas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT hab.idHabitacion, hab.codigoHabitacion, hab.tipoHabitacion,
                                           h.nombreHotel,
                                           COUNT(r.idReserva) as reservasActivas,
                                           CASE 
                                               WHEN COUNT(r.idReserva) > 0 THEN 'Ocupada'
                                               ELSE 'Disponible'
                                           END as estado
                                    FROM habitacion hab
                                    LEFT JOIN hotel h ON hab.fkeldHotel = h.idHotel
                                    LEFT JOIN reserva r ON hab.idHabitacion = r.fkeldHabitacion 
                                        AND CURDATE() BETWEEN r.fechaInicioReserva AND r.fechaFinReserva
                                    GROUP BY hab.idHabitacion
                                    ORDER BY h.nombreHotel, hab.codigoHabitacion
                                ");
                                
                                while ($row = $stmt->fetch()) {
                                    $estadoClass = $row['estado'] == 'Disponible' ? 'text-success' : 'text-warning';
                                    
                                    echo "<tr>";
                                    echo "<td>{$row['idHabitacion']}</td>";
                                    echo "<td>{$row['codigoHabitacion']}</td>";
                                    echo "<td>{$row['tipoHabitacion']}</td>";
                                    echo "<td>{$row['nombreHotel']}</td>";
                                    echo "<td class='{$estadoClass}'><strong>{$row['estado']}</strong></td>";
                                    echo "<td>{$row['reservasActivas']}</td>";
                                    echo "</tr>";
                                }
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="6" class="text-danger">Error al cargar habitaciones: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Estadísticas por hotel -->
        <div class="card mt-4">
            <div class="card-header">
                <h5>Estadísticas por Hotel</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Hotel</th>
                                <th>Total Habitaciones</th>
                                <th>Disponibles</th>
                                <th>Ocupadas</th>
                                <th>% Ocupación</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT h.nombreHotel,
                                           COUNT(hab.idHabitacion) as totalHabitaciones,
                                           COUNT(hab.idHabitacion) - COUNT(r.idReserva) as disponibles,
                                           COUNT(r.idReserva) as ocupadas,
                                           ROUND((COUNT(r.idReserva) / COUNT(hab.idHabitacion)) * 100, 1) as porcentajeOcupacion
                                    FROM hotel h
                                    LEFT JOIN habitacion hab ON h.idHotel = hab.fkeldHotel
                                    LEFT JOIN reserva r ON hab.idHabitacion = r.fkeldHabitacion 
                                        AND CURDATE() BETWEEN r.fechaInicioReserva AND r.fechaFinReserva
                                    GROUP BY h.idHotel
                                    HAVING totalHabitaciones > 0
                                ");
                                
                                while ($row = $stmt->fetch()) {
                                    echo "<tr>";
                                    echo "<td>{$row['nombreHotel']}</td>";
                                    echo "<td>{$row['totalHabitaciones']}</td>";
                                    echo "<td class='text-success'>{$row['disponibles']}</td>";
                                    echo "<td class='text-warning'>{$row['ocupadas']}</td>";
                                    echo "<td>{$row['porcentajeOcupacion']}%</td>";
                                    echo "</tr>";
                                }
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="5" class="text-danger">Error al cargar estadísticas: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

