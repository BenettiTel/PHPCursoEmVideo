<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 18</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
        $clie = $_POST['cliente']??null;
        $serv = $_POST['servico']??null;
        $val = $_POST['valor']??0;
        $hora = $_POST['hora']??0;
        $desc = ($_POST['desconto'])??0;

        $id = random_int(100000, 999999); 
    ?>
    <main>
        <h1 align=center>Simulador de orçamento</h1>
        <form action="<?=$_SERVER['PHP_SELF']?>" method="post">
            <label for="cliente">Cliente: </label>
            <input type="text" name="cliente" id="cliente" value="<?= $clie ?>" required>
            <label for="servico">Serviço: </label>
            <input type="text" name="servico" id="servico" value="<?= $serv ?>" required>
            <label for="valor">Valor por hora (R$): </label>
            <input type="number" name="valor" id="valor" step="0.01" value="<?= $val ?>" required>
            <label for="hora">Horas contratadas: </label>
            <input type="number" name="hora" id="hora" value="<?= $hora ?>" required>

            <label for="desconto">
                Desconto (<span id="p">0</span>%):
                <span>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(-0.1)">-</button>
                    <button type="button" class="btn-taxa" onclick="alterarTaxa(0.1)">+</button>
                </span>
            </label>

            <input type="range" name="desconto" id="desconto"
                step="0.1" min="0" max="100"
                value="<?= $desc ?>" oninput="mudaValor()">
            
            <input type="submit" value="Enviar">
        </form>
        <br>
        <button onclick="window.location.href='../../../index.php'">
            Voltar
        </button>
    </main>
    <section>
        <?php
            if(trim($clie) !== null && trim($serv) !== null && $val > 0 && $hora >= 1 && $desc >= 0 && $desc <= 100){
                $valhora = $val*$hora;
                $descapli = $valhora * ($desc / 100);
                $total = $valhora - $descapli;

                /*echo "
                    <h2>Orçamento Nº: <strong>$id</strong></h2><br>

                    Cliente: <strong>$clie</strong><br>
                    Serviço: <strong>$serv</strong><br>
                    Data da emissão: <strong>".date("d/m/Y")."</strong><br>
                    Data de validade: <strong>".date("d/m/Y", strtotime("+7 days"))."</strong><br>
                    
                    Horas contratadas: <strong>$hora</strong><br>
                    Valor (R$/h): <strong>$val</strong><br>

                    Subtotal: <strong>R$ ".number_format($valhora, 2, ",", ".")."</strong><br>
                    Desconto: <strong>R$ ".number_format($descapli, 2, ",", ".")."</strong><br>
                    Total: <strong>R$ " . number_format($total, 2, ",", ".") . "</strong>
                ";*/

                echo"
                    <table>
                        <tr>
                            <th>Orçamento Nº</th>
                            <th>$id</th>

                        </tr>

                        <tr>
                            <td>Cliente</td>
                            <td><strong>$clie</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Serviço</td>
                            <td><strong>$serv</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Data de emissão</td>
                            <td><strong>".date("d/m/Y")."</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Data de validade</td>
                            <td><strong>".date("d/m/Y", strtotime("+7 days"))."</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Horas contratadas</td>
                            <td><strong>$hora</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Valor (R$/h)</td>
                            <td><strong>" . number_format($val, 2, ",", ".") . "</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Subtotal</td>
                            <td><strong>R$ ".number_format($valhora, 2, ",", ".")."</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Desconto</td>
                            <td><strong>R$ ".number_format($descapli, 2, ",", ".")."</strong></td>
                        </tr>
                        
                        <tr>
                            <td>Total</td>
                            <td><strong>R$ " . number_format($total, 2, ",", ".") . "</strong></td>
                        </tr>
                    </table>
                ";
            }
        ?>
    </section>
    <script>
        mudaValor();

        function mudaValor() {
            document.getElementById("p").innerText = desconto.value;
        }

        function alterarTaxa(valor) {
            let desconto = document.getElementById("desconto");

            desconto.value = Math.round((Number(desconto.value) + valor) * 10) / 10;

            mudaValor();
        }
    </script>
</body>
</html>