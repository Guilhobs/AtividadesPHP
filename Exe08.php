<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = intval($_POST["numero"]);

    if ($n > 0) {
        $numeros = [];
        $produto = 1;

        for ($i = 1; $i <= $n; $i++) {
            $numeros[] = $i;
            $produto *= $i;
        }

        $sequencia = implode(" - ", $numeros);
        $resultado = "
            <p><b>Números de 1 até $n:</b> $sequencia</p>
            <p><b>Produto (fatorial):</b> $produto</p>
        ";
    } else {
        $resultado = "Por favor, digite um número maior que zero.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produto dos Números</title>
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
            width: 380px;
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
            padding: 10px;
            border-top: 1px solid #ddd;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sequência e Produto</h2>
        <form method="post">
            <input type="number" name="numero" placeholder="Digite um número inteiro" required>
            <button type="submit">Calcular</button>
        </form>
        <?php if ($resultado !== ""): ?>
            <div class="resultado">
                <?= $resultado ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
