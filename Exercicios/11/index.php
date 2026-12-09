<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 11</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    
    ?>
    <main>
        <h1>Reajuste de preço</h1>

        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="pre">Preço R$:</label>
            <input type="number" name="pre" id="pre" step="any">

            <label for="perc">
                Percentual do reajuste (<span id="valorPerc">20</span>%):
            </label>

            <input
                type="range"
                name="perc"
                id="perc"
                min="0"
                max="100"
                value="20"
                oninput="valorPerc.innerText = this.value">

            <input type="submit" value="Calcular">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h1>Resultado:</h1>
        <?php

        ?>
    </section>
</body>
</html>