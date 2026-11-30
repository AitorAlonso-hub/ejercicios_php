<?php

// Array con los platos
$menu = [
    'entrante' => ['Ensalada César', 'Hummus', 'Boquerones al natural'],
    'primero' => ['Gazpachuelo', 'Salmorejo', 'Ajo Blanco'],
    'segundo' => ['Fritura Malagueña', 'Conejo al ajillo', 'Pisto con huevo'],
    'postre' => ['Helado 3 sabores', 'Flan', 'Tarta de Queso']
];

// Array asociativo con las imágenes de los primeros platos
$imagenes = [
    'Gazpachuelo' => './imgs_ej19/gazpachuelo.jpg',
    'Salmorejo' => './imgs_ej19/salmorejo.png',
    'Ajo Blanco' => './imgs_ej19/ajoblanco.png'
];

// Función para seleccionar un plato aleatoriamente.
// La tercera opción aparece dos veces en el array,
// por lo que tiene el doble de probabilidades.
function seleccionarPlato($platos)
{
    $opciones = [
        $platos[0],
        $platos[1],
        $platos[2],
        $platos[2]
    ];

    $indice = array_rand($opciones);

    return $opciones[$indice];
}

$numeroMenus = "";
$menusSugeridos = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numeroMenus = $_POST["numeroMenus"];

    if (
        filter_var($numeroMenus, FILTER_VALIDATE_INT) !== false &&
        $numeroMenus >= 1 &&
        $numeroMenus <= 20
    ) {

        for ($i = 0; $i < $numeroMenus; $i++) {

            $menuSugerido = [];

            // Seleccionamos un plato de cada categoría
            foreach ($menu as $categoria => $platos) {
                $menuSugerido[$categoria] = seleccionarPlato($platos);
            }

            // Guardamos la imagen correspondiente al primer plato
            $menuSugerido['imagen'] = $imagenes[$menuSugerido['primero']];

            $menusSugeridos[] = $menuSugerido;
        }
    } else {
        $error = "Introduce un número entero entre 1 y 20.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ejercicio 19 - Menús sugeridos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-primary text-white text-center p-4">
        <h1>Restaurante PHP</h1>
        <p class="mb-0">Generador de menús sugeridos</p>
    </header>

    <main class="container mt-5 mb-5">

        <div class="card shadow mb-4">

            <div class="card-header bg-primary text-white">
                <h2 class="h4 mb-0">Generar menús</h2>
            </div>

            <div class="card-body">

                <form method="POST" action="">

                    <div class="mb-3">
                        <label for="numeroMenus" class="form-label">
                            ¿Cuántos menús quieres generar?
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            id="numeroMenus"
                            name="numeroMenus"
                            min="1"
                            max="20"
                            required
                            value="<?= htmlspecialchars((string)$numeroMenus) ?>">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Generar menús
                    </button>

                </form>

            </div>
        </div>

        <?php if (isset($error)): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($menusSugeridos)): ?>

            <h2 class="text-center mb-4">Tus menús sugeridos</h2>

            <div class="row">

                <?php foreach ($menusSugeridos as $indice => $menuSugerido): ?>

                    <div class="col-md-6 col-lg-4 mb-4">

                        <div class="card shadow h-100">

                            <div class="card-header bg-success text-white">
                                <h3 class="h5 mb-0">
                                    Menú <?= $indice + 1 ?>
                                </h3>
                            </div>

                            <img
                                src="<?= htmlspecialchars($menuSugerido['imagen']) ?>"
                                class="card-img-top"
                                alt="<?= htmlspecialchars($menuSugerido['primero']) ?>"
                                style="height: 200px; object-fit: cover;">

                            <div class="card-body">

                                <h5 class="text-primary">Entrante</h5>
                                <p><?= htmlspecialchars($menuSugerido['entrante']) ?></p>

                                <h5 class="text-primary">Primer plato</h5>
                                <p><?= htmlspecialchars($menuSugerido['primero']) ?></p>

                                <h5 class="text-primary">Segundo plato</h5>
                                <p><?= htmlspecialchars($menuSugerido['segundo']) ?></p>

                                <h5 class="text-primary">Postre</h5>
                                <p class="mb-0"><?= htmlspecialchars($menuSugerido['postre']) ?></p>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <footer class="bg-danger text-white text-center p-3">
        Ejercicios PHP - Relación 3
    </footer>

</body>

</html>