<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 10</title>
</head>
<body>
    <?php include('funcoes.php')?>
    <h1> Exercicio 10 </h1>
    <h2> Digite uma senha válida </h2>
    <form method = "POST">
        <label> Digite a senha: </label>
        <input type = "number" name = "senha" id = "senha" />
        <br><br>
        <br>
        <button type = "submit"> Verificar
            <?php
                $senha       = $_POST['senha'];
                $resultado   = solicitarSenhas($senha);
            ?>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
</body>
</html>