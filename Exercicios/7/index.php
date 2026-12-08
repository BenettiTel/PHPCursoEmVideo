<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $sal = $_GET['sal'];
        $min = 1621;
    ?>
    <main>
        <h1>Informe seu salário</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="sak">Salário (R$)</label>
            <input type="number" name="sal" id="sal">

            <input type="submit" value="Calcular">
        </form>
    </main>
    <section>
        <?php 
            $quant = $sal / $min;
            echo "isso da $quant salarios mínimos"
        ?>
    </section>
</body>
</html>