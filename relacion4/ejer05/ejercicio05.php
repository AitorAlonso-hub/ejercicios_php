<?php
class Restaurante
{
    public string $nombre;
    public string $tipoCocina;
    public array $ratings;

    function __construct($nombre, $tipoCocina, $ratings = [])
    {
        $this->nombre = $nombre;
        $this->tipoCocina = $tipoCocina;
        $this->ratings = $ratings;
    }
    public function __destruct() {}

    public function __toString(): string
    {
        $ratingsStr = implode(",", $this->ratings);
        return "Restaurante: {$this->nombre}, Tipo Cocina: {$this->tipoCocina}, Valoraciones: {$ratingsStr}";
    }

    public function obtenerNumeroRatings(): int
    {
        return count($this->ratings);
    }

    public function anadirRating(int $rating): void
    {
        $this->ratings[] = $rating;
    }

    public function anadirRatings(array $nuevoRatings): void
    {
        $this->ratings = array_merge($this->ratings, $nuevoRatings);
    }

    public function calcularMedia(): float
    {
        //comprobación de seguridad: si el array está vacio, devolvemos 0 para evitar una operación por 0.
        if (empty($this->ratings)) {
            return 0;
        }
        //esto se puede meter en un else
        return array_sum($this->ratings) / count($this->ratings);
    }
}
$miRestaurante = new Restaurante("La Cantina", "Mexicana", []);

echo $miRestaurante . "<br>";

$miRestaurante->anadirRating(5);

echo $miRestaurante . "<br>";

$miRestaurante->anadirRatings([6, 8, 9]);

echo "Numero de ratings: " . $miRestaurante->obtenerNumeroRatings() . "<br>";

echo "Rating medio: " . $miRestaurante->calcularMedia() . "<br>";


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Relación 4 - Ejercicio 5</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

</body>

</html>