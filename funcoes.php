<?php
    
    function exercicio01($num1, $num2){
        return "A soma é: ".((int)$num1 + (int)$num2);
    } // fim do exercicio01

    function subtrair($num1, $num2){
        return "A Subtração é: ".((int)$num1 - (int)$num2);
    }  // fim do metodo 

    function multi($num1, $num2){
        return "A multiplicação é: ".((int)$num1 * (int)$num2);
    }  // fim da multiplicação

    function divisao($num1, $num2){
        if($num2 <= 0){
            return ("Impossivel dividir!");
        }else if($num1 < 0 || $num2 < 0){
            return "Impossivel dividir por número negativo !";
        }else{
            return "A divisão é: ".((int)$num1 / (int)$num2);
        } // fim do if
    }  // fim do metodo 

    function potencia($num1, $num2){
        if($num2 < 0){
            return "Impossivel calcular a potencia !";
        }else{
            return "A potencia é: ".pow($num1, $num2);
        }//fim do if
    }// fim do metodo

    function raiz($num1){
        if ($num1 < 0){
            return "impossivel calcular raiz de número negativo";
        }else{
            return "A raiz é: ".sqrt((int)$num1);
        }//fim do if
    }// fim do metodo

    function bissexto($ano){
        if ($ano % 4 == 0 && $ano % 100 != 0){
            return "Esse ano é bissexto";
        }else{
            return "Esse ano não é bissexto";
        }//fim do if
    }//fim do metodo

    // 2. veruficar se um numero esta entre 100 e 200
    function verificarNumero ($inicio,$fim,$num){
        for($i=$inicio;$i <= $fim;$i++){
            if($i == (int) $num){
                return true;
            }
        }
        return false;
    }

    // 4. Leia a idade e verifique se pode votar : >=16 e < 18 facultativo; >= 18 obrigatorio
    function podeVotar($idade){
        if ($idade >= 16 && $idade < 18){
            return "Você pode votar (Voto Facultativo)";
        }else if($idade >= 18){
            return "Você TEM que votar";
        }else{
            return "Você não precisa votar";
        }
    }//fim do metodo

    // 5. Leia um número de 1 a 7 e mostre o dia da semana
    function diaDaSemana($num){
        switch($num){
            case 1:
                return "Domingo";
                break;
            case 2:
                return "Segunda-Feira";
                break;
            case 3:
                return "Terça-Feira";
                break;
            case 4:
                return "Quarta-Feira";
                break;
            case 5:
                return "Quinta-Feira";
                break;
            case 6:
                return "Sexta-Feira";
                break;
            case 7: 
                return "Sabado";
                break;
            default:
                return "O número informado é invalido !";
                break;
        }//fim do switch
    }

    function senhaValida($senha){
        if ($senha == 1234){
           return "Senha Válida !";
        }else{
            return "Senha Invalida";
        }
    }

    function horarioMaior($h1, $h2){
        if ((int) $h1 > (int) $h2){
            return "O maior horario é o $h1";
        }else{
            return "O maior horario é o $h2";
        }
    }

    function calcularMedia($primeiro,$segundo,$terceiro,$quarto,$quinto){
        $media = ($primeiro+$segundo+$terceiro+$quarto+$quinto)/5;
        return "A média dos 5 números é: $media";
    }

    function somaUltrapasse($primeiro,$segundo,$terceiro){
        $soma = ($primeiro+$segundo+$terceiro);
        if ($soma > 100){
            return "A soma dos seus números ultrapassou 100";
        }else{
            return "A soma dos seus números não ultrapassou 100";
        }
    }

    function solicitarSenhas($senha){
        $senhaBD = 1234;
        if ($senha == $senhaBD){
            return "Senha correta ! Bem-Vindo";
        }else{
            return "Senha Incorreta ! Tente novamente";
        }
    }

    function verificacaoIdade($idade){
        if ($idade < 15){
            return "Você é criança";
        }else if($idade >= 15 && $idade <=19){
            return "Você é jovem";
        }else if($idade >=20 && $idade <= 50){
            return "Você é adulto";
        }else{
            return "Você é idoso";
        }
    }

    function numeroPar($num){
        if ($num % 2 == 0){
            return "Esse número é par";
        }else{
            return "Esse número é impar";
        }
    }


?>