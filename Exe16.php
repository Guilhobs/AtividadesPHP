<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Números Pares e Ímpares</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f0f0f0;
            text-align: center;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }
        input[type="number"] {
            width: 60px;
            margin: 5px;
            padding: 5px;
        }
        input[type="submit"] {
            margin-top: 10px;
            padding: 5px 15px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .resultado {
            margin-top: 20px;
            background-color: #fff;
            display: inline-block;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 1px 1px 5px rgba(0,0,0,0.2);
            font-size: 16px;
            text-align: left;
        }
    </style>
</head>
<body>

<h2>Digite 15 números inteiros</h2>
<form method="post">
    <?php
    
    for ($i = 1; $i <= 15; $i++) {
        echo "<input type='number' name='numeros[]' required>";
    }
    ?>
    <br>
    <input type="submit" value="Verificar Par ou Ímpar">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = $_POST['numeros'];
    echo "<div class='resultado'>";
    echo "<h3>Resultado:</h3>";

    foreach ($numeros as $num) {
        $tipo = ($num % 2 == 0) ? "Par" : "Ímpar";
        echo "Número $num: $tipo<br>";
    }

    echo "</div>";
}
?>

</body>
</html>
