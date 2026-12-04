<!DOCTYPE html>
<html lang='pl-PL'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>Wielkości czcionek</title>
    <link rel='stylesheet' href='wielkosci.css'>
</head>
<body>

<?php   
echo "<h3>Przykłady zmiennych</h3>";

$zmienna1 = 15;
$jaki = gettype($zmienna1);


echo "Zmienna jest równa: " . $zmienna1 . " !!! <br>"; //starszy sposób wyświetlenia
echo "Zmienna jest równa: $zmienna1 !!!"; //nowszy sposób wyświetlenia

echo "<br> Typ: $jaki <hr>";

$zmienna2 = "ADAM";
$zmienna3 = true;
$zmienna4 = 16.12;

$imiona = array("JAN","ADAM","PAWEŁ","WOJCIECH");


echo "Zmienna $zmienna1 jest typu: " . gettype($zmienna1) ."<br>";
echo "Zmienna $zmienna2 jest typu: " . gettype($zmienna2) ."<br>";
echo "Zmienna $zmienna3 jest typu: " . gettype($zmienna3) ."<br>";
echo "Zmienna $zmienna4 jest typu: " . gettype($zmienna4) ."<br>";

echo "Zmienna $imiona[2] jest typu: " . gettype($imiona[2]) ."<br>";


$imiona[4] = "Krzyś";
echo "Wszyskie imiona:  $imiona[0] , $imiona[1], $imiona[2],  $imiona[3], $imiona[4]";

//Operatory arytmetyczne -,+,*,/,%,
echo "<br>";

$potega = pow(5,3);
$pierwiastek = sqrt(25);

echo "Potęga: " . $potega . "<br>";
echo "Pierwiastek: ". $pierwiastek . "<br>";

$liczba_a = 115;
$liczba_b = 15;

echo "$liczba_a minus $liczba_b = " . $liczba_a / $liczba_b;



?>

</body>
</html>