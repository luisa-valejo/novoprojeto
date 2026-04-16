<?php

$nome = $_POST['nome'];
$valor = $_POST['valor'];
$peso = $_POST['peso'];
$distancia = $_POST['distancia'];
$produto = $_POST['produto'];
$entrega = $_POST['entrega'];

$base = 0;
$extra = 0;
$fragil = 0;
$prazo = "";

// SWITCH (OBRIGATÓRIO)
switch ($entrega) {

case "economica":
    $base = ($peso <= 5) ? 10 : 20;
    if ($distancia > 100) $extra += 10;
    $prazo = ($distancia <= 50) ? "3 dias" : "5 a 8 dias";
break;

case "normal":
    if ($peso <= 5) $base = 20;
    elseif ($peso <= 10) $base = 35;
    else $base = 50;

    if ($distancia > 100) $extra += 15;
    $prazo = "2 a 6 dias";
break;

case "expressa":
    $base = 50;
    if ($peso > 10) $extra += 20;
    if ($distancia > 100) $extra += 20;
    $prazo = "1 a 2 dias";
break;
}

// extras
if ($distancia > 200) {
    $extra += ($distancia - 200);
}

if ($produto == "fragil") {
    $fragil = 15;
}

$total = $base + $extra + $fragil;

if ($valor > 500) {
    $total = 0;
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">🧾 Nota Fiscal</div>

<div class="nota">

<p><strong>Cliente:</strong> <?php echo $nome; ?></p>

<div class="linha"></div>

<p>Valor da compra: R$ <?php echo $valor; ?></p>
<p>Frete base: R$ <?php echo $base; ?></p>
<p>Extra distância: R$ <?php echo $extra; ?></p>
<p>Taxa frágil: R$ <?php echo $fragil; ?></p>

<div class="linha"></div>

<p>Prazo: <?php echo $prazo; ?></p>

<div class="linha"></div>

<p class="total">Total Frete: R$ <?php echo $total; ?></p>

</div>

</body>
</html>
