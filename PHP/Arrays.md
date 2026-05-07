# Arrays y colecciones en PHP

## ¿Qué es una colección (array)?

Una colección o array es una estructura que agrupa múltiples valores bajo una sola variable. En PHP los arrays son estructuras muy flexibles que pueden contener valores simples (números, strings), arrays anidados o incluso objetos. En aplicaciones reales las consultas a bases de datos suelen devolver colecciones (listas) de registros que se representan en PHP como arrays de arrays asociativos u objetos.

## Crear arrays

En PHP podemos crear arrays con la función `array()` o con la sintaxis corta `[]`.

Ejemplo — array de valores (frutas):

```php
$frutas = ["naranja", "limón", "pomelo", "líma", "mandarina"];
// o
$frutas2 = array("naranja", "limón", "pomelo", "líma", "mandarina");
```

Ejemplo — array de objetos (cada elemento es un objeto stdClass):

```php
$personas = [];
$p = new stdClass();
$p->nombre = "Ana"; $p->edad = 28; $personas[] = $p;
$p2 = new stdClass();
$p2->nombre = "Luis"; $p2->edad = 34; $personas[] = $p2;

// También es habitual recibir resultados de BD como arrays asociativos:
$resultadoBD = [
	["id" => 1, "nombre" => "Ana"],
	["id" => 2, "nombre" => "Luis"],
];
```

Ejemplo — associative array (clave => valor):

```php
$edades = ["Ana" => 28, "Luis" => 34, "Marta" => 22];
```

## Mostrar contenido por posición / clave

Acceder a elementos de un array indexado por posición:

```php
echo $frutas[0]; // "naranja"
```

Acceder a arrays asociativos:

```php
echo $edades['Luis']; // 34
```

Acceder a propiedades de objetos dentro de un array:

```php
echo $personas[1]->nombre; // "Luis"
```

## Actualizar, eliminar y añadir valores

Array de valores — añadir, actualizar, eliminar:

```php
// Añadir
$frutas[] = "kiwi"; // añade al final

// Actualizar
$frutas[1] = "lima"; // cambia "limón" por "lima"

// Eliminar
unset($frutas[2]); // elimina el elemento en la posición 2 (pomelo)

// Reindexar (si se necesita índices consecutivos)
$frutas = array_values($frutas);
```

Associative array — añadir, actualizar, eliminar:

```php
// Añadir / actualizar
$edades['Carlos'] = 40; // añade nuevo
$edades['Ana'] = 29; // actualiza valor existente

// Eliminar
unset($edades['Marta']);
```

Array de objetos — modificar un campo de un objeto:

```php
$personas[0]->edad = 29; // actualiza edad de Ana

// Eliminar un objeto del array
unset($personas[1]);
$personas = array_values($personas); // reindexar si se desea
```

## Otras operaciones comunes

Ordenación básica:

```php
sort($frutas); // ordena array indexado ascendente (valores)
rsort($frutas); // descendente
asort($edades); // ordena asociativo por valor, mantiene claves
ksort($edades); // ordena asociativo por clave
```

Comprobar si un valor existe:

```php
if (in_array('lima', $frutas)) {
	echo "La fruta existe\n";
}

if (array_key_exists('Luis', $edades)) {
	echo "Tenemos la edad de Luis: " . $edades['Luis'];
}
```

Operaciones de agregación con arrays numéricos:

```php
$numeros = [10, 20, 5, 15];

$suma = array_sum($numeros); // 50
$count = count($numeros);   // 4
$media = $count ? $suma / $count : 0; // 12.5
$max = max($numeros); // 20
$min = min($numeros); // 5

echo "Suma: $suma, Media: $media, Máx: $max, Mín: $min\n";
```

Ejemplo con `frutas` y funciones de utilidad:

```php
// Mezclar
shuffle($frutas);

// Buscar índice (clave) de un valor
$clave = array_search('mandarina', $frutas);
if ($clave !== false) echo "mandarina está en la posición $clave\n";

// Eliminar duplicados
$sinDuplicados = array_unique(["naranja", "limón", "naranja"]);
```

## Lista de funciones útiles (resumen)

| Función | Descripción |
|---|---|
| array() | Crea un array |
| array_change_key_case() | Cambia todas las claves de un array a minúsculas o mayúsculas |
| array_chunk() | Divide un array en fragmentos de arrays |
| array_column() | Devuelve los valores de una sola columna en el array de entrada |
| array_combine() | Crea un array usando los elementos de un array de "claves" y un array de "valores" |
| array_count_values() | Cuenta todos los valores de un array |
| array_diff() | Compara arrays y devuelve las diferencias (compara solo valores) |
| array_diff_assoc() | Compara arrays y devuelve las diferencias (compara claves y valores) |
| array_diff_key() | Compara arrays y devuelve las diferencias (compara solo claves) |
| array_diff_uassoc() | Compara arrays y devuelve las diferencias (compara claves y valores, usando una función de comparación de claves definida por el usuario) |
| array_diff_ukey() | Compara arrays y devuelve las diferencias (compara solo claves, usando una función de comparación de claves definida por el usuario) |
| array_fill() | Rellena un array con valores |
| array_fill_keys() | Rellena un array con valores, especificando claves |
| array_filter() | Filtra los valores de un array usando una función de callback |
| array_flip() | Intercambia todas las claves con sus valores asociados en un array |
| array_intersect() | Compara arrays y devuelve los valores coincidentes (compara solo valores) |
| array_intersect_assoc() | Compara arrays y devuelve los valores coincidentes (compara claves y valores) |
| array_intersect_key() | Compara arrays y devuelve los valores coincidentes (compara solo claves) |
| array_intersect_uassoc() | Compara arrays y devuelve los valores coincidentes (compara claves y valores, usando una función de comparación de claves definida por el usuario) |
| array_intersect_ukey() | Compara arrays y devuelve los valores coincidentes (compara solo claves, usando una función de comparación de claves definida por el usuario) |
| array_key_exists() | Comprueba si la clave especificada existe en el array |
| array_keys() | Devuelve todas las claves de un array |
| array_map() | Envía cada valor de un array a una función definida por el usuario, que devuelve nuevos valores |
| array_merge() | Combina uno o más arrays en un solo array |
| array_merge_recursive() | Combina uno o más arrays en un solo array de forma recursiva |
| array_multisort() | Ordena múltiples arrays o arrays multidimensionales |
| array_pad() | Inserta un número especificado de elementos, con un valor especificado, en un array |
| array_pop() | Elimina el último elemento de un array |
| array_product() | Calcula el producto de los valores en un array |
| array_push() | Inserta uno o más elementos al final de un array |
| array_rand() | Devuelve una o más claves aleatorias de un array |
| array_reduce() | Reduce iterativamente el array a un solo valor usando una función de callback |
| array_replace() | Reemplaza los valores del primer array con los valores de los arrays siguientes |
| array_replace_recursive() | Reemplaza los valores del primer array con los valores de los arrays siguientes de forma recursiva |
| array_reverse() | Devuelve un array en orden inverso |
| array_search() | Busca un valor en un array y devuelve la clave |
| array_shift() | Elimina el primer elemento de un array y devuelve el valor del elemento eliminado |
| array_slice() | Devuelve partes seleccionadas de un array |
| array_splice() | Elimina y reemplaza elementos especificados de un array |
| array_sum() | Devuelve la suma de los valores en un array |
| array_udiff() | Compara arrays y devuelve las diferencias (compara solo valores, usando una función de comparación definida por el usuario) |
| array_udiff_assoc() | Compara arrays y devuelve las diferencias (compara claves y valores, usando una función incorporada para comparar las claves y una función definida por el usuario para comparar los valores) |
| array_udiff_uassoc() | Compara arrays y devuelve las diferencias (compara claves y valores, usando dos funciones de comparación de claves definidas por el usuario) |
| array_uintersect() | Compara arrays y devuelve los valores coincidentes (compara solo valores, usando una función de comparación definida por el usuario) |
| array_uintersect_assoc() | Compara arrays y devuelve los valores coincidentes (compara claves y valores, usando una función incorporada para comparar las claves y una función definida por el usuario para comparar los valores) |
| array_uintersect_uassoc() | Compara arrays y devuelve los valores coincidentes (compara claves y valores, usando dos funciones de comparación de claves definidas por el usuario) |
| array_unique() | Elimina valores duplicados de un array |
| array_unshift() | Agrega uno o más elementos al inicio de un array |
| array_values() | Devuelve todos los valores de un array |
| array_walk() | Aplica una función definida por el usuario a cada miembro de un array |
| array_walk_recursive() | Aplica una función definida por el usuario recursivamente a cada miembro de un array |
| arsort() | Ordena un array asociativo en orden descendente, según el valor |
| asort() | Ordena un array asociativo en orden ascendente, según el valor |
| compact() | Crea un array que contiene variables y sus valores |
| count() | Devuelve el número de elementos en un array |
| current() | Devuelve el elemento actual de un array |
| each() | Obsoleto desde PHP 7.2. Devuelve el par clave-valor actual de un array |
| end() | Establece el puntero interno de un array en su último elemento |
| extract() | Importa variables en la tabla de símbolos actual desde un array |
| in_array() | Comprueba si un valor especificado existe en un array |
| key() | Obtiene una clave de un array |
| krsort() | Ordena un array asociativo en orden descendente, según la clave |
| ksort() | Ordena un array asociativo en orden ascendente, según la clave |
| list() | Asigna variables como si fueran un array |
| natcasesort() | Ordena un array usando un algoritmo de "orden natural" insensible a mayúsculas y minúsculas |
| natsort() | Ordena un array usando un algoritmo de "orden natural" |
| next() | Avanza el puntero interno de un array |
| pos() | Alias de current() |
| prev() | Retrocede el puntero interno de un array |
| range() | Crea un array que contiene un rango de elementos |
| reset() | Establece el puntero interno de un array en su primer elemento |
| rsort() | Ordena un array indexado en orden descendente |
| shuffle() | Mezcla un array |
| sizeof() | Alias de count() |
| sort() | Ordena un array indexado en orden ascendente |
| uasort() | Ordena un array por valores usando una función de comparación definida por el usuario y mantiene la asociación de índices |
| uksort() | Ordena un array por claves usando una función de comparación definida por el usuario |
| usort() | Ordena un array por valores usando una función de comparación definida por el usuario |
