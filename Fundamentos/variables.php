<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        function contarDeDosEnDos(){
            static $num = 2;
                $num = ($num + 2);
            echo "$num<br>";
        }
        contarDeDosEnDos();
        contarDeDosEnDos();
        contarDeDosEnDos();
    ?>
</body>
</html>