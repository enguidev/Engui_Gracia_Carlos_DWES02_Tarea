<?php
// Requerimos el archivo que procesa la lógica
require_once 'gestionar_hexadecimal.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Conversor Hexadecimal a Decimal</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <!-- Titulo -->
  <h1>Conversor Hexadecimal</h1>

  <!-- Formulario -->
  <form method="POST" action="hexadecimal.php" id="formulario">

    <!-- Desplegable 1 -->
    <div class="desplegable">
      <label for="digito_1">Dígito 1:</label>
      <select name="digito_1" id="digito_1">
        <?= generarOpcionesSelect($valores_hexadecimales, $_POST['digito_1'] ?? null); ?>
      </select>
    </div>

    <!--  Desplegable 2 -->
    <div class="desplegable">
      <label for="digito_2">Dígito 2:</label>
      <select name="digito_2" id="digito_2">
        <?= generarOpcionesSelect($valores_hexadecimales, $_POST['digito_2'] ?? null); ?>
      </select>
    </div>

    <!-- Botón -->
    <button type="submit" name="convertir_a_decimal">Convertir a decimal</button>
  </form>

  <!--  Mostramos el resultado -->
  <?= $resultado; ?>

</body>

</html>