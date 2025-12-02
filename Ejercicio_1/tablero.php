<?php

/*
Creamos un botón con su leyenda interior correspondiente 
y le damos ese valor a su atributo value para poder 
recuperarlo después desde el formulario
*/

// Creamos 10 filas del 0 al 9
for ($fila = 0; $fila < 10; $fila++) {
  // Creamos una nueva fila
  echo "<tr>";
  // Creamos 10 columnas por fila del 1 al 10
  for ($columna = 1; $columna <= 10; $columna++) {
    /* 
    Creamos una variable $nombre y le asignaremos el 
    número en una letra ASCII comenzando por el 65 que 
    corresponde a la A y así hasta la J y le cocatenamos 
    el número de columna para yue sea A1, A2, etc
    */
    $nombre = chr(65 + $fila) . $columna;

    /*
    Creamos una celda con un botón en su interior
    de tipo submit (para enviar su valor correspondiente 
    en el formulario)
    de nombre disparo
    y como valor de su atributo value (que es el valor que 
    realmente enviará cuando le pulsemos) y el texto de su interior,
    el valor de la variable $nombre que hemos asignado anteriormente
    */
    echo "<td>
            <button 
              type='submit' 
              name='disparo' 
              value='$nombre'>
              $nombre
            </button>
          </td>";
  }
  // Cerramos la fila
  echo "</tr>";
}
