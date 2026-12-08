<?php

function depurar ($texto){   
    $textoLimpio = preg_replace('/\s+/u', ' ', $texto);

    return trim($textoLimpio ?? $texto);
}

?>