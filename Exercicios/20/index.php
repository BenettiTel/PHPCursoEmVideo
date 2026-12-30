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
        $produto = $_POST['produto']??null;
        $estoque = $_POST['estoque']??0;
        $preco = $_POST['preco']??0;
        $movi = $_POST['movi']??'saida';
    ?>

    <main>
        <h1 align=center>Controle de estoque</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="produto">Produto:</label>
            <input type="text" name="produto" id="produto" value="<?= $produto ?>" required>

            <label for="estoque">Estoque inicial:</label>
            <input type="number" name="estoque" id="estoque" step="1" min=0 value="<?= $estoque ?>" required>

            <label for="preco">Preço unitário:</label>
            <input type="number" name="preco" id="preco" step="0.01" value="<?= $preco ?>" required>

            <label for="movi">Movimentação: </label>
            <input type="radio" name="movi" id="saida" value="Saída" checked>
            <label for="saida" class=movi>Saída</label>
            <input type="radio" name="movi" id="entrada" value="Entrada">
            <label for="entrada" class=movi>Entrada</label>

            <input type="submit" value="Enviar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <?php
            if(trim($produto)!==null && $estoque >= 0 && $preco > 0){
                if($movi == "saida"){
                    echo "$produto, $estoque, $preco, $movi";
                }
                elseif($movi == "entrada"){
                    echo "$produto, $estoque, $preco, $movi";
                }
            }
            else{
                echo "Dados inválidos";
            }
        ?>
    </section>
</body>
</html>