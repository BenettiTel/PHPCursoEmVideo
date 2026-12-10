<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Calculo de idade</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="nasc">Ano de nascimento:</label>
            <input type="number" name="nasc" id="nasc" required>
            <label for="ano">Calcular idade baseado no ano (Ano atual do sistema: <?= date("Y") ?>):</label>
            <input type="number" name="ano" id="ano" value="<?= date("Y") ?>">
            <input type="submit" value="Calcular Idade">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2>Resultado</h2>
        <?php 
        
        ?>
    </section>
</body>
</html>