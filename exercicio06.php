<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 06</title>
</head>
<body>
    <?php include ('funcoes.php') ?>
    <h1> Exercicio 06 </h1>
    <h2> 4. Verificador de senha </h2>
    <form method = "POST">
        <label> Digite a senha </label>
        <input type = "number" name = "senha" id = "senha" />
        <br> <br>
        <br>
        <button type = "submit"> Verificar 
            <?php
                $senha     = $_POST['senha'];
                $resultado = senhaValida($senha);
            ?>
        </button>
    </form>
    <h1>
        <?php echo $resultado;?>
</body>
</html>