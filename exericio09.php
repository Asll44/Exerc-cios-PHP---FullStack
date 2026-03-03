<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 09</title>
</head>
<body>
    <?php include('funcoes.php')?>
    <h1> Exercicio 09 </h1>
    <h2> Leia números até que a soma ultrapasse 100 </h2>
    <form method = "POST">
        <label> Digite o primeiro número: </label>
        <input type = "number" name = "primeiroNumero" id = "segundoNumero" />
        <br><br>
        <label> Digite o segundo numero: </label>
        <input type = "number" name = "segundoNumero" id = "segundoNumero" />
        <br><br>
        <label> Digite o terceiro numero: </label>
        <input type = "number" name = "terceiroNumero" id = "terceiroNumero" />
        <br><br>
        <br>
        <button type = "submit"> Verificar
            <?php
                $primeiroNumero = $_POST['primeiroNumero'];
                $segundoNumero  = $_POST['segundoNumero'];
                $terceiroNumero = $_POST['terceiroNumero'];
                $resultado      = somaUltrapasse($primeiroNumero,$segundoNumero,$terceiroNumero);
            ?>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
</body>
</html>