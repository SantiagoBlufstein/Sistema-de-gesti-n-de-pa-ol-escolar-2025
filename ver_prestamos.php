<?php
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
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
        
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        a:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-list"></i>
            <h2>Préstamos</h2>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ID Herramienta</th>
                    <th>Nombre Solicitante</th>
                    <th>Curso</th>
                    <th>Fecha Salida</th>
                    <th>Fecha Devolucion</th>
                    <th>Estado Prestamo</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id_prestamo, id_herramienta, nombre_solicitante, curso_grupo, fecha_salida, fecha_devolucion, estado_prestamo FROM prestamos ORDER BY id_prestamo ASC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $estado_clase = '';
                        echo "<tr>";
                        echo "<td>" . $row["id_prestamo"] . "</td>";
                        echo "<td>" . $row["id_herramienta"] . "</td>";
                        echo "<td>" . $row["nombre_solicitante"] . "</td>";
                        echo "<td>" . $row["curso_grupo"] . "</td>";
                        echo "<td>" . $row["fecha_salida"] . "</td>";
                        echo "<td>" . $row["fecha_devolucion"] . "</td>";
                        echo "<td class='" . $estado_clase . "'>" . $row["estado_prestamo"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align: center;'>No hay préstamos registrados.</td></tr>";
                }
                $conn->close();
                ?>
            </tbody>
        </table>
        <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Volver al inicio</a>
    </div>
</body>
</html>