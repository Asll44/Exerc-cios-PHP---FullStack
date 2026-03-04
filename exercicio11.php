<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 11</title>
</head>
<body>
    <?php include('funcoes.php') ?>
    <h1> Exercicio 11 </h1>
    <h2> Verifique sua faxetaria de idade </h2>
    <form method = "POST">
        <label> Digite sua idade: </label>
        <input type = "number" name = "idade" id = "idade" />
        <br><br>
        <br>
        <button type = "submit"> Verificar
            <?php
                $idade       = $_POST['idade'];
                $resultado   = verificacaoIdade($idade);
            ?>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
</body>
</html>