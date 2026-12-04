<?php
$lineasDeBus = [
    ["Malaga","Ronda", 90,10],
    ["Churriana", "Malaga",20,3],
    ["Malaga","Granada",120,15],
    ["Torremolinos", "Malaga",30, 3.5]
];

$lineasDeBus [] = ["Marbella", "Torremolinos", 35, 5];
$lineasDeBus [] = ["Granada", "Archidona", 45, 10];

function ordenar($nColumna, $orden){

global $lineasDeBus;

    if($nColumna==1){
        $nColumna = array_column($lineasDeBus, 1);
    }elseif($nColumna==2){
        $nColumna = array_column($lineasDeBus, 2);
    }elseif($nColumna==3){
        $nColumna = array_column($lineasDeBus, 3);
    }else{
        $nColumna = array_column($lineasDeBus, 4);
    }

    array_multisort($nColumna, SORT_DESC, $lineasDeBus);

    if($orden == "A"){
    array_multisort($nColumna, SORT_ASC, $lineasDeBus);
    } 
    
    for ($i=0; $i < count($lineasDeBus); $i++) {  //AÑADIR COLUMNA TPO

    if ($lineasDeBus[$i][2]<=30) {
        $lineasDeBus[$i][4]="Corta distancia";
    }
    elseif($lineasDeBus[$i][2]>30 && $lineasDeBus[$i][2]<120) {
        $lineasDeBus[$i][4]="Media distancia";
    }else{
        $lineasDeBus[$i][4]="Larga distacia";
    }    
    }

?>

     <table border="1">
        <thead>
            <tr>
                <th>Origen</th>
                <th>Destino</th>
                <th>Duracion</th>
                <th>Precio</th>
                <th>Tipo</th>
            </tr>
        </thead>
        <tbody>
        <?php for ($i=0; $i < count($lineasDeBus); $i++) {       
            $color = match(true){
                ($lineasDeBus[$i][3]<10) => "blue",
                ($lineasDeBus[$i][3]<14) => "yellow",
                default => "red"
            } ;
         ?>
            <tr style="background-color:<?php echo $color ?>;">
                <?php for ($j=0; $j < count($lineasDeBus[$i]); $j++) { ?>
                <td><?= $lineasDeBus[$i][$j]?></td>
                <?php } ?>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
    <?php }  
    ordenar(1, "A"); ?>