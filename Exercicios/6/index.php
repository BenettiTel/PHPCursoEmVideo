<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $valor1 = $_GET['v1']??0;
        $valor2 = $_GET['v2']??0;
    ?>
    <main>
        <h1>Divisão de valores</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="v1">Dividendo</label>
            <input type="number" name="v1" id="v1" value="<?= $valor1?>">
            <label for="v2">Divisor</label>
            <input type="number" name="v2" id="v2" value="<?= $valor2?>">

            <input type="submit" value="Somar">
        </form>
    </main>
    <section>
        <h2>Resultado:</h2>
        <?php
            $div = $valor1 / $valor2;
            print "A soma é $div";
        ?>

    </section>
</body>
</html>