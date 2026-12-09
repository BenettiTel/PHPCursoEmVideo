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
        $v1 = number_format($_GET['v1']??null, 3, ",", ".");
        $p1 = number_format($_GET['p1']??null, 3, ",", ".");
        $v2 = number_format($_GET['v2']??null, 3, ",", ".");
        $p2 = number_format($_GET['p2']??null, 3, ",", ".");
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
            if($v1 && $p1 && $v2 && $p2 !== null){
                $med = ($v1 + $v2)/2;

                echo "Valores informados: $v1 e $v2:";
                echo "<ul><li>A <strong>média artimética simples</strong>: $med</li></ul>";
            }
            else {
                echo "Informe todas as informações.";
            }
        ?>
    </section>
</body>
</html>