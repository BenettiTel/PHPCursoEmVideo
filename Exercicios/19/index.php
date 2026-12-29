<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 19</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $taxa = $_POST['taxa'];
        $parcelas = $_POST['paarcelas'];
        $valor = $_POST['valor'];
    ?>

    <main>
        <h1 align=center>Simulador de financiamento</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="valor">Valor financiado:</label>
            <input type="number" name="valor" id="valor" step="0.01" required value="">

            <label for="taxa">
                Taxa mensal (<span id="p">0</span>%):
                <span>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(-0.1)">-</button>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(0.1)">+</button>
                </span>
            </label>
            <input type="range" name="taxa" id="taxa" step="0.1" min="0" max="100" oninput="mudaValor()">

            <label for="parcelas">Parcelas:</label>
            <input type="number" name="parcelas" id="parcelas" min="1" value="">

            <input type="submit" value="Calcular">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <?php 
            echo "$taxa, $parcelas, $valor";
        ?>
    </section>
    <script>
        mudaValor();

        function mudaValor() {
            document.getElementById("p").innerText = desconto.value;
        }

        function alterarTaxa(valor) {
            let desconto = document.getElementById("desconto");

            desconto.value = Math.round((Number(desconto.value) + valor) * 10) / 10;

            mudaValor();
        }
    </script>
</body>
</html>