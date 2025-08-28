<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST["lado1"];
    $b = $_POST["lado2"];
    $c = $_POST["lado3"];

    if (($a < $b + $c) && ($b < $a + $c) && ($c < $a + $b)) {
        if ($a == $b && $b == $c) {
            $resultado = "Triângulo Equilátero (todos os lados iguais)";
        } elseif ($a == $b || $a == $c || $b == $c) {
            $resultado = "Triângulo Isósceles (dois lados iguais)";
        } else {
            $resultado = "Triângulo Escaleno (todos os lados diferentes)";
        }
    } else {
        $resultado = "Os valores informados não formam um triângulo.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Classificação de Triângulos</title>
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
        <h2>Classificação de Triângulos - Sem Piada</h2>
        <form method="post">
            <input type="number" name="lado1" placeholder="Digite o 1º lado" required>
            <input type="number" name="lado2" placeholder="Digite o 2º lado" required>
            <input type="number" name="lado3" placeholder="Digite o 3º lado" required>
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
