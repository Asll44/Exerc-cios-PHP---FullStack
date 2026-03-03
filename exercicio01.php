<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 01</title>
</head>
<body>
    <?php include('funcoes.php');  ?>
    <h1> Exercicio 01 </h1>
    <br>
    <h2> Receba dois números e retorne a soma deles </h2>
    <br><br>
    <form method="POST">
        <label> Primeiro número: </label>
        <input type="number" name = "primeiroNumero" id= "primeiroNumero"/>
        <br><br>
        <label> Segundo número: </label>
        <input type="number" name = "segundoNumero" id = "segundoNumero"/>
        <br><br>
        <button type="submit"> calcular
            <?php 
            $num1 = $_POST['primeiroNumero'];
            $num2 = $_POST['segundoNumero'];
            //fazer a operação
            $resultado = exercicio01($num1, $num2);
            $subtracao = subtrair($num1, $num2);
            $multi = multi($num1, $num2);
            $divi = divisao($num1, $num2);
            $potencia = potencia($num1, $num2);
            $raiz1 = raiz($num1, $num2);
            $raiz2 = raiz($num1, $num2);
            ?>
        </button>
        <br><br>

        <h1>
        <?php
           echo $resultado;
        ?>
        </h1>

        <h1>
        <?php
           echo $subtracao;
        ?>
        </h1>

        <h1>
        <?php
           echo $multi;
        ?>
        </h1>

        <h1>
        <?php
           echo $divi;
        ?>
        </h1>

        <h1>
        <?php
           echo $potencia;
        ?>
        </h1>

        <h1>
        <?php
           echo $raiz1;
        ?>
        </h1>

        <h1>
        <?php
           echo $raiz2;
        ?>
        </h1>

    </form>
    <br><br>
    <button> <a href="index.php"> Voltar </a></button> 
</body>
</html>