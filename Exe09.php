<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $vezes = intval($_POST["vezes"]);

    if ($vezes > 0) {
        $saida = "";
        for ($i = 1; $i <= $vezes; $i++) {
            $saida .= "SOL <br>";
        }
        $resultado = $saida;
    } else {
        $resultado = "Por favor, digite um número maior que zero.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Repetição da Palavra SOL</title>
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
            width: 360px;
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
            background: #f39c12;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #e67e22;
        }
        .resultado {
            margin-top: 15px;
            padding: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Repetição da Palavra SOL</h2>
        <form method="post">
            <input type="number" name="vezes" placeholder="Digite o número de vezes" required>
            <button type="submit">Imprimir</button>
        </form>
        <?php if ($resultado !== ""): ?>
            <div class="resultado">
                <?= $resultado ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
