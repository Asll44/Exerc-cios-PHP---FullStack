<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 07</title>
</head>
<body>
    <?php include('funcoes.php')?>
    <h1> Exercicio 07 </h1>
    <h2> Verificar qual horario é mais tarde </h2>
    <form method = "POST">
        <label> Digite um horario: </label>
        <input type = "time" name = "primeiroHorario" id = "primeiroHorario" />
        <br><br>
        <label> Digite um horario: </label>
        <input type = "time" name = "segundoHorario" id = "segundoHorario" />
        <br> <br>
        <br>
        <button type = "submit"> Verificar 
            <?php
                $primeiroHorario = $_POST ['primeiroHorario'];
                $segundoHorario = $_POST ['segundoHorario'];
                $resultado = horarioMaior($primeiroHorario,$segundoHorario)
            ?>
        </button>
        <br><br>
    </form>
    <h1>
        <?php echo $resultado;?>
    </h1>
</body>
</html>