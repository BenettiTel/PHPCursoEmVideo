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

        ?>
    </section>
</body>
</html>