<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularz i efekt działania w tym samym pliku</title>
</head>
<body>
    
    <form method="post">
        <label for="liczba1">Podaj liczbę 1:</label>
        <input type="number" name="liczba1" id="liczba1" require>
        <label for="liczba2">Podaj liczbę 2:</label>
        <input type="number" name="liczba2" id="liczba2">
        <button type="submit">Oblicz średnią</button>  
    </form>

    <?php
    if(isset($_POST['liczba1']) && isset($_POST['liczba2'])){

        $a =  $_POST['liczba1'];
        $b = $_POST['liczba2'];

        $srednia = ($a + $b) / 2;

        echo "Średnia liczb $a oraz {$_POST['liczba2']} wynosi $srednia";
    }


?>


    
</body>
</html>