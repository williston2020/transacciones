<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Hoteles - Sistema de Hoteles</title>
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
                        <a class="nav-link active" href="hoteles.php">Hoteles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="clientes.php">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reservas.php">Reservas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="habitaciones.php">Habitaciones</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Gestión de Hoteles</h1>
        
        <?php
        require_once 'config.php';
        
        // Procesar formulario de nuevo hotel
        if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
            try {
                $stmt = $pdo->prepare("INSERT INTO hotel (fkeldCategoria, nombreHotel, fechaConstruccionHotel) VALUES (?, ?, ?)");
                $stmt->execute([$_POST['categoria'], $_POST['nombre'], $_POST['fecha']]);
                echo '<div class="alert alert-success">Hotel agregado exitosamente.</div>';
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger">Error al agregar hotel: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <!-- Formulario para agregar hotel -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Agregar Nuevo Hotel</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-4">
                            <label for="nombre" class="form-label">Nombre del Hotel</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="col-md-4">
                            <label for="categoria" class="form-label">Categoría (Estrellas)</label>
                            <select class="form-control" id="categoria" name="categoria" required>
                                <?php
                                $stmt = $pdo->query("SELECT estrellasCategoria, descripcionCategoria FROM categoria");
                                while ($row = $stmt->fetch()) {
                                    echo "<option value='{$row['estrellasCategoria']}'>{$row['estrellasCategoria']} - {$row['descripcionCategoria']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="fecha" class="form-label">Fecha de Construcción</label>
                            <input type="date" class="form-control" id="fecha" name="fecha">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Agregar Hotel</button>
                </form>
            </div>
        </div>

        <!-- Lista de hoteles -->
        <div class="card">
            <div class="card-header">
                <h5>Lista de Hoteles</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Categoría</th>
                                <th>Fecha Construcción</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Habitaciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT h.idHotel, h.nombreHotel, h.fechaConstruccionHotel, 
                                           c.estrellasCategoria, c.descripcionCategoria,
                                           dd.paisDDHotel, dd.ciudadDDHotel, dd.sectorDDHotel, dd.numeroDDHotel,
                                           dt.telefonoDTHotel,
                                           COUNT(hab.idHabitacion) as totalHabitaciones
                                    FROM hotel h 
                                    LEFT JOIN categoria c ON h.fkeldCategoria = c.estrellasCategoria
                                    LEFT JOIN detalleDireccionHotel dd ON h.idHotel = dd.fkeldHotel
                                    LEFT JOIN detalleTelefonoHotel dt ON h.idHotel = dt.fkeldHotel
                                    LEFT JOIN habitacion hab ON h.idHotel = hab.fkeldHotel
                                    GROUP BY h.idHotel
                                ");
                                
                                while ($row = $stmt->fetch()) {
                                    $direccion = $row['ciudadDDHotel'] ? 
                                        $row['ciudadDDHotel'] . ', ' . $row['sectorDDHotel'] . ' ' . $row['numeroDDHotel'] : 
                                        'No registrada';
                                    
                                    echo "<tr>";
                                    echo "<td>{$row['idHotel']}</td>";
                                    echo "<td>{$row['nombreHotel']}</td>";
                                    echo "<td>{$row['estrellasCategoria']} ⭐</td>";
                                    echo "<td>{$row['fechaConstruccionHotel']}</td>";
                                    echo "<td>{$direccion}</td>";
                                    echo "<td>" . ($row['telefonoDTHotel'] ?: 'No registrado') . "</td>";
                                    echo "<td>{$row['totalHabitaciones']}</td>";
                                    echo "</tr>";
                                }
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="7" class="text-danger">Error al cargar hoteles: ' . $e->getMessage() . '</td></tr>';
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

