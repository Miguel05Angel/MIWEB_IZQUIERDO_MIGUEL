cat > factorial.php << 'EOF'
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factorial - Miguel Angel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>🔢 CALCULAR FACTORIAL</h1>
        
        <form method="POST" class="form">
            <div class="input-group">
                <label>Número:</label>
                <input type="number" name="numero" required min="0" step="1">
            </div>
            
            <button type="submit" class="btn">Calcular Factorial</button>
        </form>
        
        <?php
        function factorial($n) {
            if ($n <= 1) {
                return 1;
            }
            return $n * factorial($n - 1);
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $numero = $_POST['numero'];
            $resultado = factorial($numero);
            
            echo "<div class='resultado'>";
            echo "<h3>📊 RESULTADO:</h3>";
            echo "<p>$numero! = <strong>$resultado</strong></p>";
            echo "</div>";
        }
        ?>
        
        <a href="index.html" class="btn btn-back">← Volver al Inicio</a>
    </div>
</body>
</html>
EOF