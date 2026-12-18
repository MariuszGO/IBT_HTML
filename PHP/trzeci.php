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

//Switch
$dzien = 31;


switch($dzien){
    case 0:
            echo "poniedziałek";
            break;
    case 1:
            echo "wtorek";
            break;
    case 2:
            echo "środa";
            break;
    case 3:
            echo "czwartek";
            break;
    case 4:
            echo "piątek";
            break;
    case 5:
            echo "sobota";
            break;
    case 6:
            echo "niedziela";
            break;
    default:
            echo "niepoprawna wartość";
            break;
            }
    
    $miesiac = "styczen";

    switch($miesiac){
    case "styczen":
            echo "Jest miesiąc Styczeń $miesiac";
            
            break;
    case "luty":
            echo "Jest miesiąc Luty";
            break;
    case "marzec":
            echo "Jest miesiąc Marzec";
            break;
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

//while

echo "<br>while<br>";
$zmienna = -5;
while($zmienna <=  10){
echo "Dzień dobry <BR> ";
$zmienna++;
}

echo "<br>do while<br>";
//do while
$zmienna = -5;
do{
echo "Dzień dobry <BR> ";
$zmienna++;
}while($zmienna <=  10);

?>