<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Números entre 100 e 200</title>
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
            padding: 5px;
            width: 100px;
            margin-right: 10px;
        }
        input[type="submit"] {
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
        }
    </style>
</head>
<body>

<h2>Digite números (0 para encerrar)</h2>
<form method="post">
    <input type="number" name="numero" required>
    <input type="submit" value="Adicionar">
</form>

<?php
session_start();


if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 0;
}


if (!isset($_SESSION['numeros'])) {
    $_SESSION['numeros'] = [];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = intval($_POST['numero']);

    if ($num == 0) {
        echo "<div class='resultado'>";
        echo "<h3>Resultado final:</h3>";
        echo "Quantidade de números entre 100 e 200: " . $_SESSION['contador'];
        echo "</div>";

    
        session_destroy();
    } else {
        $_SESSION['numeros'][] = $num;
        if ($num >= 100 && $num <= 200) {
            $_SESSION['contador']++;
        }
        echo "<div class='resultado'>";
        echo "Número $num adicionado. Total atual de números entre 100 e 200: " . $_SESSION['contador'];
        echo "</div>";
    }
}
?>

</body>
</html>
