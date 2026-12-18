<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 15</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $nome = $_GET['nome'] ?? null;
        $preco = $_GET['preco'] ?? 0;
        $quant = $_GET['quant'] ?? 0;
        $pagto = $_GET['pagto'] ?? 'pix';
    ?>

    <main>
        <h1>Simulador de compras</h1>

        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="nome">Nome do produto:</label>
            <input type="text" name="nome" id="nome" value="<?= htmlspecialchars($nome ?? '') ?>" required>

            <label for="preco">Preço unitário (R$):</label>
            <input type="number" name="preco" id="preco" value="<?= $preco ?>" min="0.01" step="0.01" required>

            <label for="quant">Quantidade:</label>
            <input type="number" name="quant" id="quant" value="<?= $quant ?>" min="1" required>

            <label for="pagto">Forma de pagamento:</label>
            <select name="pagto" id="pagto">
                <option value="pix">PIX</option>
                <option value="din">Dinheiro</option>
                <option value="credA">Cartão à vista</option>
                <option value="credP">Cartão em 3x</option>
            </select>

            <hr>

            <h2>Regras de pagamento:</h2>
            <table>
                <tr>
                    <th>Forma de pagamento:</th>
                    <th>Condição:</th>
                </tr>
                <tr>
                    <td>PIX</td>
                    <td>10% de desconto</td>
                </tr>
                <tr>
                    <td>Dinheiro</td>
                    <td>5% de desconto</td>
                </tr>
                <tr>
                    <td>Cartão à vista</td>
                    <td>Sem desconto</td>
                </tr>
                <tr>
                    <td>Cartão em 3x</td>
                    <td>8% de acréscimo</td>
                </tr>
            </table>

            <input type="submit" value="Enviar">
        </form>

        <br>

        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <h1>Calculando pagamento</h1>

        <?php
            if (
                $nome !== null && trim($nome) !== '' &&
                is_numeric($preco) && $preco > 0 &&
                is_numeric($quant) && $quant >= 1 &&
                (int)$quant == $quant
            ) {
                $subtotal = $preco * $quant;
                $total = $subtotal;
                $desconto = 0;
                $acrescimo = 0;

                if ($pagto == 'pix') {
                    $desconto = $subtotal * 0.10;
                    $total = $subtotal - $desconto;
                }
                elseif ($pagto == 'din') {
                    $desconto = $subtotal * 0.05;
                    $total = $subtotal - $desconto;
                }
                elseif ($pagto == 'credA') {
                    $total = $subtotal;
                }
                elseif ($pagto == 'credP') {
                    $acrescimo = $subtotal * 0.08;
                    $total = $subtotal + $acrescimo;
                }

                echo "Produto: <strong>" . htmlspecialchars($nome) . "</strong><br>";
                echo "Quantidade: <strong>$quant</strong><br>";
                echo "Valor unitário: <strong>R$ " . number_format($preco, 2, ',', '.') . "</strong><br>";
                echo "Valor sem desconto: <strong>R$ " . number_format($subtotal, 2, ',', '.') . "</strong><br>";

                if ($desconto > 0) {
                    echo "Desconto: <strong>R$ " . number_format($desconto, 2, ',', '.') . "</strong><br>";
                }

                if ($acrescimo > 0) {
                    echo "Acréscimo: <strong>R$ " . number_format($acrescimo, 2, ',', '.') . "</strong><br>";
                }

                echo "Total a pagar: <strong>R$ " . number_format($total, 2, ',', '.') . "</strong>";

                if ($pagto == 'credP') {
                    echo "<br>3 parcelas de <strong>R$ " . number_format($total / 3, 2, ',', '.') . "</strong>";
                }
            }
            else {
                echo "Erro nos valores informados...";
            }
        ?>
    </section>
</body>
</html>