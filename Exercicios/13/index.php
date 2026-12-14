<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 13</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
        $saque = $_GET['din'] ?? 0;
    ?>

    <main>
        <h1>Saque de dinheiro</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="din">Valor a sacar (R$):</label>
            <input type="number" name="din" id="din" required step="any">

            <p>Notas disponíveis para saque: <strong>R$100, R$10 e R$5</strong></p>

            <input type="submit" value="Sacar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>
        <?php 
            if($saque <= 0){
                echo "<h1>ERRO!</h1><br><p>Informe um valor válido</p>";
            }
            else{
                echo "Notas para o valor de $saque";
                echo "<ul>";
                echo "<li> notas de R\$100</li>";
                echo "<li> notas de R\$10</li>";
                echo "<li> notas de R\$5</li>";
                echo "</ul>";
            }
        ?>
    </section>
</body>
</html>