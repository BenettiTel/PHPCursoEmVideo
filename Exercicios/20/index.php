<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 20</title>
    <link rel="stylesheet" href="style.css">
    <style>
        label.movi{
            color: red;
        }
    </style>
</head>
<body>
    <?php 
        $nome = $_POST['nome']??null;
        $estoque = $_POST['estoque']??0;
        $preco = $_POST['preco']??0;
        $movi = $_POST['movi']??'saida';
        $quant = $_POST['quant']??0;
    ?>

    <main>
        <h1 align=center>Controle de estoque</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="nome">Nome do produto:</label>
            <input type="text" name="nome" id="nome" value="<?= $nome ?>" required>

            <label for="estoque">Estoque inicial:</label>
            <input type="number" name="estoque" id="estoque" step="1" min=0 value="<?= $estoque ?>" required>

            <label for="preco">Preço unitário:</label>
            <input type="number" name="preco" id="preco" step="0.01" value="<?= $preco ?>" required>

            <label for="movi">Movimentação: </label>
            <input type="radio" name="movi" id="saida" value="Saída" checked>
            <label for="saida" class=movi>Saída</label>
            <input type="radio" name="movi" id="entrada" value="Entrada">
            <label for="entrada" class=movi>Entrada</label>

            <label for="estoque">Quantidade movimentada:</label>
            <input type="number" name="quant" id="quant" step="1" min=1 value="<?= $quant ?>" required>

            <input type="submit" value="Enviar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <?php
            if(trim($nome)!==null && $estoque >= 0 && $preco > 0){
                $produto = [
                    "nome" => $nome,
                    "estoque" => $estoque,
                    "preco" => $preco,
                ];
                if($movi == "saida"){
                    echo "
                        nome: ".$produto["nome"]."<br>
                        estoque: ".$produto["estoque"]."<br>
                        preco: ".$produto["preco"]."<br>
                        movimentação: $movi<br>
                        quantidade movimentada: $quant<br>
                    ";
                }
                else{
                    echo "
                        nome: ".$produto["nome"]."<br>
                        estoque: ".$produto["estoque"]."<br>
                        preco: ".$produto["preco"]."<br>
                        movimentação: $movi<br>
                        quantidade movimentada: $quant<br>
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