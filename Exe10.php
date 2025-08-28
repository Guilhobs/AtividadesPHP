<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma de Positivos e Contagem de Negativos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f0f0f0;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }
        input[type="number"] {
            width: 60px;
            margin: 5px;
        }
        input[type="submit"] {
            margin-top: 10px;
            padding: 10px 20px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>

<h2>Informe 20 números</h2>
<form method="post">
    <?php
    
    for ($i = 1; $i <= 20; $i++) {
        echo "<input type='number' name='numeros[]' required>";
    }
    ?>
    <br>
    <input type="submit" value="Calcular">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = $_POST['numeros'];
    $somaPositivos = 0;
    $contadorNegativos = 0;

    foreach ($numeros as $num) {
        if ($num > 0) {
            $somaPositivos += $num;
        } elseif ($num < 0) {
            $contadorNegativos++;
        }
    }

    echo "<h2>Resultado:</h2>";
    echo "Soma dos números positivos: $somaPositivos<br>";
    echo "Quantidade de números negativos: $contadorNegativos";
}
?>

</body>
</html>
