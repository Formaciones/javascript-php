# Variables

### Declaración de variables

```php
$name = 'Joe';     // string
$isActive = false; // boolean
$number = 32;      // integer
$amount = 91.90;   // float
```

## Variables predefinidas

- `$GLOBALS` — Accede a variables globales desde cualquier parte del script.
- `$_SERVER` — Información sobre cabeceras, rutas y scripts (p. ej. `$_SERVER['REQUEST_URI']`).
- `$_GET` — Recoge datos enviados en la URL o un formulario `GET`.
- `$_POST` — Recoge datos enviados por un formulario `POST`.
- `$_REQUEST` — Recoge datos de `GET`, `POST` y `COOKIE`.

Estas variables superglobales son muy útiles para acceder a información de la petición y del entorno.

## Funciones para manejo de variables (resumen)

- `boolval()` — Devuelve el valor booleano de una variable.
- `debug_zval_dump()` — Muestra información interna sobre el zval (poco usada en producción).
- `empty()` — Comprueba si una variable está vacía.
- `floatval()` — Convierte/obtiene el valor float de una variable.
- `get_defined_vars()` — Devuelve un array con todas las variables definidas.
- `get_resource_type()` — Devuelve el tipo de un recurso.
- `gettype()` — Devuelve el tipo de una variable (`string`, `integer`, etc.).
- `intval()` — Convierte/obtiene el valor entero de una variable.
- `is_array()` — Comprueba si es un array.
- `is_bool()` — Comprueba si es booleano.
- `is_callable()` — Comprueba si su contenido es invocable como función.
- `is_countable()` — Comprueba si es contable (`count()` aplicable).
- `is_float()` — Comprueba si es float (`is_double()` y `is_real()` son alias).
- `is_int()` — Comprueba si es entero (alias: `is_integer`, `is_long`).
- `is_iterable()` — Comprueba si se puede iterar.
- `is_null()` — Comprueba si es `NULL`.
- `is_numeric()` — Comprueba si es numérico o cadena numérica.
- `is_object()` — Comprueba si es objeto.
- `is_resource()` — Comprueba si es recurso.
- `is_scalar()` — Comprueba si es tipo escalar.
- `is_string()` — Comprueba si es string.
- `isset()` — Comprueba si existe y no es `NULL`.
- `print_r()` — Imprime información legible sobre arrays/objetos.
- `serialize()` — Genera representación serializada de un valor.
- `settype()` — Cambia el tipo de una variable.
- `strval()` — Convierte a string.
- `unserialize()` — Reconstruye un valor a partir de una cadena serializada.
- `unset()` — Elimina una variable.
- `var_dump()` — Muestra tipo y valor detallado (útil para depuración).
- `var_export()` — Devuelve/impirma una representación legible que puede ser evaluada.

Consejo rápido: para depuración en desarrollo usa `var_dump()` y `print_r()`; en producción evita imprimir estructuras grandes.

## Definir constantes

```php
define('NOMBRE', 'Valor', true); // case-sensitive depende del tercer parámetro (obsoleto usar true/false)
// También puedes usar const en el contexto de clases o a nivel de archivo
```

### Constantes mágicas de PHP

- `__LINE__` — Número de la línea actual.
- `__FILE__` — Ruta completa y nombre del archivo.
- `__DIR__` — Directorio del archivo.
- `__FUNCTION__` — Nombre de la función.
- `__CLASS__` — Nombre de la clase con su namespace.
- `__TRAIT__` — Nombre del trait.
- `__METHOD__` — Nombre del método de la clase.
- `__NAMESPACE__` — Nombre del namespace actual.

&nbsp;
# Operadores en PHP

## Operadores aritméticos

- `+` — Suma
- `-` — Resta
- `*` — Multiplicación
- `/` — División
- `%` — Módulo (resto)
- `**` — Exponenciación (PHP 5.6+)

## Operadores de asignación

- `+=` — a += b es lo mismo que a = a + b
- `-=` — a -= b es lo mismo que a = a - b
- `*=` — a *= b es lo mismo que a = a * b
- `/=` — a /= b es lo mismo que a = a / b
- `%=` — a %= b es lo mismo que a = a % b

## Operadores de comparación

- `==` — Igual (con conversión de tipos)
- `===` — Idéntico (igual y mismo tipo)
- `!=` o `<>` — Distinto
- `!==` — No idéntico
- `<` — Menor que
- `>` — Mayor que
- `<=` — Menor o igual
- `>=` — Mayor o igual
- `<=>` — Nave espacial: -1, 0 o 1 según comparación

## Operadores lógicos

- `and`, `or`, `xor` — Operadores lógicos en palabra clave
- `!` — Negación
- `&&`, `||` — And/Or con mayor precedencia

## Operadores bit a bit

- `&`, `|`, `^`, `~`, `<<`, `>>`

## Operador de control de errores

El prefijo `@` suprime mensajes de error de una expresión.

## Operador de ejecución

Las comillas invertidas (``) ejecutan comandos en el shell, pero su uso es poco recomendable por seguridad.

## Incremento/Decremento

- `++$v` — Incrementa y devuelve el valor.
- `$v++` — Devuelve y luego incrementa.
- `--$v` — Decrementa y devuelve.
- `$v--` — Devuelve y luego decrementa.

## Operadores de cadena

- `.` — Concatena cadenas.
- `.=` — Añade el contenido de la derecha a la izquierda.

## Tipos de cadenas en PHP (resumen)

- Comillas simples `'...'` — Interpretación literal (más rápidas).
- Comillas dobles `"..."` — Permiten escape y variables interpoladas.
- `heredoc` — `<<<IDENT` actúa como comillas dobles pero en varias líneas.
- `nowdoc` — Similar a `heredoc` pero sin interpolación.

Nota: las cadenas pueden contener variables, arrays y objetos si se usan comillas dobles o heredoc.

## Ejemplos de uso de cadenas

```php
// Concatenación
echo 'Hola ' . $name;

// Escape y nueva línea
echo "Hola Joe\nHola Jimmy";

// Interpolación
echo "Hola $name";

// Longitud
echo strlen($name);

// Recortar espacios
echo trim($text);

// Minúsculas/Mayúsculas
echo strtolower($email);
echo strtoupper($name);

// Primera letra en mayúscula
echo ucfirst($name);

// Reemplazar texto
echo str_replace('c', 'd', $text);

// Contiene (PHP 8)
var_export(str_contains($name, 'oe')); // true/false
```

## Funciones útiles de cadena (lista)

- `addcslashes` — Devuelve una cadena con barras invertidas delante de los caracteres especificados.
- `addslashes` — Devuelve una cadena con barras invertidas delante de los caracteres que deben escaparse.
- `bin2hex` — Convierte una cadena ASCII a su representación hexadecimal.
- `chop` — Elimina espacios u otros caracteres al final (alias de `rtrim`).
- `chr` — Devuelve el carácter correspondiente a un valor ASCII dado.
- `chunk_split` — Divide una cadena en fragmentos más pequeños.
- `convert_cyr_string` — Convierte una cadena de un conjunto de caracteres cirílico a otro.
- `convert_uudecode` — Decodifica una cadena codificada en uuencode.
- `convert_uuencode` — Codifica una cadena usando uuencode.
- `count_chars` — Devuelve información sobre los caracteres presentes en una cadena.
- `crc32` — Calcula un CRC de 32 bits para una cadena.
- `crypt` — Devuelve una cadena cifrada (hash) con distintos algoritmos.
- `echo` — Imprime una o varias cadenas.
- `explode` — Divide una cadena en un array usando un separador.
- `fprintf` — Escribe una cadena formateada en un flujo de salida especificado.
- `get_html_translation_table` — Devuelve la tabla de traducción usada por `htmlspecialchars()` y `htmlentities()`.
- `hebrev` — Transforma texto hebreo a texto visual.
- `hebrevc` — Convierte texto hebreo a texto visual e inserta saltos de línea HTML.
- `hex2bin` — Traduce valores hexadecimales a caracteres ASCII.
- `html_entity_decode` — Convierte entidades HTML a sus caracteres correspondientes.
- `htmlentities` — Convierte caracteres a entidades HTML.
- `htmlspecialchars_decode` — Convierte entidades HTML especiales a caracteres.
- `htmlspecialchars` — Convierte caracteres predefinidos a entidades HTML.
- `implode` — Une los elementos de un array en una cadena (alias `join`).
- `lcfirst` — Convierte a minúscula el primer carácter de una cadena.
- `levenshtein` — Calcula la distancia de Levenshtein entre dos cadenas.
- `localeconv` — Devuelve información de formato numérico y monetario del locale.
- `ltrim` — Elimina espacios u otros caracteres al inicio de una cadena.
- `md5` — Calcula el hash MD5 de una cadena.
- `md5_file` — Calcula el hash MD5 de un archivo.
- `metaphone` — Devuelve la clave metaphone de una cadena.
- `money_format` — Formatea una cadena como moneda (dependiente del locale; puede estar obsoleta en algunos S.O.).
- `nl_langinfo` — Devuelve información específica del locale.
- `nl2br` — Inserta saltos de línea HTML por cada nueva línea en la cadena.
- `number_format` — Formatea un número con separadores de miles.
- `ord` — Devuelve el valor ASCII del primer carácter de la cadena.
- `parse_str` — Analiza una cadena y asigna variables.
- `print` — Imprime una o varias cadenas (similar a `echo`).
- `printf` — Imprime una cadena formateada.
- `quoted_printable_decode` — Convierte una cadena quoted-printable a binario 8-bit.
- `quoted_printable_encode` — Codifica una cadena a quoted-printable.
- `quotemeta` — Añade una barra invertida antes de metacaracteres para expresiones regulares.
- `rtrim` — Elimina espacios u otros caracteres al final de una cadena.
- `setlocale` — Establece información de locale.
- `sha1` — Calcula el hash SHA-1 de una cadena.
- `sha1_file` — Calcula el hash SHA-1 de un archivo.
- `similar_text` — Determina la similitud entre dos cadenas.
- `soundex` — Calcula la clave soundex de una cadena.
- `sprintf` — Devuelve una cadena formateada.
- `sscanf` — Analiza una cadena con un formato especificado.
- `str_getcsv` — Parsea una cadena CSV a un array.
- `str_ireplace` — Reemplaza texto en una cadena de forma insensible a mayúsculas/minúsculas.
- `str_pad` — Rellena una cadena hasta una longitud determinada.
- `str_repeat` — Repite una cadena un número de veces.
- `str_replace` — Reemplaza texto en una cadena (sensible a mayúsculas/minúsculas).
- `str_rot13` — Aplica ROT13 a una cadena.
- `str_shuffle` — Mezcla aleatoriamente los caracteres de una cadena.
- `str_split` — Divide una cadena en un array de caracteres o segmentos.
- `str_word_count` — Devuelve el número de palabras en una cadena.
- `strcasecmp` — Compara dos cadenas sin sensibilidad a mayúsculas/minúsculas.
- `strcmp` — Compara dos cadenas (sensible a mayúsculas/minúsculas).
- `strcoll` — Compara dos cadenas según la configuración de locale.
- `strcspn` — Devuelve el número de caracteres hasta que aparece cualquiera de los caracteres especificados.
- `strip_tags` — Elimina etiquetas HTML y PHP de una cadena.
- `stripcslashes` — El opuesto de `addcslashes()`.
- `stripslashes` — El opuesto de `addslashes()`.
- `stripos` — Encuentra la posición de la primera ocurrencia de una subcadena (insensible a mayúsculas/minúsculas).
- `stristr` — Versión insensible a mayúsculas/minúsculas de `strstr()`.
- `strlen` — Devuelve la longitud de una cadena.
- `strnatcasecmp` — Comparación natural de cadenas sin sensibilidad a mayúsculas/minúsculas.
- `strnatcmp` — Comparación natural de cadenas sensible a mayúsculas/minúsculas.
- `strncasecmp` — Compara hasta N caracteres sin sensibilidad a mayúsculas/minúsculas.
- `strncmp` — Compara hasta N caracteres con sensibilidad a mayúsculas/minúsculas.
- `strpbrk` — Busca cualquiera de un conjunto de caracteres en una cadena.
- `strpos` — Devuelve la posición de la primera ocurrencia de una subcadena (sensible a mayúsculas/minúsculas).
- `strrchr` — Encuentra la última ocurrencia de un carácter en una cadena.
- `strrev` — Invierte una cadena.
- `strripos` — Encuentra la posición de la última ocurrencia (insensible a mayúsculas/minúsculas).
- `strrpos` — Encuentra la posición de la última ocurrencia (sensible a mayúsculas/minúsculas).
- `strspn` — Devuelve el número de caracteres iniciales que pertenecen a un conjunto dado.
- `strstr` — Busca la primera ocurrencia de una subcadena dentro de otra (sensible a mayúsculas/minúsculas).
- `strtok` — Divide una cadena en tokens usando delimitadores.
- `strtolower` — Convierte todos los caracteres a minúsculas.
- `strtoupper` — Convierte todos los caracteres a mayúsculas.
- `strtr` — Traduce ciertos caracteres en una cadena.
- `substr` — Devuelve una porción especificada de una cadena.
- `substr_compare` — Compara porciones de dos cadenas.
- `substr_count` — Cuenta ocurrencias de una subcadena.
- `substr_replace` — Reemplaza parte de una cadena por otra.
- `trim` — Elimina espacios u otros caracteres al inicio y final.
- `ucfirst` — Pone en mayúscula el primer carácter de una cadena.
- `ucwords` — Pone en mayúscula la primera letra de cada palabra.
- `vfprintf` — Escribe una cadena formateada en un flujo de salida.
- `vprintf` — Imprime una cadena formateada usando un array de argumentos.
- `vsprintf` — Devuelve una cadena formateada usando un array de argumentos.
- `wordwrap` — Ajusta una cadena a un ancho dado insertando saltos de línea.


## Números (funciones básicas)

```php
// Comprobar si es numérico
echo is_numeric('12.99'); // true

// Redondear
echo round(0.75); // 1
echo round(0.40); // 0

// Número aleatorio
echo rand(10, 100);
```

## Uso de operadores aritméticos con números (ejemplos)

```php
$a = 10;
$b = 3;

echo $a + $b; // 13
echo "\n";

echo $a - $b; // 7
echo "\n";

echo $a * $b; // 30
echo "\n";

echo $a / $b; // 3.3333333333333
echo "\n";

echo $a % $b; // 1 (resto)
echo "\n";

echo $a ** 2; // 100 (exponenciación)
echo "\n";

// Asignaciones combinadas
$a += 5; // ahora $a = 15
echo $a; // 15
echo "\n";

// Incremento/decremento
$x = 1;
echo ++$x; // 2 (pre-incremento)
echo "\n";
$y = 1;
echo $y++; // 1 (post-incremento, luego $y es 2)
echo "\n";
```

Estos ejemplos muestran operaciones básicas; en producción, ten en cuenta el tipo de datos (int/float) y la división por cero.

&nbsp;
# Variables de entorno

PHP puede leer variables de entorno de varias formas; a continuación se muestran las opciones más comunes con ejemplos.

- `getenv()` — Lee la variable del entorno del proceso:

```php
// Desde CLI o si el servidor pasa la variable al proceso
echo getenv('HOME');
echo getenv('PATH');
```

- `$_ENV` — Superglobal que puede contener variables de entorno (depende de `variables_order` en php.ini):

```php
echo $_ENV['HOME'] ?? 'no definida';
```

- `$_SERVER` — En servidores web algunas variables de entorno se exponen vía `$_SERVER` (p. ej. `$_SERVER['HTTP_HOST']` o variables con prefijo pasadas por el servidor):

```php
echo $_SERVER['REDIRECT_MYVAR'] ?? getenv('MYVAR');
```

- `putenv()` — Establece una variable de entorno para el proceso actual (no es persistente):

```php
putenv('MI_APP=produccion');
echo getenv('MI_APP');
```

- Funciones SAPI específicas: si usas Apache/mod_php, existen `apache_getenv()` / `apache_setenv()`.

- Cargar desde ficheros `.env`: para proyectos, es habitual usar una librería como `vlucas/phpdotenv` para cargar variables de entorno desde un archivo de proyecto.

Consideraciones y diferencias Windows vs Linux

- Nombres: en Windows los nombres de variables de entorno son insensibles a mayúsculas/minúsculas; en Linux son sensibles. Al leer con `getenv('Path')` puede comportarse distinto según S.O.
- Disponibilidad: en CLI normalmente heredamos las variables del entorno del usuario; en entornos web (Apache, Nginx+PHP-FPM, IIS) depende de la configuración del servidor y de `variables_order` / `clear_env`:
	- Apache/mod_php suele exponer variables definidas con `SetEnv` o `PassEnv`.
	- PHP-FPM puede limpiar el entorno a menos que se configure `env[VAR]=value` en la pool.
	- IIS en Windows expone algunas variables propias (p. ej. `USERNAME`) pero puede requerir configuración adicional para variables personalizadas.
- Seguridad: no confíes en variables de entorno para datos secretos si el servidor no está bien configurado; usa mecanismos seguros para gestionar secretos (Key Vaults, gestores de secretos, etc.).
- Formato de rutas: rutas y separadores difieren (`;` en Windows PATH vs `:` en Unix), tenlo en cuenta al procesar `PATH`.

Recomendación práctica

- Para aplicaciones, gestiona variables sensibles mediante un cargador de `.env` en desarrollo (`vlucas/phpdotenv`) y variables reales del entorno en producción (configuradas en el servidor o en el contenedor).
- Prueba el acceso a las variables tanto en CLI como en el SAPI que uses (FPM, Apache, IIS) porque el comportamiento puede variar.

### Habilitar `$_ENV` con `variables_order`

Para que `$_ENV` se rellene automáticamente, la directiva relevante en `php.ini` es `variables_order`. Debe incluir la letra `E` para exponer las variables de entorno:

```ini
variables_order = "EGPCS"
```

Significado:
- `E` → Variables de entorno (`$_ENV`)
- `G` → Variables GET (`$_GET`)
- `P` → Variables POST (`$_POST`)
- `C` → Cookies (`$_COOKIE`)
- `S` → Variables de servidor (`$_SERVER`)

Si quitas la `E`, `$_ENV` no se llenará automáticamente. Aun así, puedes seguir usando `getenv()` aunque `$_ENV` esté vacío.

### Definir variables de entorno en `php.ini` (ejemplo)

Puedes definir variables de entorno directamente en `php.ini` para que estén disponibles en el proceso PHP (útil en PHP-FPM o entornos controlados):

```ini
; Definir variables de entorno para PHP
env[APP_ENV] = "production"
env[DB_HOST] = "localhost"
```

Estas variables estarán disponibles en `$_ENV['APP_ENV']` y también vía `getenv('APP_ENV')`.

