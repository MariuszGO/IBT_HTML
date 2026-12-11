<?php
$liczba1 = 1000;
$liczba2 = 130;

// = przypisz
// == czy są równe
// === czy są równe i są tego samego typu
// != różne
// > < <= >=

// I Sposób
if($liczba1 == $liczba2){
    echo "Liczby są równe";
}
if($liczba1 > $liczba2){
    echo "Liczby pierwsza jest większa";
}
if($liczba1 < $liczba2){
    echo "Liczby druga jest większa";
    }

// II sposób

if($liczba1 == $liczba2){
    echo "Liczby są równe";
}elseif($liczba1 > $liczba2){
    echo "Liczby pierwsza jest większa";
}
else{
    echo "Liczby druga jest większa";
    }

    echo "<br><br>";
$haslo = "Admin123";


if($haslo != "Admin123"){
    echo "błędne hasło";
}

//Pętle
//for

$imiona = array("JAN","ADAM","PAWEŁ","WOJCIECH","CEZARY");


echo "<br><br>";
for ($i = 0 ; $i < 10 ; $i++){
    echo $i+1 . "Dzień dobry <BR> ";
}
echo "<br> FOR:<br>";
for ($i=0; $i < sizeof($imiona); $i++){
    echo $imiona[$i] . " ";
}
echo "<br>FOREACH:<br>";
//foreach

foreach($imiona as $klucz){
    echo $klucz." ";
}


?>