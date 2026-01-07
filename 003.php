<?php

// EJERCICIO 003: Analizador de texto


// 1. Frase que analizar:

$texto = "PHP no está muerto… solo sigue trabajando silenciosamente en el 80% de Internet";

$textoLimpio = str_replace(
    [',', '.', '…', '!', '?', ';', ':', '(', ')', '"', "'"], '', $texto);


// 2. Reglas que debe cumplir el analizador:

    // 2.1 Convertir el texto a minúsculas:
$textoMinusculas = strtolower($textoLimpio);



    // 2.2 Contar cuántas palabras tiene el texto:
$totalPalabras = explode(' ', $textoMinusculas);



    // 2.3 Contar cuántas veces aparece cada palabra en el texto:
$conteoPalabras = array_count_values($totalPalabras);



    // 2.4 Ignorar palabras de menos de 3 letras:
$conteoPalabras = array_filter($conteoPalabras, function($palabra) {
    return mb_strlen($palabra) >= 3;
}, ARRAY_FILTER_USE_KEY);



    // 2.5 Mostrar solo las palabras que aparecen más de una vez:
echo "\n--- Palabras que aparecen más de una vez ---\n";

$hayRepetidas = false;

foreach ($conteoPalabras as $palabra => $conteo) {
    if ($conteo > 1) {
        echo "La palabra '" . $palabra . "' aparece " . $conteo . " veces.\n";
        $hayRepetidas = true;
    }
}
if (!$hayRepetidas) {
    echo "No hay palabras que se repitan más de una vez.\n";
}



    // 2.6 Mostrar la palabra más repetida:
echo "\n--- Palabra más repetida ---\n";
if (count($conteoPalabras) > 0) {
    arsort($conteoPalabras);
    
    $masRepetida = array_key_first($conteoPalabras);
    $veces = $conteoPalabras[$masRepetida];
    
    echo "La palabra más repetida es '$masRepetida' con $veces apariciones.\n";
}
?>