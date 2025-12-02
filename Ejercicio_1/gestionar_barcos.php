<?php
/*
Requerimos el archivo arraybarcos.php donde está el array 
con las posiciones de los barcos
*/
require_once "arraybarcos.php";

/*
Requerimos el archivo array_mensajes.php donde está el array 
con los mensajes a mostrar al usuario
*/
require_once "array_mensajes.php";


// Si ha pulsado un botón con atributo name disparo...
if (isset($_POST['disparo'])) {
  // Convertimos el valor del botón pulsado en índices de una matriz
  list($fila, $columna) = deCoordenadaAFilaColumna($_POST['disparo']);

  // Asignamos a una variable $resultado el valor del arraybarcos en esa coordenada
  $resultado = $arraybarcos[$fila][$columna];

  // Obtenemos el mensaje correspondiente
  $mensaje = obtenerMensaje($resultado);

  // Determinamos la clase CSS según si es agua o barco
  $clase = ($resultado === "X") ? "agua" : "tocado";

  // Lo mostramos en la pantalla
  echo "<p id='resultado' class='$clase'>Disparo en {$_POST['disparo']}: $mensaje</p>";
}

function obtenerMensaje($resultado)
{
  // Hacemos el array global ya que está fuera de su scope por estar dentro de un método
  global $mensajes;

  // Retornamos el mensaje según el botón pulsado y su valor en el array_mensajes
  return $mensajes[$resultado];
}

/*
Función que convierte el texto/valor del botón seleccionado 
en índices de coordenadas
*/
function deCoordenadaAFilaColumna($coord)
{
  $fila = ord(strtoupper($coord[0])) - ord('A'); // Convertimos la letra en número 
  $columna = intval(substr($coord, 1)) - 1; // Extraemos el número y le restamos 1 para ajustar el índice
  return [$fila, $columna]; // Retornamos $fila y $columna en un array
}
