<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 13</title>
    <link rel="stylesheet" href="style.css">
    <style>
        img.nota{
            height: 70px;
            margin: 5px;
        }
    </style>
</head>
<body>
    <?php 
        $saque = $_GET['din'] ?? 0;
    ?>

    <main>
        <h1>Saque de dinheiro</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="din">Valor a sacar (R$):</label>
            <input type="number" name="din" id="din" required value="<?= $saque ?>">

            <p>Notas e moedas disponíveis para saque:<br></p>
            <table>
                <tr>
                    <td>R$100</td>
                    <td>R$50</td>
                    <td>R$20</td>
                    <td>R$10</td>
                    <td>R$5</td>
                    <td>R$2</td>
                    <td>R$1</td>
                </tr>
            </table>

            <input type="submit" value="Sacar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <?php 
            if($saque <= 0){
                echo "<h1>ERRO!</h1><br><p>Informe um valor válido</p>";
            }
            else{
                $resto = $saque;

                $tot100 = floor($resto / 100);
                $resto %= 100;

                $tot50 = floor($resto / 50);
                $resto %= 50;

                $tot20 = floor($resto / 20);
                $resto %= 20;

                $tot10 = floor($resto / 10);
                $resto %= 10;

                $tot5 = floor($resto / 5);
                $resto %= 5;

                $tot2 = floor($resto / 2);
                $resto %= 2;

                $tot1 = floor($resto / 1);
                $resto %= 1;


                echo "Notas para o valor de $saque";
                echo "<ul>";

                echo "<li>$tot100 × <img src='imagens/100-reais.jpg' alt='Nota de 100' class='nota'></li>";

                echo "<li>$tot50 × <img src='imagens/50-reais.jpg' alt='Nota de 50' class='nota'></li>";

                echo "<li>$tot20 × <img src='imagens/20-reais.jpg' alt='Nota de 20' class='nota'></li>";

                echo "<li>$tot10 × <img src='imagens/10-reais.jpg' alt='Nota de 10' class='nota'></li>";

                echo "<li>$tot5 × <img src='imagens/5-reais.jpg' alt='Nota de 5' class='nota'></li>";

                echo "<li>$tot2 × <img src='imagens/2-reais.jpg' alt='Nota de 2' class='nota'></li>";

                echo "<li>$tot1 × <img src='imagens/1-real.jpg' alt='Moeda de 1' class='nota'></li>";

                echo "</ul>";
            }
        ?>
    </section>
</body>
</html>