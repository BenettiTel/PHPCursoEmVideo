<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $valor1 = $_GET['v1']??null;
        $valor2 = $_GET['v2']??null;
    ?>
    <main>
        <h1>Divisão de valores</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="v1">Dividendo</label>
            <input type="number" name="v1" id="v1" value="<?= $valor1?>">
            <label for="v2">Divisor</label>
            <input type="number" name="v2" id="v2" value="<?= $valor2?>">

            <input type="submit" value="Dividir">
        </form>
        
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2>Estrutura da Divisão</h2>

        <?php
        if ($valor1 !== null && $valor2 !== null) {

            if ($valor2 != 0) {

                $quociente = intdiv($valor1, $valor2);
                $resto = $valor1 % $valor2;

                echo "
                <table>
                    <tr>
                        <td>$valor1</td>
                        <td rowspan='2' class='barra'>$valor2</td>
                    </tr>
                    <tr>
                        <td>$resto</td>
                        <td>$quociente</td>
                    </tr>
                </table>
                ";

            } else {

                echo '<p>O divisor não pode ser zero.</p>';

            }
        }
        ?>
    </section>
</body>
</html>