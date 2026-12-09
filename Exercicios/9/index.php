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
        $p1 = $_GET['p1']??null;
        $v1 = $_GET['v1']??null;
        $v2 = $_GET['v2']??null;
        $p2 = $_GET['p2']??null;
    ?>
    <main>
        <h1>Médias Aritméticas</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="v1">1º Valor</label>
            <input type="number" name="v1" id="v1">
            <label for="p1">1º Peso</label>
            <input type="number" name="p1" id="p1">
            <label for="v2">2º Valor</label>
            <input type="number" name="v2" id="v2">
            <label for="p2">2º Peso</label>
            <input type="number" name="p2" id="p2">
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
                echo "Valores informados: ".number_format($v1,3,",",".")." e ".number_format($v2,3,",",".").":";
                echo "<ul><li>A <strong>média artimética simples</strong>: " . number_format((($v1+$v2)/2), 3, ",", ".") . "</li></ul>";
            }
            else {
                echo "Informe todas as informações.";
            }
        ?>
    </section>
</body>
</html>