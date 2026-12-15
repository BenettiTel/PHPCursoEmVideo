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
        $nome = $_GET['nome'];
        $peso = $_GET['peso'];
        $altura = $_GET['altura'];
    ?>
    <main>
        <h1>Calculadora IMC</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome">
            <label for="peso">Peso (kg):</label>
            <input type="number" id="peso" name="peso" step="0.01" required>
            <label for="altura">Altura (m):</label>
            <input type="number" id="altura" name="altura" step="0.01" required>
            <button type="submit">Calcular IMC</button>
        </form>
    </main>
    <section>
        <h2>infos</h2>
        <?php 
            echo "$nome, $peso, $altura";
        ?>
    </section>
</body>
</html>