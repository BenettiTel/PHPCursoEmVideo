<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moeda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Conversor de Moeda</h1>

        <?php
            $din = $_GET["dinheiro"] ?? 0;

            $inicio = date("m-d-Y", strtotime("-7 days"));
            $fim = date("m-d-Y");

            $url = "https://olinda.bcb.gov.br/olinda/servico/PTAX/versao/v1/odata/"
                . "CotacaoDolarPeriodo(dataInicial=@dataInicial,dataFinalCotacao=@dataFinalCotacao)"
                . "?@dataInicial=%27{$inicio}%27"
                . "&@dataFinalCotacao=%27{$fim}%27"
                . "&\$top=1"
                . "&\$orderby=dataHoraCotacao%20desc"
                . "&\$format=json"
                . "&\$select=cotacaoCompra,dataHoraCotacao";

            $dados = json_decode(file_get_contents($url), true);

            $cot = $dados["value"][0]["cotacaoCompra"];

            $convert = $din / $cot;

            echo "<p>";
            echo "Seus R$ " . number_format($din, 2, ",", ".");
            echo " equivalem a <strong>US$ ";
            echo number_format($convert, 2, ".", ",");
            echo "</strong>";
            echo "</p>";

            echo "<p>";
            echo "Cotação utilizada: ";
            echo "US$ 1,00 = R$ " . number_format($cot, 4, ",", ".");
            echo "</p>";
        ?>

        <input type="button" value="Voltar" onclick="history.back()">
    </main>
</body>
</html>
