<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pañol Escolar - Sistema de Gestión de Herramientas</title>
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
            padding-bottom: 10px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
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
        }
        
        h1 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        
        .subtitle {
            color: #34495e;
            margin-bottom: 30px;
            font-size: 1.1rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .menu-list {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: space-between;
            gap: 40px;
        }
        
        .menu-list li {
            margin: 15px 0;
        }
        
        .menu-list a {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #3498db;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 1.05em;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            text-align: left;
        }
        
        .menu-list a:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .menu-column {
            flex: 1;
            min-width: 200px;
            padding: 30px;
            border: 2px solid #3498db;
            border-radius: 10px;
            background-color: #f8fafc;
        }
        
        .menu-column h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .menu-column h2 i {
            color: #3498db;
        }
        
        @media (max-width: 768px) {
            .menu-list {
                flex-direction: column;
                gap: 20px;
            }
            
            .container {
                padding: 25px;
            }
            
            h1 {
                font-size: 1.7rem;
            }
        }

        footer {
            color:#CECECE;
            padding-top: 10px;
            text-align: end;
        }
    </style>
</head>
<body>
    
    <div class="container">
    <img src="Imagenes/logo escuela.png" width="100px">
        <div class="logo">
            <i class="fas fa-tools"></i>
            <h1>Sistema de Gestión de Herramientas</h1>
        </div>
        <p class="subtitle">Selecciona una opción para continuar con la gestión del pañol escolar</p>
        
        <ul class="menu-list">
            <div class="menu-column">
                <h2><i class="fas fa-eye"></i> Visualización</h2>
                <li><a href="ver_prestamos.php"><i class="fas fa-list"></i> Ver Préstamos</a></li>
                <li><a href="ver_herramientas.php"><i class="fas fa-toolbox"></i> Ver Inventario de Herramientas</a></li>
            </div>
            <div class="menu-column">
                <h2><i class="fas fa-cogs"></i> Acciones</h2>
                <li><a href="cargar_herramienta.php"><i class="fas fa-plus-circle"></i> Cargar Nueva Herramienta</a></li>
                <li><a href="prestar.php"><i class="fas fa-hand-holding"></i> Registrar Préstamo de Herramienta</a></li>
                <li><a href="devolver.php"><i class="fas fa-undo"></i> Devolver Herramienta</a></li>
                <li><a href="reparar.php"><i class="fas fa-wrench"></i> Reparar Herramienta</a></li>
            </div>
            
        </ul>
        <footer>Yazmin Silva y Santiago Blufstein 6°2 2025</footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuItems = document.querySelectorAll('.menu-list a');
            
            menuItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
