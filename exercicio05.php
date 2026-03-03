<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 05</title>
</head>
<body>
    <?php include ('funcoes.php') ?>
    <h1> Exercicio 05 </h1>
    <h2> 4. Digite um número e o retorno será o dia da semana </h2>
    <form method = "POST">
        <label> Digite um número </label>
        <input type = "number" name = "num" id = "num" />
        <br> <br>
        <br>
        <button type = "submit"> Calcular 
            <?php
                $num= $_POST['num'];
                $resultado = diaDaSemana($num);
            ?>
        </button>
    </form>
    <h1>
        <?php echo $resultado;?>
</body>
</html>