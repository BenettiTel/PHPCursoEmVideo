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
        $taxa = $_POST['taxa']??0;
        $quantParcelas = $_POST['quantParcelas']??0;
        $valor = $_POST['valor']??0;
    ?>

    <main>
        <h1 align=center>Simulador de financiamento</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="valor">Valor financiado:</label>
            <input type="number" name="valor" id="valor" step="0.01" required value="<?= $valor ?>">

            <label for="taxa">
                Taxa mensal (<span id="p">0</span>%):
                <span>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(-0.1)">-</button>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(0.1)">+</button>
                </span>
            </label>
            <input type="range" name="taxa" id="taxa" step="0.1" min="0" max="100" value="<?= $taxa ?>" oninput="mudaValor()">

            <label for="quantParcelas">Parcelas:</label>
            <input type="number" name="quantParcelas" id="quantParcelas" min="1" value="<?= $quantParcelas ?>">

            <input type="submit" value="Calcular">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <?php 
            if($taxa >= 0 && $taxa <= 100 && $quantParcelas > 0 && $valor > 0){
                if($taxa > 0){
                    $taxaDecimal = $taxa/100;
                    $potencia = (1 + $taxaDecimal) ** $quantParcelas;

                    $parcela=($valor * $taxaDecimal * $potencia)/($potencia-1);

                    $total = $parcela*$quantParcelas;

                    $totalJuros = $total-$valor;
                }
                elseif($taxa == 0){
                    $taxaDecimal = $taxa/100;
                    $potencia = (1 + $taxaDecimal) ** $quantParcelas;

                    $parcela=$valor/$quantParcelas;

                    $total = $parcela*$quantParcelas;

                    $totalJuros = $total-$valor;
                }

                echo"
                    <h1>SIMULAÇÃO DE FINANCIAMENTO</h1><br>
                    <strong>Valor Financiado: </strong>R$ ".number_format($valor, 2, ",", ".")."<br>
                    <strong>Taxa mensal: </strong>".$taxa."%<br>
                    <strong>Quantidade de parcelas: </strong>$quantParcelas<br>
                    <strong>Valor de cada parcela: </strong>R$ ".number_format($parcela, 2, ",", ".")." <br>
                    <strong>Total pago: </strong>R$ ".number_format($total, 2, ",", ".")." <br>
                    <strong>Total de juros: </strong>R$ ".number_format($totalJuros, 2, ",", ".")."<br>
                ";
            }
            else{
                echo"Informe valores válidos!";
            }
        ?>
    </section>
    <script>
        mudaValor();

        function mudaValor() {
            document.getElementById("p").innerText = taxa.value;
        }

        function alterarTaxa(valor) {
            let taxa = document.getElementById("taxa");

            taxa.value = Math.round((Number(taxa.value) + valor) * 10) / 10;

            mudaValor();
        }
    </script>
</body>
</html>