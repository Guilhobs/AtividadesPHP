<?php

$resultado = null;
$erro = null;
$valorInformado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valorInformado = trim($_POST["numero"] ?? "");

    
    if ($valorInformado === "" || filter_var($valorInformado, FILTER_VALIDATE_INT) === false) {
        $erro = "Por favor, digite um número inteiro válido (ex.: -8, 0, 15, 42).";
    } else {
        $n = (int)$valorInformado;

        $divisiveis = [];
        if ($n % 10 === 0) $divisiveis[] = 10;
        if ($n % 5  === 0) $divisiveis[] = 5;
        if ($n % 2  === 0) $divisiveis[] = 2;

        if (count($divisiveis) > 0) {
            
            $ultimo = array_pop($divisiveis);
            $textoLista = count($divisiveis) ? implode(", ", $divisiveis) . " e $ultimo" : $ultimo;
            $resultado = "Divisível por: $textoLista.";
        } else {
            $resultado = "Não é divisível por 10, 5 ou 2.";
        }
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Verificar Divisibilidade</title>
<style>
    :root {
        --bg: #f5f7fb;
        --card: #ffffff;
        --txt: #1f2937;
        --muted: #6b7280;
        --primary: #16a34a;
        --primary-contrast: #ffffff;
        --error: #dc2626;
        --border: #e5e7eb;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans",
        "Apple Color Emoji", "Segoe UI Emoji"; background: var(--bg); color: var(--txt);
        display: grid; place-items: center; min-height: 100vh; padding: 24px;
    }
    .card {
        width: 100%; max-width: 520px; background: var(--card); border: 1px solid var(--border);
        border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,.05); padding: 24px;
    }
    h1 { font-size: 1.35rem; margin: 0 0 8px; }
    p.desc { color: var(--muted); margin: 0 0 20px; }
    form { display: grid; gap: 12px; }
    label { font-weight: 600; }
    input[type="number"] {
        width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid var(--border); font-size: 1rem;
    }
    .acoes {
        display: flex; gap: 10px; margin-top: 6px;
    }
    button, .btn-sec {
        appearance: none; border: none; cursor: pointer; padding: 12px 16px; border-radius: 10px; font-weight: 600;
        font-size: .975rem;
    }
    button {
        background: var(--primary); color: var(--primary-contrast);
    }
    .btn-sec {
        background: #f3f4f6; color: var(--txt); border: 1px solid var(--border);
    }
    .resultado, .erro {
        margin-top: 14px; padding: 12px 14px; border-radius: 10px; font-weight: 600;
    }
    .resultado { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .erro { background: #fef2f2; color: #7f1d1d; border: 1px solid #fecaca; }
    .nota { margin-top: 10px; color: var(--muted); font-size: .9rem; }
    footer { margin-top: 14px; font-size: .85rem; color: var(--muted); text-align: center; }
</style>
</head>
<body>
<div class="card">
    <h1>Guilhobel vem dividindo igualmente muita paz</h1>
    <p class="desc">Informe um número inteiro para saber se é divisível por <strong>10</strong>, <strong>5</strong> e/ou <strong>2</strong>.</p>

    <form method="post" action="">
        <label for="numero">Número inteiro</label>
        <input
            type="number"
            id="numero"
            name="numero"
            step="1"
            required
            placeholder="Ex.: -8, 0, 15, 42"
            value="<?php echo htmlspecialchars($valorInformado); ?>"
        />

        <div class="acoes">
            <button type="submit">Verificar</button>
            <a class="btn-sec" href="">Limpar</a>
        </div>
    </form>

    <?php if ($erro): ?>
        <div class="erro"><?php echo htmlspecialchars($erro); ?></div>
    <?php elseif ($resultado): ?>
        <div class="resultado"><?php echo htmlspecialchars($resultado); ?></div>
    <?php endif; ?>

    <p class="nota">Dica: 0 é divisível por qualquer número diferente de 0; aqui ele será indicado como divisível por 10, 5 e 2.</p>

    <footer>© <?php echo date("Y"); ?> – Exercício de divisibilidade em PHP</footer>
</div>
</body>
</html>