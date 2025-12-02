<?php
/* 
Zona horaria de Madrid (la he comentado porque 
no me hace falta ya que coge la zona local de
mi dispositivo)
*/
/*date_default_timezone_set('Europe/Madrid');*/


// Si recibe el año por GET...
if (isset($_GET['anio'])) {
  // Asignamos a la variable $anio el mes recibido
  $anio = (int)$_GET['anio'];

  // Si no lo recibimos...
} else {

  // Asignamos a dicha variable el año actual
  $anio = date('Y');
}

// Si recibe el mes por GET...
if (isset($_GET['mes'])) {
  // Asignamos a la variable $mes el mes recibido
  $mes = (int)$_GET['mes'];

  // Si no lo recibimos...
} else {
  // Asignamos a dicha variable el mes actual
  $mes = date('m');
}

// Si el mes es menor que 1, volvemos a diciembre del año anterior
if ($mes < 1) {
  $mes = 12;
  // $anio = $ano - 1;
  $anio--;
}
// Si el mes es mayor que 12, vamos a enero del año siguiente
if ($mes > 12) {
  $mes = 1;
  // $ano = $ano + 1;
  $anio++;
}

// Array asociativo con los meses en español
$meses = array(
  1 => 'Enero',
  2 => 'Febrero',
  3 => 'Marzo',
  4 => 'Abril',
  5 => 'Mayo',
  6 => 'Junio',
  7 => 'Julio',
  8 => 'Agosto',
  9 => 'Septiembre',
  10 => 'Octubre',
  11 => 'Noviembre',
  12 => 'Diciembre'
);

// Calcular cuál es el mes anterior y posterior
$mesAnterior = $mes - 1;
$anioAnterior = $anio;
$mesPosterior = $mes + 1;
$anioPosterior = $anio;

// Si el mes anterior es 0, entonces es diciembre del año anterior
if ($mesAnterior < 1) {
  $mesAnterior = 12;
  // $anioAnterior = $anioAnterior - 1;
  $anioAnterior--;
}


// Si el mes posterior es 13, entonces es enero del año siguiente
if ($mesPosterior > 12) {
  $mesPosterior = 1;
  // $anioPosterior = $anioPosterior + 1;
  $anioPosterior++;
}

// Obtenemos el primer día del mes
$primerDia = mktime(0, 0, 0, $mes, 1, $anio);

// Obtenemos el número de días del mes
$diasEnMes = date('t', $primerDia);

// Obtenemos el día de la semana del primer día
$primerDiaDeLaSemana = date('N', $primerDia);

// Obtenemos el día, mes y año actual
$diaActual = date('d');
$mesActual = date('m');
$anioActual = date('Y');
