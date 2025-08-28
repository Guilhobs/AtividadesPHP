<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $num3 = $_POST["num3"];

    $numeros = [$num1, $num2, $num3];

    rsort($numeros);

    $resultado = implode(" - ", $numeros);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ordem Decrescente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            width: 320px;
            text-align: center;
        }
        input {
            padding: 8px;
            margin: 6px 0;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            padding: 10px;
            width: 100%;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #45a049;
        }
        .resultado {
            margin-top: 15px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Decrescente - Escada a Abaixo</h2>
        <form method="post">
            <input type="number" name="num1" placeholder="Digite o 1º número" required>
            <input type="number" name="num2" placeholder="Digite o 2º número" required>
            <input type="number" name="num3" placeholder="Digite o 3º número" required>
            <button type="submit">Ordenar</button>
        </form>
        <?php if ($resultado !== ""): ?>
            <div class="resultado">
                Ordem decrescente: <?= $resultado ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
