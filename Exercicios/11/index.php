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
        $perc = (float) ($_GET['perc'] ?? 0);
        $pre = (float) ($_GET['pre'] ?? 0);
    ?>
    <main>
        <h1>Reajuste de preço</h1>

        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="pre">Preço R$:</label>
            <input type="number" name="pre" id="pre" step="any" required>

            <label for="perc">Percentual do reajuste (<span id="p">0</span>%):</label>
            <input type="range" name="perc" id="perc"min="0" max="100" value="0" oninput="mudaValor()">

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
            if ($perc <= 0 || $pre <= 0) {

                echo "Informe valores válidos";

            } else {

                $novoPreco = $pre + ($pre * $perc / 100);

                echo "O valor era de R$ "
                    . number_format($pre, 2, ",", ".")
                    . ", com o reajuste de $perc% o preço passa a custar <strong>R$ "
                    . number_format($novoPreco, 2, ",", ".")
                    . "</strong>.";

            }
        ?>
    </section>
    <script>
        mudaValor()
        function mudaValor(){
            p.innerText = perc.value;
        }
    </script>
</body>
</html>