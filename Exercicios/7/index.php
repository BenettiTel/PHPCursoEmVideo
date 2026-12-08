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
        $sal = $_GET['sal']??null;
        $min = 1621;
    ?>
    <main>
        <h1>Informe seu salário</h1>
        <h2>Salário mínimo atual: R$ 1.621,00</h2>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="sak">Salário (R$)</label>
            <input type="number" name="sal" id="sal" step="any">

            <input type="submit" value="Calcular">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2>Resultado:</h2>
        <?php
            if ($sal !== null) {
                echo "Um salário de " . number_format($sal, 2 , ",", ".") . " equivale a: <br>";
                if($sal <= $min){     
                    $porcmin = ($sal/$min)*100;
                    echo number_format($porcmin, 2, ",", ".") . "% de um salário mínimo, faltando R$". number_format($min-$sal, 2, ",", ".") . " para chegar ao salário mínimo";
                }
                else{
                    echo intdiv($sal, $min) . " salários mínimos + R$" . $sal % $min;
                }
            }
        ?>
    </section>
</body>
</html>