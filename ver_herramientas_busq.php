<?php
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Herramientas</title>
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
            max-width: 1200px;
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

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.8rem;
            line-height: 1; 
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        th {
            background-color: #3498db;
            color: white;
        }
        
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        
        tr:hover {
            background-color: #e9f7fe;
        }
        
        a, button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        a:hover, button:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        input {
            height: 42px;
        }
        form {
            display:inline-block;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-toolbox"></i>
            <h2>Inventario de Herramientas</h2>
        </div>

        <form action="ver_herramientas_busq.php" method="POST">
            <input type="text" id="busqid" name="busqid" placeholder="ID de herramienta"required>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <form action="ver_herramientas_busq.php" method="POST">
            <input type="text" id="busqnombre" name="busqnombre" placeholder="Nombre de herramienta"required>
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Marca/Modelo</th>
                    <th>Cantidad disponible</th>
                    <th>Cantidad prestada</th>
                    <th>Cantidad reparacion</th>
                    <th>Cantidad desaparecida</th>
                    <th>Ubicación</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['busqid'])) {
                    $id = preg_replace("/[^a-zA-Z0-9_]/", "", $_POST['busqid']);
                    
                    $sql = "SELECT id_herramienta, nombre, marca_modelo, cant_disponible, cant_prestamo,cant_reparacion,cant_desaparecida, ubicacion FROM herramientas WHERE id_herramienta = $id ORDER BY id_herramienta ASC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["id_herramienta"] . "</td>";
                            echo "<td>" . $row["nombre"] . "</td>";
                            echo "<td>" . $row["marca_modelo"] . "</td>";
                            echo "<td>" . $row["cant_disponible"] . "</td>";
                            echo "<td>" . $row["cant_prestamo"] . "</td>";
                            echo "<td>" . $row["cant_reparacion"] . "</td>";
                            echo "<td>" . $row["cant_desaparecida"] . "</td>";
                            echo "<td>" . $row["ubicacion"] . "</td>";
                            echo "</tr>";
                        } 
                    } else {
                        echo "<tr><td colspan='8' style='text-align: center;'>No hay herramientas registradas en el inventario.</td></tr>";
                    }
                    $conn->close();
                } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['busqnombre'])) {
                    $nombre = preg_replace("/[^a-zA-Z0-9_]/", "", $_POST['busqnombre']);
                    
                    $sql = "SELECT id_herramienta, nombre, marca_modelo, cant_disponible, cant_prestamo,cant_reparacion,cant_desaparecida, ubicacion FROM herramientas WHERE nombre = '$nombre' ORDER BY id_herramienta ASC";
                    $result = $conn->query($sql);
                    
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["id_herramienta"] . "</td>";
                            echo "<td>" . $row["nombre"] . "</td>";
                            echo "<td>" . $row["marca_modelo"] . "</td>";
                            echo "<td>" . $row["cant_disponible"] . "</td>";
                            echo "<td>" . $row["cant_prestamo"] . "</td>";
                            echo "<td>" . $row["cant_reparacion"] . "</td>";
                            echo "<td>" . $row["cant_desaparecida"] . "</td>";
                            echo "<td>" . $row["ubicacion"] . "</td>";
                            echo "</tr>";
                        } 
                    } else {
                        echo "<tr><td colspan='8' style='text-align: center;'>No hay herramientas registradas en el inventario.</td></tr>";
                    }
                    $conn->close();
                } 

                ?>
            </tbody>
        </table>
        <a href="ver_herramientas.php"><i class="fa-solid fa-arrow-left"></i> Ver todas las herramientas</a>
    </div>
</body>
</html>