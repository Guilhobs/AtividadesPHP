<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Números Não Comuns</title>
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

<h2>Digite 10 números para cada vetor</h2>
<form method="post">
    <h3>Vetor 1:</h3>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<input type='number' name='vetor1[]' required>";
    }
    ?>
    <h3>Vetor 2:</h3>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo "<input type='number' name='vetor2[]' required>";
    }
    ?>
    <br>
    <input type="submit" value="Gerar Vetor Não Comum">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vetor1 = $_POST['vetor1'];
    $vetor2 = $_POST['vetor2'];

    $naoComum = [];

    foreach ($vetor1 as $num) {
        if (!in_array($num, $vetor2)) {
            $naoComum[] = $num;
        }
    }

    foreach ($vetor2 as $num) {
        if (!in_array($num, $vetor1)) {
            $naoComum[] = $num;
        }
    }

    echo "<div class='resultado'>";
    echo "<h3>Vetor dos números não comuns:</h3>";
    echo implode(", ", $naoComum);
    echo "</div>";
}
?>

</body>
</html>
