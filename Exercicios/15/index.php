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
        $nome = $_GET['nome']??null;
        $preco = $_GET['preco']??0;
        $quant = $_GET['quant']??0;
        $pagto = $_GET['pagto']??'pix';
    ?>
    <main>
        <h1>Simulador de compras</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="nome">Nome do produto:</label>
            <input type="text" name="nome" id="nome" value="<?= $nome ?>" required>
            <label for="preco">Preço unitário (R$):</label>
            <input type="number" name="preco" id="preco" value="<?= $preco ?>" step="any" required>
            <label for="quant">Quantidade:</label>
            <input type="number" name="quant" id="quant" value="<?= $quant ?>" step="any" required>  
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
            if($nome !== null || $preco !== 0 || $quant !== 0){
                $preco *= $quant;
                if($pagto == 'pix'){
                    $desconto = $preco - ($preco/10);
                    echo "Produto: <strong>$nome</strong><br>
                    Quantidade: <strong>$quant</strong><br>
                    Valor unitário: <strong>R$ " . $preco / $quant . "</strong><br>
                    Valor sem desconto: <strong>R$ $preco</strong><br>
                    Total à pagar: <strong>R$ $desconto</strong>";
                }
                elseif($pagto == 'din'){
                    $desconto = $preco - ($preco/20);
                    echo "Produto: <strong>$nome</strong><br>
                    Quantidade: <strong>$quant</strong><br>
                    Valor unitário: <strong>R$ " . $preco / $quant . "</strong><br>
                    Valor sem desconto: <strong>R$ $preco</strong><br>
                    Total à pagar: <strong>R$ $desconto</strong>";
                }
                elseif($pagto == 'credA'){
                    echo "Produto: <strong>$nome</strong><br>
                    Quantidade: <strong>$quant</strong><br>
                    Valor unitário: <strong>R$ " . $preco / $quant . "</strong><br>
                    Total à pagar: <strong>R$ $preco</strong>";
                }
                elseif($pagto == 'credP'){
                    $acrescimo = $preco + ($preco/100*8);
                    echo "Produto: <strong>$nome</strong><br>
                    Quantidade: <strong>$quant</strong><br>
                    Valor unitário: <strong>R$ " . $preco / $quant . "</strong><br>
                    Valor sem desconto: <strong>R$ $preco</strong><br>
                    Total à pagar: <strong>R$ $acrescimo</strong>";
                }
            }
            else{
                echo "Erro nos valores informados...";
            }
        ?>
    </section>
</body>
</html>