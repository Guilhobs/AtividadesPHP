<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = $_POST["numero"];

    $meses = [
        1 => "Janeiro",
        2 => "Fevereiro",
        3 => "Março",
        4 => "Abril",
        5 => "Maio",
        6 => "Junho",
        7 => "Julho",
        8 => "Agosto",
        9 => "Setembro",
        10 => "Outubro",
        11 => "Novembro",
        12 => "Dezembro"
    ];

    if ($numero >= 1 && $numero <= 12) {
        $resultado = "O número $numero corresponde ao mês de <b>" . $meses[$numero] . "</b>.";
    } else {
        $resultado = "Não existe mês com o número $numero.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Meses do Ano</title>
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
            width: 340px;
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
        <h2>Mês Correspondente a sua Velhice</h2>
        <form method="post">
            <input type="number" name="numero" placeholder="Digite um número de 1 a 12" required>
            <button type="submit">Verificar</button>
        </form>
        <?php if ($resultado !== ""): ?>
            <div class="resultado">
                <?= $resultado ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
