<?php
// fibonacci.php - Calcula la serie Fibonacci
include 'config.php';

// Función para calcular Fibonacci
function calcularFibonacci($n) {
    if ($n <= 0) {
        return [];
    }
    if ($n == 1) {
        return [0];
    }
    if ($n == 2) {
        return [0, 1];
    }
    
    $fibonacci = [0, 1];
    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i-1] + $fibonacci[$i-2];
    }
    return $fibonacci;
}

// Procesar el formulario
$numero = '';
$resultado = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $numero = $_POST['numero'];
    
    if ($numero >= 0 && $numero <= 30) {
        $resultado = calcularFibonacci($numero);
        
        // Guardar en la base de datos (opcional)
        $serie_texto = implode(', ', $resultado);
        $stmt = $conexion->prepare("INSERT INTO fibonacci_calculos (numero, serie) VALUES (?, ?)");
        $stmt->bind_param("is", $numero, $serie_texto);
        $stmt->execute();
        $stmt->close();
        
        $mensaje = "Serie Fibonacci calculada y guardada";
    } else {
        $error = "Error: El numero debe estar entre 0 y 30";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serie Fibonacci - Miguel Angel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        .rama {
            background-color: #ff9800;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .form {
            margin: 20px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .input-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #ff9800;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .btn:hover {
            background-color: #e68900;
        }
        .resultado {
            background-color: #fff3e0;
            border: 1px solid #ff9800;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .resultado h3 {
            margin-top: 0;
            color: #e68900;
        }
        .serie {
            font-size: 18px;
            font-weight: bold;
            color: #d32f2f;
            word-wrap: break-word;
        }
        .error {
            background-color: #ffebee;
            border: 1px solid #f44336;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #c62828;
            text-align: center;
        }
        .mensaje {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
            color: #856404;
            text-align: center;
        }
        .btn-volver {
            background-color: #6c757d;
            margin-top: 10px;
        }
        .btn-volver:hover {
            background-color: #545b62;
        }
        .info {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="rama">RAMA: web1 - NUEVA FUNCIONALIDAD: FIBONACCI</div>
        <h1>SERIE FIBONACCI</h1>
        <h2>Miguel Angel Izquierdo</h2>
        
        <div class="info">
            <p><strong>¿Qué es la serie Fibonacci?</strong></p>
            <p>Es una secuencia infinita de numeros naturales que comienza con 0 y 1, y cada siguiente termino es la suma de los dos anteriores.</p>
            <p><strong>Ejemplo:</strong> 0, 1, 1, 2, 3, 5, 8, 13, 21, 34, ...</p>
        </div>
        
        <div class="form">
            <form method="POST">
                <div class="input-group">
                    <label>Ingrese el numero de terminos (1 - 30):</label>
                    <input type="number" name="numero" required min="1" max="30" step="1" value="<?php echo $numero; ?>">
                </div>
                <button type="submit" class="btn">Calcular Fibonacci</button>
            </form>
        </div>
        
        <?php if($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <?php if($resultado): ?>
            <div class="resultado">
                <h3>RESULTADO</h3>
                <p>Los primeros <strong><?php echo $numero; ?></strong> terminos de la serie Fibonacci son:</p>
                <p class="serie"><?php echo implode(' → ', $resultado); ?></p>
            </div>
        <?php endif; ?>
        
        <a href="index.html" class="btn btn-volver">Volver al Inicio</a>
    </div>
</body>
</html>
