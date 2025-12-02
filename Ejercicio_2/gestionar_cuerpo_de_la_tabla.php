<?php
// Para llevar el conteo del día del calendario que vamos mostrando
$diaCalendario = 1;
// Para saber si ya terminamos de mostrar el mes, por defecto en false
$aFinalizadoElMes = false;

/* 
Generamos el máximo de semanas que puede ocupar el mes (6 semanas).
Uso variables descriptivas en el bucle por buena práctica y no usar i, j, z, etc
*/
for ($semana = 0; $semana < 6; $semana++) {
  // Abrimos una nueva fila
  echo "<tr>";

  // Generamos los 7 días de la semana (columnas)
  for ($diaDeLaSemana = 1; $diaDeLaSemana <= 7; $diaDeLaSemana++) {

    // Comprobamos si estamos en la primera semana o no hemos terminado el mes
    // O si hemos mostrado todos los días del mes
    if (($semana == 0 && $diaDeLaSemana < $primerDiaDeLaSemana) || $aFinalizadoElMes) {
      // Mostramos las celdas vacías antes del primer día y después del último
      // Usamos &nbsp para insertar espacios en blanco que no colapsan y no permiten salto de línea
      echo "<td class='dias_vacios'>&nbsp;</td>";
    } else {

      // Si todavía hay días por mostrar...
      if ($diaCalendario <= $diasEnMes) {

        // Por defecto tendría la clase CSS .dias_del_mes
        $clase = "dias_del_mes";

        // Si es la fecha actual le ponemos la clase .dia_actual
        if ($diaCalendario == $diaActual && $mes == $mesActual && $anio == $anioActual) {
          $clase = "dia_actual";
        }

        // Mostramos el día con la clase que le corresponde
        echo "<td class='" . $clase . "'>" . $diaCalendario . "</td>";

        // Incrementamos el contador de días para pasar al día siguiente
        $diaCalendario++;

        // Si ya hemos mostrado todo el mes...
        if ($diaCalendario > $diasEnMes) {

          // Ponemos a true la variable aFinalizadoElMes
          $aFinalizadoElMes = true;
        }

        // Si no...
      } else {

        // Mostramos la celda vacía
        echo "<td class='dias_vacios'>&nbsp;</td>";
      }
    }
  }

  // Cerramos la fila
  echo "</tr>";

  /* 
  Si hemos terminado el mes, salimos del bucle para que 
  no cree más filas puesto que ya no las necesito
  */
  if ($aFinalizadoElMes && $diaCalendario > $diasEnMes) {
    break;
  }
}
