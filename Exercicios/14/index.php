<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 14</title>
    <link rel="stylesheet" href="style.css">
    <style>
        p.abaixo{
            color: red;
        }
        p.adequado{
            color: green;
        }
        p.sobre{
            color: yellow;
        }
        p.obeI{
            color: red;
        }
        p.obeII{
            color: red;
        }
        p.obeIII{
            color: red;
        }
    </style>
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

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <?php
            if($nome !== null && $peso > 0 && $altura > 0){
                $imc = number_format(($peso / pow($altura, 2)), 2);
                echo "<h2>Análise IMC:</h2><br>";
                echo "$nome, seu IMC é de $imc<br>";
                echo "Classificação:<br>";
                if ($imc < 18.5) {
                    echo "<p class='abaixo'>Abaixo do peso</p>";
                }

                elseif ($imc < 25) {
                    echo "<p class='adequado'>Peso Adequado</p>";
                }

                elseif ($imc < 30) {
                    echo "<p class='sobre'>Sobrepeso</p>";
                }

                elseif ($imc < 35) {
                    echo "<p class='obeI'>Obesidade I</p>";
                }

                elseif ($imc < 40) {
                    echo "<p class='obeII'>Obesidade II</p>";
                }

                else {
                    echo "<p class='obeIII'>Obesidade III</p>";
                }
            }
            else{
                echo "erro nos valores informados";
            }
        ?>
    </section>
</body>
</html>