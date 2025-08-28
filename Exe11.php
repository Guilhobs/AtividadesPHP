<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Tabuada em PHP</title>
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
            width: 100px;
            padding: 5px;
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
        .tabuada {
            margin-top: 20px;
            background-color: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 1px 1px 5px rgba(0,0,0,0.2);
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>

<h2>Digite um número para ver sua tabuada</h2>
<form method="post">
    <input type="number" name="numero" required>
    <input type="submit" value="Gerar Tabuada">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num = $_POST['numero'];
    echo "<div class='tabuada'>";
    echo "<h2>Tabuada do $num</h2>";
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $num * $i;
        echo "$num x $i = $resultado <br>";
    }
    echo "</div>";
}
?>

</body>
</html>
