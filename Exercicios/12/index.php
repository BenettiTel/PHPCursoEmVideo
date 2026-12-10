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
                echo "Os <strong>$seg</strong> segundo digitados totalizam em:";
                echo "<br><ul><li>X semanas</li>";
                echo "<br><li>X dias</li>";
                echo "<br><li>X horas</li>";
                echo "<br><li>X minutos</li>";
                echo "<br><li>X segundos</li></ul>";
            }
        ?>
    </section>
</body>
</html>