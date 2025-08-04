<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes - Sistema de Hoteles</title>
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
                        <a class="nav-link active" href="clientes.php">Clientes</a>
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
        <h1>Gestión de Clientes</h1>
        
        <?php
        require_once 'config.php';
        
        // Procesar formulario de nuevo cliente
        if ($_POST && isset($_POST['action']) && $_POST['action'] == 'add') {
            try {
                // Insertar cliente
                $stmt = $pdo->prepare("INSERT INTO cliente (identificacion, nombreCliente, segundosNombreCliente, apellidoCliente, segundosApellidosCliente) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['identificacion'], 
                    $_POST['nombre'], 
                    $_POST['segundo_nombre'] ?: null, 
                    $_POST['apellido'], 
                    $_POST['segundo_apellido'] ?: null
                ]);
                
                // Si es particular, insertar en tabla particular
                if ($_POST['tipo_cliente'] == 'particular') {
                    $stmt = $pdo->prepare("INSERT INTO particular (fkeldCliente, metodoParticular) VALUES (?, ?)");
                    $stmt->execute([$_POST['identificacion'], $_POST['metodo_particular']]);
                }
                
                // Si es agencia, insertar en tabla agencia
                if ($_POST['tipo_cliente'] == 'agencia') {
                    $stmt = $pdo->prepare("INSERT INTO agencia (nombreAgencia, fkeldCliente) VALUES (?, ?)");
                    $stmt->execute([$_POST['nombre_agencia'], $_POST['identificacion']]);
                }
                
                echo '<div class="alert alert-success">Cliente agregado exitosamente.</div>';
            } catch(PDOException $e) {
                echo '<div class="alert alert-danger">Error al agregar cliente: ' . $e->getMessage() . '</div>';
            }
        }
        ?>

        <!-- Formulario para agregar cliente -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Agregar Nuevo Cliente</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="clienteForm">
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="identificacion" class="form-label">Identificación</label>
                            <input type="text" class="form-control" id="identificacion" name="identificacion" required>
                        </div>
                        <div class="col-md-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="col-md-3">
                            <label for="segundo_nombre" class="form-label">Segundo Nombre</label>
                            <input type="text" class="form-control" id="segundo_nombre" name="segundo_nombre">
                        </div>
                        <div class="col-md-3">
                            <label for="apellido" class="form-label">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido" required>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <label for="segundo_apellido" class="form-label">Segundo Apellido</label>
                            <input type="text" class="form-control" id="segundo_apellido" name="segundo_apellido">
                        </div>
                        <div class="col-md-3">
                            <label for="tipo_cliente" class="form-label">Tipo de Cliente</label>
                            <select class="form-control" id="tipo_cliente" name="tipo_cliente" required onchange="toggleClienteFields()">
                                <option value="">Seleccionar...</option>
                                <option value="particular">Particular</option>
                                <option value="agencia">Agencia</option>
                            </select>
                        </div>
                        <div class="col-md-3" id="metodo_particular_div" style="display: none;">
                            <label for="metodo_particular" class="form-label">Método de Pago</label>
                            <input type="text" class="form-control" id="metodo_particular" name="metodo_particular">
                        </div>
                        <div class="col-md-3" id="nombre_agencia_div" style="display: none;">
                            <label for="nombre_agencia" class="form-label">Nombre de la Agencia</label>
                            <input type="text" class="form-control" id="nombre_agencia" name="nombre_agencia">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Agregar Cliente</button>
                </form>
            </div>
        </div>

        <!-- Lista de clientes -->
        <div class="card">
            <div class="card-header">
                <h5>Lista de Clientes</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Identificación</th>
                                <th>Nombre Completo</th>
                                <th>Tipo</th>
                                <th>Información Adicional</th>
                                <th>Reservas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            try {
                                $stmt = $pdo->query("
                                    SELECT c.identificacion, c.nombreCliente, c.segundosNombreCliente, 
                                           c.apellidoCliente, c.segundosApellidosCliente,
                                           p.metodoParticular,
                                           a.nombreAgencia,
                                           COUNT(r.idReserva) as totalReservas
                                    FROM cliente c 
                                    LEFT JOIN particular p ON c.identificacion = p.fkeldCliente
                                    LEFT JOIN agencia a ON c.identificacion = a.fkeldCliente
                                    LEFT JOIN reserva r ON c.identificacion = r.fkeldCliente
                                    GROUP BY c.identificacion
                                ");
                                
                                while ($row = $stmt->fetch()) {
                                    $nombreCompleto = $row['nombreCliente'] . 
                                        ($row['segundosNombreCliente'] ? ' ' . $row['segundosNombreCliente'] : '') . 
                                        ' ' . $row['apellidoCliente'] . 
                                        ($row['segundosApellidosCliente'] ? ' ' . $row['segundosApellidosCliente'] : '');
                                    
                                    $tipo = $row['metodoParticular'] ? 'Particular' : ($row['nombreAgencia'] ? 'Agencia' : 'No especificado');
                                    $infoAdicional = $row['metodoParticular'] ?: $row['nombreAgencia'] ?: '-';
                                    
                                    echo "<tr>";
                                    echo "<td>{$row['identificacion']}</td>";
                                    echo "<td>{$nombreCompleto}</td>";
                                    echo "<td>{$tipo}</td>";
                                    echo "<td>{$infoAdicional}</td>";
                                    echo "<td>{$row['totalReservas']}</td>";
                                    echo "</tr>";
                                }
                            } catch(PDOException $e) {
                                echo '<tr><td colspan="5" class="text-danger">Error al cargar clientes: ' . $e->getMessage() . '</td></tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleClienteFields() {
            const tipo = document.getElementById('tipo_cliente').value;
            const metodoDiv = document.getElementById('metodo_particular_div');
            const agenciaDiv = document.getElementById('nombre_agencia_div');
            
            if (tipo === 'particular') {
                metodoDiv.style.display = 'block';
                agenciaDiv.style.display = 'none';
            } else if (tipo === 'agencia') {
                metodoDiv.style.display = 'none';
                agenciaDiv.style.display = 'block';
            } else {
                metodoDiv.style.display = 'none';
                agenciaDiv.style.display = 'none';
            }
        }
    </script>
</body>
</html>

