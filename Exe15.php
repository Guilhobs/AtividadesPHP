<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Decaimento Radioativo</title>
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

<h2>Perda de massa de material radioativo</h2>

<form method="post">
    <input type="submit" value="Calcular tempo necessário">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $massa = 1.0;        
    $massaFinal = 0.10;  
    $taxaPerda = 0.25;   
    $tempo = 0;          

    while ($massa > $massaFinal) {
        $massa -= $massa * $taxaPerda; 
        $tempo += 30;                  
    }

    $minutos = floor($tempo / 60);
    $segundos = $tempo % 60;

    echo "<div class='resultado'>";
    echo "Tempo necessário para que a massa seja menor que 0,10 kg: <br>";
    echo "<strong>$tempo segundos</strong> ($minutos minutos e $segundos segundos)<br>";
    echo "Massa final aproximada: " . number_format($massa, 2) . " kg";
    echo "</div>";
}
?>

</body>
</html>
