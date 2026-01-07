<?php

// EJERCICIO 001: Gestor de notas de estudiantes


// 1. Array con estudiantes y sus notas:
$estudiantes = [
    "Ana" => [8, 7, 9],
    "Luis" => [5, 6, 4],
    "María" => [10, 9, 10],
    "Carlos" => [6, 6, 6]
];




// 2. Función que calcula el promedio.
function calcularPromedio($notas) {
    if (count($notas) === 0) {
        return 0;
    }
    return array_sum($notas) / count($notas);
}




// 3. Bucle que recorre a todos los estudiantes y:
foreach ($estudiantes as $nombre => $notas) {
    $promedio = calcularPromedio($notas);
    echo "\n-----------------------\n";


    // 3.1 Mostrar su nombre:
    echo "Nombre del estudiante: $nombre\n";


    // 3.2 Mostrar su promedio:
    echo "Su promedio es de: " . number_format($promedio, 2) . "\n";


    // 3.3 Indicar:

    // 3.3.1 "Aprobado" si el promedio ≥ 6
    if ($promedio >= 6) {
        echo "Calificación: Aprobado\n";
    }

    // 3.3.2 "Suspenso" si el promedio < 6
    else {
        echo "Calificación: Suspenso\n";
    }
  }
    echo "\n-----------------------\n";




// 4. Resultados finales:
echo "\n--- RESUMEN DE LOS EXÁMENES ---\n";

    // 4.1 ¿Cuántos estudiantes aprobaron?
      echo "Estudiantes aprobados: " . count(array_filter($estudiantes, function($notas) {
        return calcularPromedio($notas) >= 6;
      })) . "\n";


    // 4.2 ¿Cuántos estudiantes suspendieron?
      echo "Estudiantes suspendidos: " . count(array_filter($estudiantes, function($notas) {
        return calcularPromedio($notas) < 6;
      })) . "\n";


    // 4.3 ¿Quién es el estudiante con el promedio más alto?
      $mejorEstudiante = "";
      $mejorPromedio = 0;
      foreach ($estudiantes as $nombre => $notas) {
          $promedio = calcularPromedio($notas);
          if ($promedio > $mejorPromedio) {
              $mejorPromedio = $promedio;
              $mejorEstudiante = $nombre;
          }
      }
      echo "El mejor estudiante es $mejorEstudiante con un promedio de " . number_format($mejorPromedio, 2) . "\n";
?>