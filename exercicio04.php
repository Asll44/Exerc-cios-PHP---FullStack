<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 04</title>
</head>
<body>
    <?php include ('funcoes.php') ?> 
    <h1> Exercicio 04</h1>
    <h2> 4. Leia a idade e verifique se pode votar: >= 16 e < 18 facultativo; >= 18 obrigatorio </h2>
    <form method = "POST" >
        <label> Digite sua idade: </label>
        <input type = "number"  name = "idade" id= "idade"/>
        <br><br>
        <br>
        <button type = "submit"> Verifique 
            <?php
                $idade = $_POST['idade'];
                $resultado = podeVotar($idade);
            ?>
        </button>
    </form>
    <h1>
        <?php echo $resultado;?>
</body>
</html>