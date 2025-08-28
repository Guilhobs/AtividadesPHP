<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pirâmide de Palavras</title>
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
        input[type="text"] {
            padding: 5px;
            width: 200px;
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
            white-space: pre; /* Mantém os espaços */
            font-size: 18px;
            line-height: 1.5;
            background-color: #fff;
            display: inline-block;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 1px 1px 5px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

<h2>Digite uma palavra</h2>
<form method="post">
    <input type="text" name="palavra" required>
    <input type="submit" value="Gerar Pirâmide">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $palavra = strtoupper($_POST['palavra']); 
    $linhas = 4; 
    
    $resultado = "";

    for ($i = 1; $i <= $linhas; $i++) {
        
        $espacos = str_repeat(" ", $linhas - $i);
        
        $linha = str_repeat($palavra . " ", $i);
        $resultado .= $espacos . trim($linha) . "\n";
    }

    echo "<div class='resultado'><pre>$resultado</pre></div>";
}
?>

</body>
</html>
