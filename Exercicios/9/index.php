<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $p1 = $_GET['p1']??'';
        $v1 = $_GET['v1']??'';
        $v2 = $_GET['v2']??'';
        $p2 = $_GET['p2']??'';
    ?>
    <main>
        <h1>Médias Aritméticas</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="v1">1º Valor</label>
            <input type="number" name="v1" id="v1" step="any" value="<?= $v1 ?>" required>
            <label for="p1">1º Peso</label>
            <input type="number" name="p1" id="p1" step="any" value="<?= $p1 ?>" required>
            <label for="v2">2º Valor</label>
            <input type="number" name="v2" id="v2" step="any" value="<?= $v2 ?>" required>
            <label for="p2">2º Peso</label>
            <input type="number" name="p2" id="p2" step="any" value="<?= $p2 ?>" required>
            <input type="submit" value="Calcular">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2>Calculo das médias:</h2>
        <?php
            if ($v1 !== null && $p1 !== null && $v2 !== null && $p2 !== null){
                $med = ($v1+$v2)/2;
                $medP = ($v1*$p1+$v2*$p2)/($p1+$p2);

                echo "Valores informados: ".number_format($v1,3,",",".")." e ".number_format($v2,3,",",".").":";

                echo "<ul><li>A <strong>média artimética simples</strong>: " . number_format($med, 3, ",", ".") . "</li></ul>";

                echo "<ul><li>A <strong>média artimética ponderada</strong>: " . number_format($medP, 3, ",", ".") . "</li></ul>";
            }
            else {
                echo "Informe todas as informações.";
            }
        ?>
    </section>
</body>
</html>