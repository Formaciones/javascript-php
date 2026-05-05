# Sintaxis básica de PHP

## Incluir código PHP en un archivo, por ejemplo, dentro de un archivo HTML:
```php
<?php
    // coloca código PHP aquí
?>
```

## Comentarios
```php
// — Comentario de una sola línea
# — Otra forma de comentario de una sola línea
/* ... */ — Comentario de varias líneas
```

## Convenciones básicas de nombres
```php
$firstName = 'Mike';  // variables
function updateProduct() { /* ... */ } // nombres de funciones
class ProductItem { /* ... */ } // nombres de clases
const ACCESS_KEY = '123abc'; // constantes
```

## Salida básica
```php
// Imprime texto o valores simples
echo 'Hola PHP';
 
// Ejemplo: mostrar el contenido de una variable con echo
$name = "Ana";
$age = 30;

echo "Nombre: " . $name . "\n"; // concatenación
echo "Edad: $age\n"; // interpolación en comillas dobles

// Sintaxis abreviada (short echo) dentro de HTML
?>
<p>Nombre: <?= $name ?></p>
<p>Edad: <?= $age ?></p>
<?php

// Salida para depuración
var_dump($some_var);
print_r($products);
```

Explicación breve:

- `echo`: imprime uno o varios strings o valores. Es rápido y se usa para mostrar contenido HTML o texto. No devuelve el valor impreso.

- `var_dump()`: muestra el tipo de dato y el valor completo (incluyendo longitud de strings, estructura de arrays y objetos). Muy útil para depuración detallada.

- `print_r()`: imprime una representación legible de arrays y objetos; es más compacta que `var_dump()`. Si se pasa el segundo parámetro como `true`, `print_r()` devuelve la salida como string en lugar de imprimirla.

Ejemplos:
```php
$name = "Ana";
$arr = [1, 2, 3];

echo "Nombre: " . $name; // Nombre: Ana

var_dump($arr);
// array(3) { [0]=> int(1) [1]=> int(2) [2]=> int(3) }

echo "\n";
print_r($arr);
// Array
// (
//     [0] => 1
//     [1] => 2
//     [2] => 3
// )

$out = print_r($arr, true); // ahora $out contiene la salida como string
```
