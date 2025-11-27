<?php
include 'conexion.php';
$mensaje = '';

$cantidad_herramientas = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cantidad_herramientas = isset($_POST['cantidad_herramientas']) ? (int)$_POST['cantidad_herramientas'] : 0;
    
    if (isset($_POST['procesar_disponible'])) {
        
        $errores = [];
        $disponibles_exitosos = 0;
        $conn->begin_transaction();

        try {
            for ($i = 1; $i <= $cantidad_herramientas; $i++) {
                $id_herramienta = $_POST["id_herramienta_$i"] ?? '';
                
                if (empty($id_herramienta)) {
                    $errores[] = "Falta el ID de la herramienta #$i";
                    continue;
                }
                
                $sql_check = "SELECT cant_disponible, cant_reparacion FROM herramientas WHERE id_herramienta = ?";
                $stmt_check = $conn->prepare($sql_check);
                $stmt_check->bind_param("i", $id_herramienta);
                $stmt_check->execute();
                $result_check = $stmt_check->get_result();

                if ($result_check->num_rows > 0) {
                    $row = $result_check->fetch_assoc();
                    $cant_disponible = $row['cant_disponible'];
                    $cant_reparacion = $row['cant_reparacion'];

                    if ($cant_reparacion > 0) {
            
                        $nuevo_cant_disponible = $cant_disponible + 1;
                        $nuevo_cant_reparacion = $cant_reparacion - 1;
                        
                        $sql_update = "UPDATE herramientas SET cant_disponible = ?, cant_reparacion = ? WHERE id_herramienta = ?";
                        $stmt_update = $conn->prepare($sql_update);
                        $stmt_update->bind_param("iii", $nuevo_cant_disponible, $nuevo_cant_reparacion, $id_herramienta);
                        
                        if (!$stmt_update->execute()) {
                            throw new Exception("Error al actualizar herramienta #$i");
                        }

                        $disponibles_exitosos++;
                    } else {
                        $errores[] = "La herramienta #$i no está en reparación." ;
                    }
                } else {
                    $errores[] = "Error: El ID de la herramienta #$i no existe en el inventario.";
                }
                
                $stmt_check->close();
            }

            if (empty($errores)) {
                $conn->commit();
                $mensaje = "<p class='mensaje exito'>✅ Reparación registrada exitosamente para $disponibles_exitosos herramienta(s).</p>";
                
                $cantidad_herramientas = 0;
    
            } else {
                $conn->rollback();
                $mensaje = "<p class='mensaje error'>❌ Se encontraron errores:<br>" . implode("<br>", $errores) . "</p>";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $mensaje = "<p class='mensaje error'>❌ Error al registrar la reparación: " . $e->getMessage() . "</p>";
        }
    } else {
        if ($cantidad_herramientas <= 0) {
            $mensaje = "<p class='mensaje error'>❌ Debes ingresar una cantidad válida de herramientas.</p>";
            $cantidad_herramientas = 0;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reparar Herramienta</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-wrench"></i>
            <h2>Reparar Herramienta</h2>
        </div>
        
        <form method="POST" action="reparar.php">
            <label for="cantidad_herramientas">¿Cuántas herramientas?</label>
            <input type="number" id="cantidad_herramientas" name="cantidad_herramientas" min="1" value="<?php echo $cantidad_herramientas > 0 ? $cantidad_herramientas : ''; ?>" required>
            
            <?php if ($cantidad_herramientas > 0): ?>
                <input type="hidden" name="cantidad_herramientas" value="<?php echo $cantidad_herramientas; ?>">
                
                <?php for ($i = 1; $i <= $cantidad_herramientas; $i++): ?>
                    <label for="id_herramienta_<?php echo $i; ?>">ID de la Herramienta #<?php echo $i; ?>:</label>
                    <input type="number" id="id_herramienta_<?php echo $i; ?>" name="id_herramienta_<?php echo $i; ?>" required min="1">
                <?php endfor; ?>
                
                <input type="hidden" name="procesar_disponible" value="1">
                <button type="submit">Registrar Reparación</button>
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