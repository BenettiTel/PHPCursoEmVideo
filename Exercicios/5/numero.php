<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 05</title>
    <link rel="stylesheet" href="style.css">
</head>
</head>
<body>
    <main>
        <h1>Analisador de número real</h1>
        <?php 
            $num = $_POST['n'] ?? 0;
            echo "<p>Analisando o número <strong>". number_format($num, 3, ",", ".") ."</strong>.</p>";

            $int = (int) $num;
            $dou = $num-$int;

            echo "<ul><li>Parte inteira do número: <strong>". number_format($int, 0, ",", "."). "</strong></li>";
            echo "<li>A parte fracionária do número: <strong>".number_format($dou, 3, ",", ".")."</strong></li></ul>";
        ?>
        <button onClick="javascript:window.location.href='index.html'">
            Voltar
        </button>
    </main>
</body>
</html>