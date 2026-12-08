<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <body>
        <?php
        /*
preg_replace() -> comprueba si una cadena coincide con un patrón definido por una exp reg y reemplaza en caso de encontrar por otra cadena

 * \d: un dígito (0-9)
 * \w: un carácter alfanumérico (letras y números)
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
 * (?=...) es una búsqueda anticipada positiva que verifica que la condición dentro de los paréntesis esté presente en algún lugar de la cadena
 *
 *
 */
        $cadena = "hola123";
        $booleano = preg_match('/\d+/', $cadena);
        $reemplazado = preg_replace('/\d+/', "", $cadena);

        /**
         * EJERCICIO 1: Detectar si contiene números
         */

        $cadena1 = "Hola1";
        if (preg_match('/\d/', $cadena1)) {
            echo "$cadena1 tiene números";
        } else {
            echo "$cadena1 NO tiene números";
        }

        /**
        * EJERCICIO 4: La cadena debe empezar por al menos un número y debe terminar con una letra en mayúscula
        */

            echo "<h2>Ej4</h2>";
            $cadena = "Las cajas de tampones deben costar 0€";
            //if(preg_match('/\d+/', $cadena)){
            if(preg_match('/^\d .*[A-Z]$/',$cadena)){
                echo "$cadena cumple ";
            }else{
                echo "$cadena NO cumple";
            }

        /**
         * EJERCICIO 5: La cadena debe empezar por UN SOLO DÍGITO. Terminar por UNA O MÁS LETRAS EN MAYÚSCULA. En medio solo puede haber vocales en minúscula.
         */
        echo "<h2>Ej5</h2>";
        $cadena = "2aaaLO";
        
        if(preg_match('/^\d [aeiou]*[A-Z]+$/',$cadena)){
            echo "$cadena BIEN";
        }else{
            echo "$cadena MAL";
        }

        /**
         * EJERCICIO 6: Un código de 3 letras mayúsculas (Pistilla: teneis que usar si o si el ^ y el $)
         */
        echo "<h2>Ej6</h2>";
        $cadena = "SAL";
        if(preg_match('/^[A-Z][A-Z][A-Z]$/',$cadena)){
        // MEJOR SOLUCION if(preg_match('/^[A-Z]{3}$/',$cadena)){
            echo "$cadena --- BIEN";
        }else{
            echo "$cadena --- MAL";
        }


        /**
         * EJERCICIO 7: Teléfono español (9 dígitos)
         * 
         */
        echo "<h2>Ej7</h2>";
        $cadena = "744602619";
        if(preg_match('/^\d{9}$/',$cadena)){
            echo "$cadena --- BIEN";
        }else{
            echo "$cadena --- MAL";
        }

         /* 
         * EJERCICIO Iker: Telf español pero además especificando que debe empezar por 9,7 o 6
         */

        echo "<h2>Ej IKER</h2>";
        $cadena = "+34744602619";
        if(preg_match('/^[+][3][4][976]\d{8}$/',$cadena)){
            echo "$cadena --- BIEN";
        }else{
            echo "$cadena --- MAL";
        }

        /* EJERCICIO Charles: Especificar también el prefijo español (+34 y 9 dígitos después) */

        echo "<h2>Ej Charler</h2>";
        $cadena = "744602619";
        if(preg_match('/^[+][3][4]\d{9}$/',$cadena)){
            echo "$cadena --- BIEN";
        }else{
            echo "$cadena --- MAL";
        }
        
        /* EJERCICIO 8: Crear un nombre usuario puede contener
            - 3 a 15 caracteres
            - Puede contener letras, numeres, guion (-) y guion bajo (_)

            8.1: Debe de contener al menos una mayuzcula, una minuscula y caracter.
                PISTA => Se hace con un lookhead
                ^{?=.*[a-z]} => verifica que haya al menos una minuscula / SE PONE AL PRINCIPIO Y ES COMO EL APARTADO DE BUSQUEDA (busca si contiene y obliga a contenerlo)
        */
        
        echo "<h2>Ejercio 8.1</h2>";
        $cadena = "7?xL";
        if(preg_match('/^{?=.*[a-z]}{?=.*[A-Z]}{?=.*[!|@"#$%&/()=?¿^*{}¡ç]} [a-z A-z 0-9 !|@"#$%&/()=?¿^*{}¡ç]{3-15}$/',$cadena)){
            echo "$cadena --- BIEN";
        }else{
            echo "$cadena --- MAL";
        }

        ?>
    </body>

</html>
</body>

</html>