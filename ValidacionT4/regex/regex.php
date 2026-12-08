<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expresiones regulares</title>
    <link rel="stylesheet" href="../../css/explicaciones.css">
</head>
<body>
    <?php
    /**
     * preg_match() => comprueba si una cadena coincide con un patrón definido por una expresión regular
     * preg_replace() => comprueba si una cadena coincide con un patrón definido por una exp reg y reemplaza en caso de encontrar por otra cadena
     * 
     * \d: un dígito (0-9)
     * \w: un carácter alfanumérico (letras y numéros)
     * \s: un espacio en blanco
     * .: cualquier cosa exceptuando salto de línea
     * 
     * +: uno o más de la expresión anterior
     * *: cero o más de la expresión anterior
     * ?: uno o cero de la expresión anterior
     * ^: comienza con
     * $: termina por
     * []: define un conjunto de caracteres que puede coincidir con uno cualquiera de los caracteres de dentro
     * (...|...|...): define un grupo de opciones y selecciona la que coincida
     * 
     * (?=...)  es una búsqueda anticipada positiva que verifica que la condición dentro de los paréntesis esté presente en algún lugar de la cadena
     * 
     *
     */
    $booleano = preg_match('/\d+/', $cadena);
    $reemplazado = preg_replace('/\d+/', "", $cadena);

    /**
     * EJERCICIO 1: Detectar si contiene números
     */
    echo "<h2>Ej1</h2>";
    $cadena1 = "Hola1";
    if(preg_match('/\d/', $cadena1)){
        echo "$cadena1 tiene números";
    }else{
        echo "$cadena1 NO tiene números";
    }
    /**
     * EJERCICIO 2: Detectar espacios en blanco
     */
    echo "<h2>Ej2</h2>";
    $cadena1 = "Tamponesgratis";
    if(preg_match("/\s/",$cadena1)){
        echo "$cadena1 tiene al menos un espacio en blanco";
    }else{
        echo "$cadena1 NO tiene un espacio en blanco";
    }

    /**
     * EJERCICIO 3: Buscar que la cadena tenga uno o más dígitos consecutivos
     * EJERCICIO 3.1: Busca que al menos haya dos dígitos seguidos
     */
    echo "<h2>Ej3</h2>";
    $cadena = "Las cajas de tampones deben costar 0€";
    //if(preg_match('/\d+/', $cadena)){
    if(preg_match('/\d{2,}/',$cadena)){
        echo "$cadena contiene dos o más números consecutivos";
    }else{
        echo "$cadena NO contiene dos o más números consecutivos";
    }

    /**
     * EJERCICIO 4: La cadena debe empezar por al menos un número y debe terminar con una letra en mayúscula
     */
    echo "<h2>Ej4</h2>";
    $cadena = "as__dA";
    //if(preg_match('/\d+/', $cadena)){
    if(preg_match('/^\d+\w*[A-Z]$/',$cadena)){
        echo "$cadena BIEN";
    }else{
        echo "$cadena MAL";
    }

    /**
     * EJERCICIO 5: La cadena debe empezar por UN SOLO DÍGITO. Terminar por UNA O MÁS LETRAS EN MAYÚSCULA. En medio solo puede haber vocales en minúscula.
     */
    echo "<h2>Ej5</h2>";
    $cadena = "as__dA";
    //if(preg_match('/\d+/', $cadena)){
    if(preg_match('//',$cadena)){
        echo "$cadena BIEN";
    }else{
        echo "$cadena MAL";
    }

    /**
     * EJERCICIO 6: Un código de 3 letras mayúsculas (Pistilla: teneis que usar si o si el ^ y el $)
     */
    echo "<h2>Ej6</h2>";
    $cadena = "AAAA";
    //if(preg_match('/\d+/', $cadena)){
    if(preg_match('/[A-Z]{3}/',$cadena)){
        echo "$cadena BIEN";
    }else{
        echo "$cadena MAL";
    }

    /**
     * EJERCICIO 7: Teléfono español (9 dígitos)
     * EJERCICIO Iker: Telf español pero además especificando que debe empezar por 9,7 o 6
     * EJERCICIO Charles: Especificar también el prefijo español (+34 y 9 dígitos después)
     * EJERCICIO Manu: Especificar también el prefijo español (+34 y 9 dígitos después y el primer dígito del número debe ser 9,7 o 6)
     */
    echo "<h2>Ej7</h2>";
    /**
     * EJERCICIO 8: Crear un nombre de usuario con las siguientes especificaciones:
     * - De 3 a 15 caracteres
     * - Puede contener letras, números, guión (-) y guión bajo (_)
     * 
     * EJERCICIO Extraoridinario (Alberto):
     * - De 3 a 15 caracteres
     * - Debe contener al menos una minúscula, al menos una mayúscula, al menos un número y al menos un carácter especial (-_#!&*?@) PISTILLA: hay que usar lookahead porque a diferencia del 8 normal, en este caso da igual donde aparezca cada cosa pero tiene que aparecer mientras que en el normal puede aparecer o no
     * (?=.*[a-z]) => verifica que haya al menos una minúscula (sin consumir caracteres)
     * 
     */
    ?>
</body>
</html>