<?php
//Caso 1: Echo Antes de incrementar
$n = 1;
while ($n < 5) {
    echo $n . " "; //Muestra: 1 2 3 4
    $n++;
}

//Caso 2: Incrementar ANTES de echo
$n = 1;
while ($n < 5) {
    $n++;
    echo $n . " "; //Muestra: 2 3 4 5
}

//Caso 3: Incluyendo el limite con <=
$n = 1;
while ($n <= 5) {
    echo $n . " "; //Muestra: 1 2 3 4 5
    $n++;
}
