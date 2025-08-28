<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Crescimento de Chico e Juca</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
            background-color: #f0f0f0;
            text-align: center;
        }
        .resultado {
            margin-top: 20px;
            background-color: #fff;
            display: inline-block;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            font-size: 18px;
        }
        input[type="submit"] {
            padding: 5px 15px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<h2>Crescimento de Chico e Juca</h2>

<form method="post">
    <input type="submit" value="Calcular anos necessários">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alturaChico = 1.50; 
    $alturaJuca = 1.10;  
    $crescimentoChico = 0.02; 
    $crescimentoJuca = 0.03;  

    $anos = 0;

    
    while ($alturaJuca <= $alturaChico) {
        $alturaChico += $crescimentoChico;
        $alturaJuca += $crescimentoJuca;
        $anos++;
    }

    echo "<div class='resultado'>";
    echo "Serão necessários <strong>$anos anos</strong> para que Juca seja maior que Chico.<br>";
    echo "Altura final de Chico: " . number_format($alturaChico, 2) . " m<br>";
    echo "Altura final de Juca: " . number_format($alturaJuca, 2) . " m";
    echo "</div>";
}
?>

</body>
</html>
