<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 14</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $nome = $_GET['nome']??null;
        $peso = $_GET['peso']??0;
        $altura = $_GET['altura']??0;
    ?>
    <main>
        <h1>Calculadora IMC</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required value="<?= $nome ?>">
            <label for="peso">Peso (kg):</label>
            <input type="number" id="peso" name="peso" step="0.01" required value="<?= $peso ?>">
            <label for="altura">Altura (m):</label>
            <input type="number" id="altura" name="altura" step="0.01" required value="<?= $altura ?>">
            <button type="submit">Calcular IMC</button>
        </form>
    </main>
    <section>
        <?php
            if($nome !== null && $peso > 0 && $altura > 0){
                $imc = number_format(($peso / pow($altura, 2)), 2);
                echo "<h2>Análise IMC:</h2><br>";
                echo "$nome, seu IMC é de $imc";
            }
            else{
                echo "erro nos valores informados";
            }
        ?>
    </section>
</body>
</html>