<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 20</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $transacao = [
            "movi" => $_POST['movi']??'saida',
            "quant" => $_POST['quant']??0,
        ];

        $produto = [
                    "nome" => $_POST['nome']??null,
                    "estoque" => $_POST['estoque']??0,
                    "preco" => $_POST['preco']??0,
                ];
    ?>

    <main>
        <h1 align=center>Controle de estoque</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="nome">Nome do produto:</label>
            <input type="text" name="nome" id="nome" value="<?= $produto["nome"] ?>" required>

            <label for="estoque">Estoque inicial:</label>
            <input type="number" name="estoque" id="estoque" step="1" min=0 value="<?= $produto["estoque"] ?>" required>

            <label for="preco">Preço unitário:</label>
            <input type="number" name="preco" id="preco" step="0.01" value="<?= $produto["preco"] ?>" required>

            <label for="movi">Movimentação: </label>
            <input type="radio" name="movi" id="saida" value="Saída" checked>
            <label for="saida" class=movi>Saída</label>
            <input type="radio" name="movi" id="entrada" value="Entrada">
            <label for="entrada" class=movi>Entrada</label>

            <label for="estoque">Quantidade movimentada:</label>
            <input type="number" name="quant" id="quant" step="1" min=1 value="<?= $transacao["quant"] ?>" required>

            <input type="submit" value="Enviar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <h2 align=center>Controle de estoque</h2>
        <?php
            if(trim($produto["nome"])!==null && $produto["estoque"] >= 0 && $produto["preco"] > 0){
                if($transacao["movi"] == "Saída"){
                    $estoqueAtua = ($produto["estoque"]) - $transacao["quant"];
                    echo "
                        <table>
                            <tr>
                                <th colspan='2'>CONTROLE DE ESTOQUE</th>
                            </tr>

                            <tr>
                                <td>Produto</td>
                                <td><strong>".$produto["nome"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Estoque Inicial</td>
                                <td><strong>".$produto["estoque"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Movimentação</td>
                                <td><strong>".$transacao["movi"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Estoque atualizado</td>
                                <td><strong>".$estoqueAtua."</strong></td>
                            </tr>

                            <tr>
                                <td>Preço Unitário</td>
                                <td><strong>R$ ".number_format($produto["preco"], 2, ",", ".")."</strong></td>
                            </tr>

                            <tr>
                                <td>Valor do estoque</td>
                                <td><strong>R$ ".number_format(($produto["preco"] * $estoqueAtua), 2, ",", ".")."</strong></td>
                            </tr>
                        </table>
                    ";
                }
                elseif($transacao["movi"] == "Entrada"){
                    $estoqueAtua = ($produto["estoque"]) + $transacao["quant"];
                    echo "
                        <table>
                            <tr>
                                <th colspan='2'>CONTROLE DE ESTOQUE</th>
                            </tr>

                            <tr>
                                <td>Produto</td>
                                <td><strong>".$produto["nome"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Estoque Inicial</td>
                                <td><strong>".$produto["estoque"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Movimentação</td>
                                <td><strong>".$transacao["movi"]."</strong></td>
                            </tr>

                            <tr>
                                <td>Estoque atualizado</td>
                                <td><strong>".$estoqueAtua."</strong></td>
                            </tr>

                            <tr>
                                <td>Preço Unitário</td>
                                <td><strong>R$ ".number_format($produto["preco"], 2, ",", ".")."</strong></td>
                            </tr>

                            <tr>
                                <td>Valor do estoque</td>
                                <td><strong>R$ ".number_format(($produto["preco"] * $estoqueAtua), 2, ",", ".")."</strong></td>
                            </tr>
                        </table>
                    ";
                }
            }
            else{
                echo "Dados inválidos";
            }
        ?>
    </section>
</body>
</html>