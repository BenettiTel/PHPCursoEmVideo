<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 18</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $clie = $_POST['cliente']??null;
        $serv = $_POST['servico']??null;
        $val = $_POST['valor']??0;
        $hora = $_POST['hora']??0;
        $desc = (($_POST['desconto'])/100)??0;
    ?>
    <main>
        <h1 align=center>Simulador de orçamento</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="cliente">Cliente: </label>
            <input type="text" name="cliente" id="cliente" value="<?= $clie ?>" required>
            <label for="servico">Serviço: </label>
            <input type="text" name="servico" id="servico" value="<?= $serv ?>" required>
            <label for="valor">Valor por hora (R$): </label>
            <input type="number" name="valor" id="valor" step="0.01" value="<?= $val ?>" required>
            <label for="hora">Horas contratadas: </label>
            <input type="number" name="hora" id="hora" value="<?= $hora ?>" required>
            <label for="desconto">Desconto (%): </label>
            <input type="number" name="desconto" id="desconto" step="0.01" value="<?= $desc ?>" required>
            
            <input type="submit" value="Enviar">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2 align=center>Resultado</h2>
        <hr>
        <?php 
            echo "$clie, $serv, $val, $hora, $desc";
        ?>
    </section>
</body>
</html>