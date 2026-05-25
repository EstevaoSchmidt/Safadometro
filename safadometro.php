<?php


    $dia = $_REQUEST['dia'];
    $mes = $_REQUEST['mes'];
    $ano = $_REQUEST['ano'];

    function safadao($dia, $mes, $ano){
        $safadeza = somatorio($mes) + ((somaDigitos($ano) * (50 - $dia))/10);
        $anjo = 100 - $safadeza;
        echo $anjo . "% anjo mas aqueles " . $safadeza . "% é vagabundo";
    }

    function somatorio($n){

        $soma = ((1 + $n)*$n)/2;
        return $soma;
    }

    function somaDigitos($numero)
{
    $soma = 0;

    while ($numero > 0) {
        $digito = $numero % 10; // pega o último dígito
        $soma += $digito;       // soma o dígito
        $numero = $numero / 10; // remove o último dígito
    }

    return $soma;
}
if ($dia == 10 && $mes == 7 && $ano == 2010){

    echo "100% anjo perfeito ";

}else{

safadao($dia, $mes, $ano);

}