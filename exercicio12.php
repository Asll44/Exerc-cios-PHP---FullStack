<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include('funcoes.php')?>
    <h1> Exercicio 12 </h1>
    <h2> Digite um número: </h2>
    <form method = "POST">
        <label> Digite a senha: </label>
        <input type = "number" name = "num" id = "num" />
        <br><br>
        <br>
        <button type = "submit"> Verificar
            <?php
                $num       = $_POST['num'];
                $resultado = numeroPar($num);
            ?>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
</body>
</html>