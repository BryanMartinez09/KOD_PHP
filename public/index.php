<?php
// Importamos las funciones que definimos en src/functions.php
require __DIR__ . '/../src/functions.php';

// Variables que van a recibir lo que envía el usuario por POST.
// Si no viene nada, se ponen como null para no generar errores.
$fiboN = $_POST['fibo_n'] ?? null;
$primoNum = $_POST['primo_num'] ?? null;
$textoPal = $_POST['texto_pal'] ?? null;

// Estas tres guardarán los resultados de cada ejercicio
$fiboRes = $primoRes = $palRes = null;

// Revisamos si el formulario se envió (cuando se hace un POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? ''; // Este hidden dice qué botón se apretó

    // Si el usuario pidió generar la serie de Fibonacci
    if ($accion === 'fibonacci') {
        $fiboRes = generarFibonacci((int)$fiboN);
    }

    // Si el usuario pidió verificar un número primo
    if ($accion === 'primo') {
        $primoRes = esPrimo((int)$primoNum);
    }

    // Si el usuario pidió comprobar un palíndromo
    if ($accion === 'palindromo') {
        $palRes = esPalindromo((string)$textoPal);
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Ejercicios PHP</title>
</head>
<body>
<h1>Ejercicios de Lógica en PHP</h1>

<!-- ================== Fibonacci ================== -->
<h2>Fibonacci</h2>
<form method="post">
  <input type="number" name="fibo_n" min="0" placeholder="Cantidad de términos">
  <button type="submit" name="accion" value="fibonacci">Generar</button>
</form>
<?php if ($fiboRes !== null): ?>
  <!-- Mostramos el resultado separado por comas -->
  <p><?= implode(', ', $fiboRes) ?></p>
<?php endif; ?>

<!-- ================== Primos ================== -->
<h2>Primos</h2>
<form method="post">
  <input type="number" name="primo_num" placeholder="Número entero">
  <button type="submit" name="accion" value="primo">Verificar</button>
</form>
<?php if ($primoRes !== null): ?>
  <!-- Mostramos si es primo o no -->
  <p><?= $primoNum ?> es <?= $primoRes ? 'PRIMO' : 'NO PRIMO' ?></p>
<?php endif; ?>

<!-- ================== Palíndromos ================== -->
<h2>Palíndromos</h2>
<form method="post">
  <input type="text" name="texto_pal" placeholder="Texto a evaluar">
  <button type="submit" name="accion" value="palindromo">Comprobar</button>
</form>
<?php if ($palRes !== null): ?>
  <!-- Mostramos el resultado del palíndromo -->
  <p>La frase <?= $palRes ? 'SÍ' : 'NO' ?> es palíndromo</p>
<?php endif; ?>

</body>
</html>
