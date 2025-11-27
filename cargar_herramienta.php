<?php
include 'conexion.php';

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id_herramienta = $_POST['id_herramienta'];
    $nombre = $_POST['nombre'];
    $marca_modelo = $_POST['marca_modelo'];
    $estado = $_POST['estado'];
    $ubicacion = $_POST['ubicacion'];

    if ($estado == 'Disponible') {
        $sql_check = "SELECT cant_disponible FROM herramientas WHERE id_herramienta = ?";
    } elseif ($estado == 'En préstamo') {
        $sql_check = "SELECT cant_prestamo FROM herramientas WHERE id_herramienta = ?";
    } elseif ($estado == 'En reparación') {
        $sql_check = "SELECT cant_reparacion FROM herramientas WHERE id_herramienta = ?";
    } else {
        $sql_check = "SELECT cant_desaparecida FROM herramientas WHERE id_herramienta = ?";
    }

    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $id_herramienta);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {

        $stmt_check->bind_result($cant_actual);
        $stmt_check->fetch();
        
        $nuevo_cant = $cant_actual + 1;
        
        if ($estado == 'Disponible') {
            $sql_update = "UPDATE herramientas SET cant_disponible = ? WHERE id_herramienta = ?";
        } elseif ($estado == 'En préstamo') {
            $sql_update = "UPDATE herramientas SET cant_prestamo = ? WHERE id_herramienta = ?";
        } elseif ($estado == 'En reparación') {
            $sql_update = "UPDATE herramientas SET cant_reparacion = ? WHERE id_herramienta = ?";
        } else {
            $sql_update = "UPDATE herramientas SET cant_desaparecida = ? WHERE id_herramienta = ?";
        }

        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("ii", $nuevo_cant, $id_herramienta);
        
        if ($stmt_update->execute()) {
            $mensaje = "<p style='color: green; font-weight: bold;'>¡Cantidad de herramienta actualizada exitosamente!</p>";
        } else {
            $mensaje = "<p style='color: red; font-weight: bold;'>Error al actualizar la cantidad: </p>" . $stmt_update->error;
        }
        
        $stmt_update->close();
    } else {

        $sql_insert = "INSERT INTO herramientas (id_herramienta, nombre, marca_modelo, cant_disponible, cant_prestamo,cant_reparacion,cant_desaparecida, ubicacion) VALUES (?, ?, ?, ?, ?, 1)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("issss", $id_herramienta, $nombre, $marca_modelo, $estado, $ubicacion);
        
        if ($stmt_insert->execute()) {
            $mensaje = "<p style='color: green; font-weight: bold;'>¡Herramienta cargada exitosamente!</p>";
        } else {
            $mensaje = "<p style='color: red; font-weight: bold;'>Error al cargar la herramienta: </p>" . $stmt_insert->error;
        }
        
        $stmt_insert->close();
    }

    $stmt_check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargar Nueva Herramienta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-color: #f0f4f8;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .container {
            text-align: center;
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .logo i {
            font-size: 2.5rem;
            color: #3498db;
            line-height: 1;
        }

        h1, h2 {
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1;
        }
        
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
            text-align: left;
        }
        
        label {
            font-weight: bold;
            color: #2c3e50;
        }
        
        input, select {
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background-color: #f8fafc;
            font-size: 1em;
        }
        
        button, a {
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        button:hover, a:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .mensaje {
            margin-top: 20px;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-plus-circle"></i>
            <h2>Cargar Nueva Herramienta</h2>
        </div>
        
        <form method="POST" action="cargar_herramienta.php">
            <label for="id_herramienta">ID de la Herramienta:</label>
            <input type="number" id="id_herramienta" name="id_herramienta" required>

            <label for="nombre">Nombre de la Herramienta:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="marca_modelo">Marca y Modelo:</label>
            <input type="text" id="marca_modelo" name="marca_modelo">

            <label for="estado">Estado:</label>
            <select id="estado" name="estado" required>
                <option value="Disponible">Disponible</option>
                <option value="En reparación">En reparación</option>
                <option value="Desaparecida">Desaparecida</option>
            </select>

            <label for="ubicacion">Ubicación en el Pañol:</label>
            <input type="text" id="ubicacion" name="ubicacion" required>

            <button type="submit">Cargar Herramienta</button>
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>