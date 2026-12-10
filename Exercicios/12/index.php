<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 12</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $seg = $_GET['seg']??0;
    ?>
    <main>
        <h1>Calculadora de tempo</h1>

        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="seg">Informe os segundos:</label>
            <input type="number" name="seg" id="seg">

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
            if($seg <= 0){
                echo "Informe um número válido!";
            }
            else{
                $semanas = intdiv($seg, 604800);
                $resto = $seg % 604800;

                $dias = intdiv($resto, 86400);
                $resto = $resto % 86400;

                $horas = intdiv($resto, 3600);
                $resto = $resto % 3600;

                $minutos = intdiv($resto, 60);
                $resto = $resto % 60;

                $segundos = $resto;

                echo "Os <strong>" . number_format($seg, 0, ",", ".") . "</strong> segundos digitados totalizam em:";

                echo "<ul>";
                echo "<li>$semanas semanas</li>";
                echo "<li>$dias dias</li>";
                echo "<li>$horas horas</li>";
                echo "<li>$minutos minutos</li>";
                echo "<li>$segundos segundos</li>";
                echo "</ul>";
            }
        ?>
    </section>
</body>
</html>