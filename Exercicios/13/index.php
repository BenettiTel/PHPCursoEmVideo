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
    
    ?>

    <main>
        <h1>Saque de dinheiro</h1>
        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="get">
            <label for="din">Valor a sacar (R$):</label>
            <input type="number" name="" id="">

            <textarea name="msg" id="msg">Notas disponíveis para saque: <strong>R$100, R$10 e R$5</strong></textarea>

            <input type="submit" value="Sacar">
        </form>

        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>

    <section>

    </section>
</body>
</html>