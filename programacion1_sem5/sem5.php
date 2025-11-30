<?php

$reservaciones = array(
//Reservacion 1:
    array(
"nombre" => "Ricardo Salazar",
"telefono" => "973282330",
"cantidadPersonas" => 10,
"fecha" => "2025/09/14",
"hora" => "17:00",
"area" => "Comedor Principal"
    ),
//Reservacion 2:
array(
"nombre" => "Constanza Ramirez",
"telefono" => "977502856",
"cantidadPersonas"=> 2,
"fecha" => "2025/09/15",
"hora"=> "18:00",
"area" => "Terraza"
 )
//Se pueden agregar mas reservaciones, puse 2 para comprobar que funcione el codigo.
);

//Arreglos para acumular el total de comensales por dia y por area.
$ComensalesPorDia = [];
$ComensalesPorArea = [];

//Nombre de los dias de semana, para mostrarlos como cadena y no como un entero.
$dias = array("Lunes","Martes","Miercoles","Jueves","Viernes","Sabado","Domingo");

/* Aqui transformamos la fecha en un timestamp con "strtotime", para luego leerlo con "date("N")" para
transformalo al dia de semana que corresponde, restandole 1 para que coincida con el arreglo
"$dias", y posteriormente guardarlo en "$diaSemana", luego mostramos los datos importantes por pantalla */
foreach ($reservaciones as $reserva) {
    $diaSemana = $dias[date("N",strtotime($reserva["fecha"]))-1];
    echo "El dia de la reserva es: ".$diaSemana."<br>";
    echo "La cantidad de personas es: ".$reserva["cantidadPersonas"]."<br>";
    echo "El area de la reserva es: ".$reserva["area"]."<br>"."<br>";

/*Acumulamos comensales por dia
Utilizamos "!isset", para afirmar: "si NO existen, entonces...iniciamos en 0 y sumamos" */
if (!isset($ComensalesPorDia[$diaSemana])){
    $ComensalesPorDia[$diaSemana] = 0;
}   
$ComensalesPorDia[$diaSemana] += $reserva["cantidadPersonas"];

/*Acumulamos comensales por area
Utilizamos "!isset" nuevamente, para verificar si la entrada existe o no, y si no, la creamos en 0
Y sumamos a continuacion, asi no reemplazamos cada vez el acumulador.*/
if (!isset($ComensalesPorArea[$reserva["area"]])){
    $ComensalesPorArea[$reserva["area"]] = 0;
}
$ComensalesPorArea[$reserva["area"]] += $reserva["cantidadPersonas"];
}

/*Finalmente, mostramos el reporte final, utilizando la estructura de control de flujo "foreach"
asi recorremos el resumen acumulado y vemos cuantos comensales hay en cada dia. */
foreach ($ComensalesPorDia as $dia => $total){
echo "El total de comensales del dia ".$dia." es: ".$total."<br>";
}
echo "<br>";
foreach ($ComensalesPorArea as $area => $total){
echo "El total de comensales del area ".$area." es: ".$total. "<br>";
}

?>