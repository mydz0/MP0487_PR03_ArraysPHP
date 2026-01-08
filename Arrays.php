<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    /*. Deberá tener la solución a todos los ejercicios del 1 al 8 debidamente documentados . Los ejercicios que no estén con 
    comentarios explicando las decisiones de diseño y qué se está haciendo en cada caso, no serán valorados . */

    /* 1) Crea un array asociatvo con los siguientes datos y claves 
    nombre: Sara, apellido: Martínez, edad: 23, ciudad: Barcelona. */

    //read
    echo "<h3>Ejercicio 1</h3>";

    $datos = ["nombre" => "Sara", "apellido" => "Martínez", "edad" => 23, "ciudad" => "Barcelona"];

    $counter = 1;

    foreach ($datos as $value) {
        # code...
        echo "dato " . $counter++ . "º: " . "$value <br>";
    }


    echo "<br>";


    /*2) Muestra los valores del array del ejercicio 1 mostrando la clave y el valor utilizando foreach.*/

    //read
    echo "<h3>Ejercicio 2</h3>";

    $datos = ["nombre" => "Sara", "apellido" => "Martínez", "edad" => 23, "ciudad" => "Barcelona"];

    foreach ($datos as $key => $value) {
        # code...
        echo "$key: $value <br>";
    }

    echo "<br>";

    /*3) Modifica la edad del primer array a 24. Vuelve a mostrar toda su información.*/
    //update
    echo "<h3>Ejercicio 3</h3>";

    $datos["edad"] = 24;

    $counter = 1;

    foreach ($datos as $value) {
        # code...
        echo "dato " . $counter++ . "º: " . "$value <br>";
    }

    echo "<br>";

    /*4) Borra la ciudad del array y vuelve a mostrar toda su información usando la función var_dump.*/
    echo "<h3>Ejercicio 4</h3>";

    //borra la ciudad del array con el unset, es decir, lo quita de la lista
    //array_splice() function takes a length parameter that allows you to specify the number of items to delete.
    unset($datos["ciudad"]);

    //muestra los elementos de la lista, esto es para comprobar que el unset se haya aplicado
    var_dump($datos);

    echo "<br>";

    /*5) Crear un nuevo array con un valor separado por coma a partir de la cadena de texto $letters = “a,b,c,d,e,f”. Usando la función explode. 
    Muestra su información en orden descendente*/
    echo "<h3>Ejercicio 5</h3>";

    $letters = "a,b,c,d,e,f";
    $letters_array = explode(",", $letters);

    rsort($letters_array);

    $count = count($letters_array);

    for ($i = 0; $i < $count; $i++) {
        # code...
        $letter = $count - $i;
        $letters = $letters_array[$i];

        echo "letter " . $letter . "º: " . $letters . "<br>";
    }

    echo "<br>";

    /*6) Un profesor quiere registrar las notas de su clase en un array asociativo. 
    Las notas son las siguientes: Miguel: 5, Luís: 7, Marta: 10, Isabel: 8, Aitor: 4, Pepe: 1
    Guarda los datos en un array asociaƟvo en el orden previo y muéstralos ordenados de mayor a menor*/
    echo "<h3>Ejercicio 6</h3>";

    $alumnos = ["Miguel" => 5, "Luís" => 7, "Marta" => 10, "Isabel" => 8, "Pepe" => 1];

    echo "Notas de los alumnos: ";
    foreach ($alumnos as $key => $value) {
        # code...
        echo "$key: $value ";
    }

    echo "<br>";

    arsort($alumnos);

    echo "Notas de los alumnos: ";
    foreach ($alumnos as $key => $value) {
        # code...
        echo "$key: $value ";
    }

    echo "<br>";


    /*7) Calcula la media de las notas y muéstrala con solo 2 decimales. 
    Además, muestra los nombres de los alumnos cuya nota esté por encima de la media.*/
    echo "<h3>Ejercicio 7</h3>";

    $avarageNotas = array_sum($alumnos) / count($alumnos);
    $avarage = number_format($avarageNotas, 2);
    echo "Media de las notas: $avarage <br>";
    echo "Alumnos con nota por encima de la media: <br>";


    foreach ($alumnos as $key => $value) {
        # code...
        if ($value > $avarageNotas) {
            # code...
            echo "$key <br>";
        }
    }

    /*8) Busca en el array la nota más alta (debe hacerse mediante código). 
    Muestra la nota y el nombre del mejor alumno de la clase. 
    Deberá funcionar para cualquier valor del array.*/
    echo "<h3>Ejercicio 8</h3>";
    
    $notaMax = max($alumnos);
    $mejorAlumno = array_search($notaMax, $alumnos);


    echo "La nota mas alta es $notaMax y el mejor alumno es $mejorAlumno";

    ?>
</body>

</html>