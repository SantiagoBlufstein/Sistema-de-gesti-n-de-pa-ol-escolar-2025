<?php
include 'conexion.php';
$mensaje = '';

$cantidad_herramientas = 0;
$nombre_solicitante = '';
$curso_grupo = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['cantidad_herramientas']) && !isset($_POST['procesar_devolucion'])) {
        $cantidad_herramientas = (int)$_POST['cantidad_herramientas'];
        $nombre_solicitante = $_POST['nombre_solicitante'];
        $curso_grupo = $_POST['curso_grupo'];
        
        if ($cantidad_herramientas <= 0) {
            $mensaje = "<p class='mensaje error'>❌ Debes ingresar una cantidad válida de herramientas.</p>";
            $cantidad_herramientas = 0;
        }
    }
    
    if (isset($_POST['procesar_devolucion'])) {
        $nombre_solicitante = $_POST['nombre_solicitante'];
        $curso_grupo = $_POST['curso_grupo'];
        $cantidad_herramientas = (int)$_POST['cantidad_herramientas'];
        $fecha_devolucion = date('Y-m-d H:i:s');
        
        $errores = [];
        $devoluciones_exitosas = 0;
        
        $conn->begin_transaction();
        
        try {
            for ($i = 1; $i <= $cantidad_herramientas; $i++) {
                $id_herramienta = $_POST["id_herramienta_$i"] ?? '';
                $estado_prestamo = $_POST["estado_prestamo_$i"]; 
                
                if (empty($id_herramienta)) {
                    $errores[] = "Falta el ID de la herramienta #$i";
                    continue;
                }
                
                $sql_check = "SELECT cant_prestamo, cant_disponible,cant_reparacion, cant_desaparecida FROM herramientas WHERE id_herramienta = ?";
                $stmt_check = $conn->prepare($sql_check);
                $stmt_check->bind_param("i", $id_herramienta);
                $stmt_check->execute();
                $result_check = $stmt_check->get_result();

                if ($result_check->num_rows > 0) {
                    $row = $result_check->fetch_assoc();
                    $cant_prestamo = $row['cant_prestamo'];
                    $cant_disponible = $row['cant_disponible'];
                    $cant_reparacion = $row['cant_reparacion'];
                    $cant_desaparecida = $row['cant_desaparecida'];

                    if ($cant_prestamo > 0) {
                        $fecha_salida = date('Y-m-d H:i:s');
                        $estado_formulario = $_POST["estado_prestamo_$i"]; 

                        $sql_prestamo = "INSERT INTO prestamos (id_herramienta, nombre_solicitante, curso_grupo, fecha_salida, estado_prestamo) VALUES (?, ?, ?, ?, ?)";
                        $stmt_prestamo = $conn->prepare($sql_prestamo);
                        $stmt_prestamo->bind_param("issss", $id_herramienta, $nombre_solicitante, $curso_grupo, $fecha_salida, $estado_formulario);

                        
                        if (!$stmt_prestamo->execute()) {
                            throw new Exception("Error al insertar la devolución para herramienta #$i");
                        }

                        if ($estado_prestamo == 'Devuelto con daños') {
                            $nuevo_cant_prestamo = $cant_prestamo - 1;
                            $nuevo_cant_reparacion = $cant_reparacion + 1;
                            $sql_update = "UPDATE herramientas SET cant_prestamo = ?, cant_reparacion = ? WHERE id_herramienta = ?";
                            $stmt_update = $conn->prepare($sql_update);
                            $stmt_update->bind_param("iii", $nuevo_cant_prestamo, $nuevo_cant_reparacion, $id_herramienta);
                        } else if ($estado_prestamo == 'Desaparecida') {
                            $nuevo_cant_prestamo = $cant_prestamo - 1;
                            $nuevo_cant_desaparecida = $cant_desaparecida + 1;
                            $sql_update = "UPDATE herramientas SET cant_prestamo = ?, cant_desaparecida = ? WHERE id_herramienta = ?";
                            $stmt_update = $conn->prepare($sql_update);
                            $stmt_update->bind_param("iii", $nuevo_cant_prestamo, $nuevo_cant_desaparecida, $id_herramienta);
                        } else {
                            $nuevo_cant_prestamo = $cant_prestamo - 1;
                            $nuevo_cant_disponible = $cant_disponible + 1;
                            $sql_update = "UPDATE herramientas SET cant_prestamo = ?, cant_disponible = ? WHERE id_herramienta = ?";
                            $stmt_update = $conn->prepare($sql_update);
                            $stmt_update->bind_param("iii", $nuevo_cant_prestamo, $nuevo_cant_disponible, $id_herramienta);
                        }
                        
                        if (!$stmt_update->execute()) {
                            throw new Exception("Error al actualizar herramienta #$i");
                        }

                        $devoluciones_exitosas++;
                    } else {
                        $errores[] = "La herramienta #$i no está en prestamo." ;
                    }
                } else {
                    $errores[] = "Error: El ID de la herramienta #$i no existe en el inventario.";
                }
                
                $stmt_check->close();
            }
            
            if (empty($errores)) {
                $conn->commit();
                $mensaje = "<p class='mensaje exito'>✅ Devolución registrada exitosamente para $devoluciones_exitosas herramienta(s).</p>";
                $cantidad_herramientas = 0;
                $nombre_solicitante = '';
                $curso_grupo = '';
            } else {
                $conn->rollback();
                $mensaje = "<p class='mensaje error'>❌ Se encontraron errores:<br>" . implode("<br>", $errores) . "</p>";
            }
            
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $mensaje = "<p class='mensaje error'>❌ Error al registrar la devolución: " . $e->getMessage() . "</p>";
        }
        
        $conn->close();
    }
}

if (isset($_POST['cantidad_herramientas']) && !isset($_POST['procesar_devolucion'])) {
    $cantidad_herramientas = (int)$_POST['cantidad_herramientas'];
    $nombre_solicitante = $_POST['nombre_solicitante'];
    $curso_grupo = $_POST['curso_grupo'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Devolver Herramienta</title>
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
            font-weight: bold;
        }
        
        .mensaje.exito { 
            color: green; 
            background-color: #e8f5e8;
            border: 1px solid green;
        }
        
        .mensaje.error { 
            color: red; 
            background-color: #ffe8e8;
            border: 1px solid red;
        }
        
        .herramienta-item {
            border: 1px solid #3498db;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-undo"></i>
            <h2>Devolver Herramienta</h2>
        </div>
        
        <form method="POST" action="devolver.php">
            <label for="nombre_solicitante">Nombre del Solicitante:</label>
            <input type="text" id="nombre_solicitante" name="nombre_solicitante" value="<?php echo htmlspecialchars($nombre_solicitante); ?>" required>

            <label for="curso_grupo">Curso/Grupo:</label>
            <input type="text" id="curso_grupo" name="curso_grupo" value="<?php echo htmlspecialchars($curso_grupo); ?>">

            <label for="cantidad_herramientas">¿Cuántas herramientas vas a devolver?</label>
            <input type="number" id="cantidad_herramientas" name="cantidad_herramientas" min="1" value="<?php echo $cantidad_herramientas > 0 ? $cantidad_herramientas : ''; ?>" required>
            
            <?php if ($cantidad_herramientas > 0): ?>
                <?php for ($i = 1; $i <= $cantidad_herramientas; $i++): ?>
                    <div class="herramienta-item">
                        <label for="id_herramienta_<?php echo $i; ?>">ID de la Herramienta #<?php echo $i; ?>:</label>
                        <input type="number" id="id_herramienta_<?php echo $i; ?>" name="id_herramienta_<?php echo $i; ?>" required>

                        <label for="estado_prestamo_<?php echo $i; ?>">Estado de la herramienta #<?php echo $i; ?>:</label>
                        <select id="estado_prestamo_<?php echo $i; ?>" name="estado_prestamo_<?php echo $i; ?>" required>
                            <option value="Devuelto">Devuelto</option>
                            <option value="Devuelto con daños">Devuelto con daños</option>
                            <option value="Desaparecida">Desaparecida</option>
                        </select>
                    </div>
                <?php endfor; ?>
                
                <input type="hidden" name="procesar_devolucion" value="1">
                <button type="submit">Devolver Herramientas</button>
            <?php else: ?>
                <button type="submit">Continuar</button>
            <?php endif; ?>
            
            <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
        </form>

        <?php if ($mensaje): ?>
            <div class="mensaje <?php echo strpos($mensaje, '✅') !== false ? 'exito' : 'error'; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>