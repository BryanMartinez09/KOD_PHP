<?php
/**
 * Aquí guardamos las tres funciones que nos piden:
 * - generarFibonacci
 * - esPrimo
 * - esPalindromo
 * 
 * Cada función devuelve un valor que luego mostramos en index.php
 */

// ================== Serie de Fibonacci ==================
function generarFibonacci(int $n): array {
    // Si piden 0 o menos, devolvemos un arreglo vacío
    if ($n <= 0) return [];

    // Si piden solo 1 número, devolvemos solo el 0
    if ($n === 1) return [0];

    // La serie empieza con 0 y 1
    $serie = [0, 1];

    // A partir del 3er término, sumamos los dos anteriores
    for ($i = 2; $i < $n; $i++) {
        $serie[] = $serie[$i - 1] + $serie[$i - 2];
    }

    return $serie;
}

// ================== Número Primo ==================
function esPrimo(int $n): bool {
    // Todo número menor o igual a 1 no es primo
    if ($n <= 1) return false;

    // El 2 es primo
    if ($n === 2) return true;

    // Si es par y mayor que 2, no es primo
    if ($n % 2 === 0) return false;

    // Solo revisamos hasta la raíz cuadrada (optimización)
    $lim = (int)floor(sqrt($n));
    for ($i = 3; $i <= $lim; $i += 2) {
        if ($n % $i === 0) return false; // Si encontramos un divisor, no es primo
    }

    return true; // Si no encontramos divisores, es primo
}

// ================== Palíndromo ==================
function esPalindromo(string $texto): bool {
    // Pasamos todo a minúsculas (soporta acentos con mbstring)
    $lower = mb_strtolower($texto, 'UTF-8');

    // Intentamos quitar acentos y normalizar caracteres
    $trans = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $lower);
    if ($trans === false) $trans = $lower; // Si falla, usamos la versión simple

    // Dejamos solo letras y números (quitamos espacios y signos)
    $clean = preg_replace('/[^a-z0-9]/', '', $trans) ?? '';

    // Comparamos el string con su versión invertida
    return $clean === strrev($clean);
}
