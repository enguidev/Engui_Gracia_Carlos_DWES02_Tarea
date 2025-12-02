<?php

// Array con los valores hexadecimales
$valores_hexadecimales = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F');

// Variable para el resultado 
$resultado = "";

// Valores del formulario
if (
  isset($_POST["convertir_a_decimal"]) &&
  isset($_POST['digito_1']) &&
  isset($_POST['digito_2'])
) {
  // Obtenemos los valores de las 2 listas desplegables
  $digito_1 = $_POST['digito_1'];
  $digito_2 = $_POST['digito_2'];

  // Formamos el número hexadecimal completo
  $numero_hexadecimal = $digito_1 . $digito_2;

  // usamos la función hexdec(numero_decimal) para convertirlo en decimal
  $numero_decimal = hexdec($numero_hexadecimal);


  // Asignamos el resultado a la variable $resultado
  $resultado = "<div id='resultado'>
                      <p>El valor hexadecimal <strong>$numero_hexadecimal</strong> equivale a <strong>$numero_decimal</strong> en decimal.</p>
                     </div>";
}

/*
Función para generar las opciones del select
Recibe el array hexadecimal y el valor que el usuario seleccionó 
(si res la primera vez, le pusimos null de valor por defecto)
*/
function generarOpcionesSelect($valores_hexadecimales, $valorSeleccionado = null)
{
  $opciones = "";
  foreach ($valores_hexadecimales as $valor) {

    $seleccionado = ($valorSeleccionado == $valor) ? 'selected' : '';
    $opciones .= "<option value='$valor' $seleccionado>$valor</option>";
  }
  return $opciones;
}
