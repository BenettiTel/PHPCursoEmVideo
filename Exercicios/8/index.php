<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 8</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $num = $_GET['num']??null;
        $qua = sqrt($num);
        $cub = pow($num, 1/3);
    ?>
    <main>
        <h1>Informe um npumero</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="num">Número:</label>
            <input type="number" name="num" id="num" step="any">

            <input type="submit" value="Calcular Raízes">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2>Resultado:</h2>
        <?php
            if($num !== null){
                echo "√$num=$qua<br>";
                echo "∛$num=$cub";
            }
        ?>
    </section>
</body>
</html>