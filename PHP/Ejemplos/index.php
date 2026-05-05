<?php
// Página principal de ejemplos - PHP/Ejemplos/index.php
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejemplos PHP — Índice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg bg-light mb-4">
      <div class="container">
        <a class="navbar-brand" href="#">Ejemplos PHP</a>
      </div>
    </nav>

    <main class="container">
      <div class="row align-items-center mb-3">
        <div class="col-md-8">
          <h1 class="mb-3">Página principal de ejemplos</h1>
          <p class="text-muted">Este índice contiene enlaces a ejemplos didácticos en PHP.</p>
        </div>
        <div class="col-md-4 text-md-end d-none d-md-block">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/27/PHP-logo.svg/1280px-PHP-logo.svg.png" alt="PHP logo" class="img-fluid" style="max-height:120px;">
        </div>
      </div>

      <div class="row gy-3">
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">Variables y sintaxis básica</h5>
              <p class="card-text">Ejemplos de declaración de variables, tipos (int, float, string, bool),
                operaciones aritméticas, concatenación e impresión.</p>
              <div class="mt-auto">
                <a href="Variables/index.php" class="btn btn-primary">Ver</a>
              </div>
            </div>
          </div>
        </div>

      </div>

      <hr class="my-4">
      <p class="text-muted small">Repositorio: ejemplos para la formación. Pulsa <b>Ver</b> para abrir cada demostración.</p>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
