<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suma de 2 Números - Miguel Angel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>➕ "Resta 2 Numero ( esto e smodificado)"</h1>
        
        <form method="POST" class="form">
            <div class="input-group">
                <label>Número 1:</label>
                <input type="number" name="num1" required step="any">
            </div>
            
            <div class="input-group">
                <label>Número 2:</label>
                <input type="number" name="num2" required step="any">
            </div>
            
            <button type="submit" class="btn">Calcular Suma</button>
        </form>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $num1 = $_POST['num1'];
            $num2 = $_POST['num2'];
            $resultado = $num1 + $num2;
            
            echo "<div class='resultado'>";
            echo "<h3>📊 RESULTADO:</h3>";
            echo "<p>$num1 + $num2 = <strong>$resultado</strong></p>";
            echo "</div>";
        }
        ?>
        
        <a href="index.html" class="btn btn-back">← Volver al Inicio</a>
    </div>
</body>
</html>
