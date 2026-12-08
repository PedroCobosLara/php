<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .error{
            color:red;
        }
        .acierto{
            color:green;
        }
    </style>
</head>
<body>
    <h4>Calculadora de IVA validada</h4>
    <?php
        // Declaramos las variables temporales vacías: la primera vez el formulario se crea sin valores
        $tmp_precio = "";
        $tmp_iva = "";
        $tmp_precio2 = "";

        require "funciones.php";

        if($_SERVER["REQUEST_METHOD"] == "POST"){

            //1. Recogida de datos en variables temporales
            $tmp_precio = trim($_POST["precio"] ?? "");

            // Los selects si no se escoge ninguno hace que la pareja clave-valor no exista
            // Por eso estamos obligados SI O SI a usar isset para los selects
            print_r($_POST);
            if(isset($_POST["iva"])) $tmp_iva = $_POST["iva"];
            else $tmp_iva = "";

            //2. VALIDACIÓN DEL PRECIO
            if($tmp_precio == ""){
                //NIVEL 1: Comprobar que no esté vacío
                $err_precio = "El precio es obligatorio";
            }else{
                //NIVEL 2: Validar que sea un número (float)
                // filter_var() con el filtro FILTER_VALIDATE_FLOAT ==> acepta tanto enteros como decimales
                $tmp_precio = filter_var($tmp_precio, FILTER_VALIDATE_FLOAT);
                if($tmp_precio === FALSE){
                    $err_precio = "El precio debe ser un número válido";
                }else{
                    //NIVEL 3: Validar que sea positivo y mayor a 0
                    if($tmp_precio<=0){
                        $err_precio = "El precio debe ser mayor a 0";
                    }else{
                        //NIVEL 4: Validar límite máximo razonable 
                        if($tmp_precio> 999999999.9){
                            $err_precio = "No eres el CEO de NVIDIA campeón";
                        }else{
                            // Si he llegao aquí, todo está bien así que ASIGNAMOS VALOR A LA VARIABLE DEFINITIVA
                            $precio = $tmp_precio;
                        }
                    }
                }
            }



            // PRECIO 2

            //1. Recogida de datos en variables temporales
            $tmp_precio2 = trim($_POST["precio2"] ?? "");

            // Los selects si no se escoge ninguno hace que la pareja clave-valor no exista
            // Por eso estamos obligados SI O SI a usar isset para los selects
            print_r($_POST);
            if(isset($_POST["iva"])) $tmp_iva = $_POST["iva"];
            else $tmp_iva = "";

            //2. VALIDACIÓN DEL PRECIO
            if($tmp_precio == ""){
                //NIVEL 1: Comprobar que no esté vacío
                $err_precio2 = "El precio es obligatorio";
            }else{
                //NIVEL 2: Validar que sea un número (int)
                // filter_var() con el filtro FILTER_VALIDATE_INT ==> acepta  enteros sin decimales
                $tmp_precio2 = filter_var($tmp_precio, FILTER_VALIDATE_INT);
                if($tmp_precio2 === FALSE){
                    $err_precio2 = "El precio debe ser un número válido, y debe ser sin decimales";
                }else{
                    //NIVEL 3: Validar que sea entre -100 y 100
                    if($tmp_precio2<=-100 || $tmp_precio2>=100){
                        $err_precio2 = "El precio debe ser entre -100 y 100";
                    }else{
                       
                            $precio2 = $tmp_precio2;
                        
                    }
                }
            }
            //3. Validacion del IVA
            $ivas_validos = ["general", "reducido", "superreducido"];

            if($tmp_iva==""){
                $errorIva="el IVA no puede estar vacio";
            }else{
                if(!in_array($tmp_iva, $ivas_validos)){
                    $errorIva="El tipo de IVA no es valido";
                }else {
                    $iva = $tmp_iva;
                }
            }
        }
    ?>
    <form action="" method="post">
        <label for="precio">Precio</label>
        <input type="text" name="precio" id="precio" value="<?= $tmp_precio ?>"><br>
        <?php 
        if(isset($err_precio)) echo "<p class='error'>$err_precio</p>";
        ?>
        <br>
        <label for="precio2">Precio2</label>
        <input type="text" name="precio2" id=""><br>
        <?php 
        if(isset($err_precio2)) echo "<p class='error'>$err_precio2</p>";
        ?>
        <!-- 
                precio2 solo puede ser un entero (no me vale decima) y debe de estar comprendido entre -100 y 100 
                mostrar los errores en el formulario (si es lo hay)
                en el caso de que no haya errores, mostar el precio 2 en el h2 de abajo junto con el precio 1
        -->
        <select name="iva" id="">
            <option selected disabled>-- ELIGE TIPO IVA --</option>
            <option value="general">General</option>
            <option value="reducido">Reducido</option>
            <option value="superreducido">Superreducido</option>
        </select>
        <input type="submit" value="Calcular PVP">
        <?php 
        if(isset($err_precio2)) echo "<p class='error'>$err_precio2</p>";
        ?>
    </form>
    <?php
    if(isset($precio)){
        calcularPVP($precio, $iva);

        echo "<h2 class='acierto'>PRECIO: $precio</h2>";
    }
       if(isset($precio2)){
        
        echo "<h2 class='acierto'>PRECIO: $precio2</h2>";
    }
    ?>
</body>
</html>