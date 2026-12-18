<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NWD</title>
</head>
<body>

<form>
    <label>
        Podaj liczbę 1: 
        <input type="number" name="liczba1">
    </label>
    <label for="l2"> Podaj liczbę 2: </label> 
    <input type="number" name="liczba2" id="l2">
    <button>Oblicz NWD</button>
</form>
<?php

if(isset($_GET['liczba1']) &&isset($_GET['liczba2'])){
$a = $_GET['liczba1'];
$b = $_GET['liczba2'];

while($a != $b){
    if($a > $b){
        $a = $a - $b;
    }
    else
        {
            $b = $b - $a;
        }
}

echo "NWD jest równe: $a";
}
else{
    echo "Nie podałeś jescze liczb";
}
?>

    
</body>
</html>