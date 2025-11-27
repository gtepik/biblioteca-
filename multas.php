<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f8ff;
            font-family: Arial;
        }
        .card {
            margin-top: 40px;
            border-radius: 12px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow p-4">
        <h2 class="text-center mb-4"> Multas de Biblioteca</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Cantidad de libros atrasados:</label>
                <input type="number" name="libros" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Días de retraso:</label>
                <input type="number" name="dias" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="descuento" value="1">
                <label class="form-check-label">
                    Aplicar descuento 20% (si devolvió todos los libros el mismo día)
                </label>
            </div>
            <button class="btn btn-primary w-100" type="submit">Calcular Multa</button>
        </form>
        <hr>
        <?php
        if ($_POST) { 
            $libros = $_POST['libros'];
            $dias = $_POST['dias'];
                      
            $multaBase = 5 * $libros;           
            $recargo = 2 * $dias * $libros;     
            $total = $multaBase + $recargo;

            if (isset($_POST['descuento'])) {
                $total = $total * 0.80; 
            }

            echo "<h4 class='mt-3'>Resultado:</h4>";
            echo "<p>Multa base: <strong>$" . $multaBase . "</strong></p>";
            echo "<p>Recargo: <strong>$" . $recargo . "</strong></p>";

            if (isset($_POST['descuento'])) {
                echo "<p>Descuento aplicado: <strong>20%</strong></p>";
            }

            echo "<h3 class='text-success'>Total a pagar: $" . $total . "</h3>";
        }
        ?>

    </div>
</div>

</body>
</html>
