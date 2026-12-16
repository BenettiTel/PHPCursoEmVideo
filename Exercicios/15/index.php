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

    ?>
    <main>
        <h1>Simulador de compras</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="nome">Nome do produto:</label>
            <input type="text" name="nome" id="nome" required>
            <label for="preco">Preço unitário:</label>
            <input type="number" name="preco" id="preco" step="any" required>
            <label for="quant">Quantidade:</label>
            <input type="number" name="quant" id="quant" step="any" required>  
            <label for="pagto">Forma de pagamento:</label>
            
            <section>
                <h2>Regras de pagamento:</h2>
                <table>
                    <tr>
                        <th>Forma de pagamento:</th>
                        <th>Condição</th>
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
            </section>

            <select name="pagto" id="pagto">
                <option value="pix">PIX</option>
                <option value="din">Dinheiro</option>
                <option value="credA">Cartão à vista</option>
                <option value="credP">Cartão em 3x</option>
            </select>
        </form>
    </main>
    <section>
        <?php
        
        ?>
    </section>
</body>
</html>