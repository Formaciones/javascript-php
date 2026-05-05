<?php 
    // Comentarios en PHP

    # Comentario en PHP

    /*
        Comentarios en Bloque - PHP
    */

    $color = "green";

    $nombre = "Borja";
    $apellido = "Cabeza";
    $nombreCompleto = $nombre . " " . $apellido;

    $num1 = 10;
    $num2 = 30;
    $pi = 3.1416;
    $activo = true;

    $suma = $num1 + $num2;
?>

<!-- Comentarios HTML -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        #title-demo {
            color: orange;
        }

        .text-demo {
            color: <?= $color ?>;   /* <?php echo "$color" ?> */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-light mb-4">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Ejemplos PHP</a>
        </div>
    </nav>

    <main class="container">
        <div class="row align-items-center mb-3">
            <div class="col-md-8">
                <h1 class="mb-3">Sintaxis Básica y Variables</h1>
                <p class="text-muted">Ejemplos de declaración de variables, tipos (int, float, string, bool), operaciones aritméticas y concatenación.</p>
            </div>
            <div class="col-md-4 text-md-end d-none d-md-block">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/27/PHP-logo.svg/1280px-PHP-logo.svg.png" alt="PHP logo" class="img-fluid" style="max-height:120px;">
            </div>
            <br />
            <div class="mt-4">        
                <a href="../index.php" class="btn btn-primary ms-2">Volver</a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                    <hr />
                    <p id="title-demo" class="text-demo text-demo2"><?php echo "Este texto se ha generado con PHP"  ?></p>
                    <?php echo "<p>Mi nombre es $nombreCompleto</p>" ?> 
                    <p><b>Suma (num1 + num2):</b> <?= $suma ?></p>
                    <hr />

                    <!-- Ejemplos: declaración de variables y operaciones -->
                    <h2>Ejemplos: Variables y Operaciones</h2>
                    <?php
                            // Tipos básicos
                            $entero = 7;               // integer
                            $decimal = 3.14;          // float
                            $texto = "Hola";         // string
                            $booleano = false;        // boolean

                            // Operaciones aritméticas
                            $a = 12;
                            $b = 5;
                            $suma_ab = $a + $b;       // 17
                            $resta_ab = $a - $b;      // 7
                            $mul_ab = $a * $b;        // 60
                            $div_ab = $a / $b;        // 2.4
                            $mod_ab = $a % $b;        // 2 (resto)

                            // Incremento / Decremento
                            $i = 0;
                            $i++; // ahora 1
                            $i += 2; // ahora 3

                            // Concatenación de strings
                            $saludo = $texto . ", " . $nombre; // "Hola, Borja"
                            // Interpolación (solo con comillas dobles)
                            $saludo2 = "{$texto}, {$nombre}!";

                            // Casting y comprobaciones de tipo
                            $num_str = "10";
                            $num_cast = (int) $num_str; // 10 como entero

                            // Arrays simples y asociativos (ejemplo breve)
                            $frutas = ["naranja", "limón", "pomelo", "líma", "mandarina"];
                            $persona = ["nombre" => "Eva", "edad" => 31];

                            // Mostrar resultados
                            echo "<p><b>Entero:</b> $entero, <b>Float:</b> $decimal, <b>Booleano:</b> " . ($booleano ? 'true' : 'false') . "</p>";
                            echo "<p><b>Suma:</b> $suma_ab, <b>Resta:</b> $resta_ab, <b>Mul:</b> $mul_ab, <b>Div:</b> $div_ab, <b>Mod:</b> $mod_ab</p>";
                            echo "<p><b>Incremento ejemplo (i):</b> $i</p>";
                            echo "<p><b>Concatenación:</b> $saludo</p>";
                            echo "<p><b>Interpolación:</b> $saludo2</p>";
                            echo "<p><b>Cast de string a int:</b> $num_cast (tipo: " . gettype($num_cast) . ")</p>";
                            echo "<p><b>Array de ejemplo (frutas):</b> " . implode(', ', $frutas) . "</p>";
                            echo "<p><b>Array asociativo (persona):</b> Nombre: " . $persona['nombre'] . ", Edad: " . $persona['edad'] . "</p>";

                            // Comparaciones
                            echo "<p><b>Comparaciones:</b> (5 == '5')? " . ((5 == '5') ? 'true' : 'false') . "; (5 === '5')? " . ((5 === '5') ? 'true' : 'false') . "</p>";

                            // Usar funciones útiles
                            echo "<p><b>Count(frutas):</b> " . count($frutas) . "</p>";
                            echo "<p><b>¿Existe 'limón' en frutas?:</b> " . (in_array('limón', $frutas) ? 'sí' : 'no') . "</p>";
                    ?>

                    <hr />
                    <p><b>Hostname (ENV):</b> <?php echo $_ENV['TEMP'] ?? 'no disponible' ?></p>
                    <p><b>Hostname (getenv):</b> <?php echo getenv('TEMP') ?: 'no disponible' ?></p>
            </div>
        </div>
    </main>
    <br />
    <br />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>