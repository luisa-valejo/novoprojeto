<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="header">Finalizar Compra</div>

<div class="container">
<form action="processa.php" method="POST">

Nome:
<input type="text" name="nome" required>

Valor da compra:
<input type="number" name="valor" required>

Peso:
<input type="number" name="peso" required>

Distância:
<input type="number" name="distancia" required>

Produto:
<select name="produto">
<option value="normal">Normal</option>
<option value="fragil">Frágil</option>
</select>

Entrega:
<select name="entrega">
<option value="economica">Econômica</option>
<option value="normal">Normal</option>
<option value="expressa">Expressa</option>
</select>

<button type="submit">Finalizar</button>

</form>
</div>

</body>
</html>