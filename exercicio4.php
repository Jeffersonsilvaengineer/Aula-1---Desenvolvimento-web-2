<?php
$preco = isset($_GET['preco']) ? (float) str_replace(',', '.', trim($_GET['preco'])) : null;
$quantidade = isset($_GET['quantidade']) ? (int) trim($_GET['quantidade']) : null;
$total = null;

if ($preco !== null && $quantidade !== null) {
    $total = $preco * $quantidade;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 4</title>
</head>
<body>
    <h1>Exercício 4</h1>

    <form method="get" action="">
        <label for="preco">Preço:</label>
        <input type="text" id="preco" name="preco" required>

        <br><br>

        <label for="quantidade">Quantidade:</label>
        <input type="number" id="quantidade" name="quantidade" min="1" required>

        <br><br>

        <input type="submit" value="Calcular">
    </form>

    <?php if ($total !== null): ?>
        <p>Preço: <?php echo number_format($preco, 2, '.', ''); ?></p>
        <p>Quantidade: <?php echo $quantidade; ?></p>
        <p>Total: <?php echo number_format($total, 2, '.', ''); ?></p>
    <?php endif; ?>
</body>
</html>
