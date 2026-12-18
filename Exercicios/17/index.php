<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 17</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $cap = $_GET['cap']??0;
        $taxa = $_GET['taxa']??0;
        $meses = $_GET['meses']??0;
    ?>
    <main>
        <h1 align=center>Simulador de investimento</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="cap">Capital Inicial:</label>
            <input type="number" name="cap" id="cap" step="0.01" value="<?= $cap ?>" required>
            
            <label for="taxa">Taxa de juros mensal (<span id="p">0</span>%):</label>
            <input type="range" name="taxa" id="taxa" min="1" max="100" value="<?= $taxa ?>" oninput="mudaValor()">

            <label for="meses">Quantidade de meses:</label>
            <input type="number" name="meses" id="meses" value="<?= $meses ?>" required>

            <input type="submit" value="Calcular">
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
            if($cap >= 1 && $taxa >=1 && $meses >= 1){
                $montante = $cap*(1+($taxa/100))**$meses;
                echo "
                Capital inicial: <strong>R$ ".number_format($cap, 2, ",", ".")."</strong><br>
                Taxa mensal: <strong>$taxa%</strong><br>
                Período: <strong>$meses meses</strong><br>
                Montante final: <strong>R$ ".number_format($montante, 2, ",", ".")."</strong><br>
                Rendimento: <strong>R$ ".number_format(($montante-$cap), 2, ",", ".")."</strong><br>
                ";
                
                echo "
                    <table>
                        <tr>
                            <th>Mês</th>
                            <th>Montante</th>
                        </tr>
                    </table>
                ";

                for ($i = 1; $i <= $meses; $i++){
                    $montanteMes = $cap * (1+($taxa/100)) ** $i;

                    echo"
                        <tr>
                            <td>$i</td>
                            <td>R$ ".number_format($montanteMes, 2, ",", ".")."</td>
                        </tr>
                    ";
                }

                echo "</table>";
            }
            else{
                echo "1 ou mais valores inválidos...";
            }
        ?>
    </section>
    <script>
        mudaValor()
        function mudaValor(){
            p.innerText = taxa.value;
        }
    </script>
</body>
</html>