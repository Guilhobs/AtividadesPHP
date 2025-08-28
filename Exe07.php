<?php
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $livro = $_POST["livro"];
    $usuario = $_POST["usuario"];

    if ($usuario == "professor") {
        $dias = 10;
    } else {
        $dias = 3;
    }

    $resultado = "
        <h3>📖 Recibo de Empréstimo</h3>
        <p><b>Livro:</b> $livro</p>
        <p><b>Usuário:</b> $usuario</p>
        <p><b>Prazo de Devolução:</b> $dias dias</p>
    ";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recibo Biblioteca</title>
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
        input, select {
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
        <h2>Biblioteca - Empréstimo sem Juros </h2>
        <form method="post">
            <input type="text" name="livro" placeholder="Nome do livro" required>
            <select name="usuario" required>
                <option value="">Selecione o usuário</option>
                <option value="professor">Professor</option>
                <option value="aluno">Aluno</option>
            </select>
            <button type="submit">Gerar Recibo</button>
        </form>
        <?php if ($resultado !== ""): ?>
            <div class="resultado">
                <?= $resultado ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
