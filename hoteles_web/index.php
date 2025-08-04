<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Hoteles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
    </style>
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
                        <a class="nav-link" href="habitaciones.php">Habitaciones</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center mb-5">Bienvenido al Sistema de Gestión de Hoteles</h1>
                <p class="text-center text-muted mb-5">Gestiona hoteles, clientes, habitaciones y reservas de manera eficiente</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h2 class="text-primary">🏨</h2>
                        <h5 class="card-title">Hoteles</h5>
                        <p class="card-text">Gestiona la información de los hoteles registrados en el sistema.</p>
                        <a href="hoteles.php" class="btn btn-primary">Ver Hoteles</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h2 class="text-success">👥</h2>
                        <h5 class="card-title">Clientes</h5>
                        <p class="card-text">Administra la información de clientes particulares y agencias.</p>
                        <a href="clientes.php" class="btn btn-success">Ver Clientes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h2 class="text-warning">🛏️</h2>
                        <h5 class="card-title">Habitaciones</h5>
                        <p class="card-text">Consulta y gestiona las habitaciones disponibles en cada hotel.</p>
                        <a href="habitaciones.php" class="btn btn-warning">Ver Habitaciones</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 text-center">
                    <div class="card-body">
                        <h2 class="text-info">📅</h2>
                        <h5 class="card-title">Reservas</h5>
                        <p class="card-text">Gestiona las reservas realizadas por los clientes.</p>
                        <a href="reservas.php" class="btn btn-info">Ver Reservas</a>
                    </div>
                </div>
            </div>
        </div>

        <?php
        require_once 'config.php';
        
        // Estadísticas rápidas
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM hotel");
            $totalHoteles = $stmt->fetch()['total'];
            
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM cliente");
            $totalClientes = $stmt->fetch()['total'];
            
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM habitacion");
            $totalHabitaciones = $stmt->fetch()['total'];
            
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM reserva");
            $totalReservas = $stmt->fetch()['total'];
        ?>
        
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="text-center mb-4">Estadísticas del Sistema</h3>
            </div>
            <div class="col-md-3 text-center">
                <h4 class="text-primary"><?php echo $totalHoteles; ?></h4>
                <p>Hoteles Registrados</p>
            </div>
            <div class="col-md-3 text-center">
                <h4 class="text-success"><?php echo $totalClientes; ?></h4>
                <p>Clientes Registrados</p>
            </div>
            <div class="col-md-3 text-center">
                <h4 class="text-warning"><?php echo $totalHabitaciones; ?></h4>
                <p>Habitaciones Disponibles</p>
            </div>
            <div class="col-md-3 text-center">
                <h4 class="text-info"><?php echo $totalReservas; ?></h4>
                <p>Reservas Activas</p>
            </div>
        </div>
        
        <?php
        } catch(PDOException $e) {
            echo '<div class="alert alert-danger mt-4">Error al obtener estadísticas: ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>

    <footer class="bg-light mt-5 py-4">
        <div class="container text-center">
            <p class="text-muted">&copy; 2025 Sistema de Gestión de Hoteles. Desarrollado para XAMPP.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

