<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $ano = $_GET["ano"]??null;
        $anoRef = $_GET["anoRef"] ?: date("Y");
    ?>
    <main>
        <h1>Calculo de idade</h1>

        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="ano">Ano de nascimento:</label>
            <input type="number" name="ano" id="ano">
            <label for="anoRef">Ano que deseja calcular (atualmente em <?= date("Y") ?>):</label>
            <input type="number" name="anoRef" id="anoRef">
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
            if ($ano !== null && $ano <= $anoRef) {

            $idade = $anoRef - $ano;

            if ($anoRef < date("Y")) {
                echo "Quem nasceu em $ano teve <strong>$idade anos</strong> em $anoRef";
            }
            elseif ($anoRef == date("Y")) {
                echo "Quem nasceu em $ano tem <strong>$idade anos</strong> em $anoRef";
            }
            else {
                echo "Quem nasceu em $ano terá <strong>$idade anos</strong> em $anoRef";
            }

        }
        else {
            echo "Informe anos válidos";
        }
        ?>
    </section>
</body>
</html>