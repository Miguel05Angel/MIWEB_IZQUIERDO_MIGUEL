<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Factorial</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f0f0f0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .form {
            margin: 20px 0;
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
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-back {
            background-color: #6c757d;
            margin-top: 10px;
        }
        .btn-back:hover {
            background-color: #545b62;
        }
        .resultado {
            background-color: #e8f5e9;
            border: 1px solid #4caf50;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            text-align: center;
        }
        .resultado h3 {
            margin-top: 0;
            color: #2e7d32;
        }
        .resultado strong {
            font-size: 24px;
            color: #d32f2f;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>CALCULAR FACTORIAL</h1>
        
        <form method="POST" class="form">
            <div class="input-group">
                <label>Numero:</label>
                <input type="number" name="numero" required min="0" max="20" step="1">
                <small style="color: #666;">Ingrese un numero entre 0 y 20</small>
            </div>
            
            <button type="submit" class="btn">Calcular Factorial</button>
        </form>
        
        <?php
        function factorial($n) {
            if ($n == 0) {
                return 1;
            }
            $resultado = 1;
            for ($i = 1; $i <= $n; $i++) {
                $resultado = $resultado * $i;
            }
            return $resultado;
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $numero = $_POST['numero'];
            
            if ($numero >= 0 && $numero <= 20) {
                $resultado = factorial($numero);
                echo '<div class="resultado">';
                echo '<h3>RESULTADO</h3>';
                echo '<p>' . $numero . '! = <strong>' . $resultado . '</strong></p>';
                echo '</div>';
            } else {
                echo '<div class="error">';
                echo '<p>Error: El numero debe estar entre 0 y 20</p>';
                echo '</div>';
            }
        }
        ?>
        
        <a href="index.html" class="btn btn-back">Volver al Inicio</a>
    </div>
</body>
</html>