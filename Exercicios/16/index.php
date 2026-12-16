<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 16</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $dis=$_GET['dis']??0;
        $consu=$_GET['consu']??0;
        $preco=$_GET['preco']??0;
        $pas=$_GET['pas']??1;
    ?>
    <main>
        <h1 align=center>Calculador gasto de gasolina</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="get">
            <label for="dis">Distância (km):</label>
            <input type="number" name="dis" id="dis" step=0.1 value="<?= $dis?>" required>
            <label for="consu">Consumo (km/L):</label>
            <input type="number" name="consu" id="consu" step=0.01 value="<?= $consu?>" required>
            <label for="preco">Preço do combustível (R$/L):</label>
            <input type="number" name="preco" id="preco" step=0.01 value="<?= $preco?>" required>
            <label for="pas">Passageiros:</label>
            <input type="number" name="pas" id="pas" value="<?= $pas?>" required>         
            
            <input type="submit" value="Calcular">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <h2 align=center>Resultado</h2>
        <?php 
            if($dis > 0 && $consu > 0 && $preco > 0 && $pas >= 1){
                /*echo "
                Distância da viagem: <strong>$dis km</strong><br>
                Consumo de combostível: <strong>" . number_format(($dis/$consu), 2, ",", ".") . " L</strong><br>
                Gasto total: <strong>R$ ". number_format((($dis/$consu)*$preco), 2, ",", ".") ."</strong><br>
                Custo por passageiro: <strong>R$ ".number_format(((($dis/$consu)*$preco)/$pas), 2, ",", ".")."</strong>
                ";*/

                echo"<table>
                    <tr>
                        <td>Distância da viagem</td>
                        <td><strong>$dis km</strong></td>
                    </tr>
                    <tr>
                        <td>Consumo de combostível</td>
                        <td><strong>" . number_format(($dis/$consu), 2, ",", ".") . "L</strong></td>
                    </tr>
                    <tr>
                        <td>Gasto total</td>
                        <td><strong>R$ " . number_format((($dis/$consu)*$preco), 2, ",", ".") . "</strong></td>
                    </tr>
                    <tr>
                        <td>Custo por passageiro ($pas)</td>
                        <td><strong>R$ " . number_format(((($dis/$consu)*$preco)/$pas), 2, ",", ".") . "</strong></td>
                    </tr>
                </table>";
            }
            else{
                echo "Erro nos valores...";
            }
        ?>
    </section>
</body>
</html>