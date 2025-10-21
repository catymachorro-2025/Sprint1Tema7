<?php

function dividir(float $numerador, float $divisor): float {
    if ($divisor === 0.0) {
        throw new Exception("Error no se puenden hacer divisiones entre cero");
    }
    return $numerador / $divisor;
}

$dividendo = 50;
$divisor_cero = 0;


echo "Intentando dividir $dividendo entre $divisor_cero \n";
echo "\n";

try {
    $resultado = dividir($dividendo, $divisor_cero);
    echo "Resultado: $resultado \n"; 
} catch (Exception $e) {
    echo "Se encontro una excepcion!\n";
    echo  $e->getMessage() . "\n";
} finally {
   
    echo "Cerrando el proceso usando finally. \n";
}

?>