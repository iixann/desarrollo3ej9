<?php

$texto = "soy el mejor programador de php";
$vocales = 0;

for($i=0; $i<strlen($texto); $i++){

    if($texto[$i] == "a" || $texto[$i] == "e" || $texto[$i] == "i" || $texto[$i] == "o" || $texto[$i] == "u"){
        $vocales ++;

    }
}

echo ' total de las vocales : ' . $vocales;