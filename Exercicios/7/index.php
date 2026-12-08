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
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="sak">Salário (R$)</label>
            <input type="number" name="sal" id="sal">

            <input type="submit" value="Calcular">
        </form>
    </main>
    <section>
        <h2>Resultado:</h2>
        <?php
            if ($sal !== null) {
                //echo "$sal dá " . intdiv($sal, $min) . " salários mínimos + " . $sal % $min . " reais";

                echo "Um salário de " . $sal . " equivale a: <br>";
                if($sal <= $min){     
                    $porcmin = ($sal/$min)*100;
                    echo number_format($porcmin, 2) ."% de um salário mínimo, faltando R$".$min-$sal . " para chegar ao salário mínimo";
                }
            }
        ?>
    </section>
</body>
</html>