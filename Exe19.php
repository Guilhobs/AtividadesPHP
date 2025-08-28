<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Matriz 5x5 - Diagonal Principal</title>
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
            margin: 3px;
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
        table {
            border-collapse: collapse;
            margin: 10px auto;
        }
        td {
            border: 1px solid #333;
            padding: 8px 12px;
        }
    </style>
</head>
<body>

<h2>Matriz 5x5</h2>
<form method="post">
    <?php

    for ($i = 0; $i < 5; $i++) {
        for ($j = 0; $j < 5; $j++) {
            echo "<input type='number' name='matriz[$i][$j]' required>";
        }
        echo "<br>";
    }
    ?>
    <input type="submit" value="Exibir Diagonal Principal">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matriz = $_POST['matriz'];

    echo "<div class='resultado'>";
    echo "<h3>Matriz 5x5:</h3>";
    echo "<table>";
    for ($i = 0; $i < 5; $i++) {
        echo "<tr>";
        for ($j = 0; $j < 5; $j++) {
            echo "<td>" . $matriz[$i][$j] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<h3>Diagonal Principal:</h3>";
    $diagonal = [];
    for ($i = 0; $i < 5; $i++) {
        $diagonal[] = $matriz[$i][$i];
    }
    echo implode(", ", $diagonal);
    echo "</div>";
}
?>

</body>
</html>
