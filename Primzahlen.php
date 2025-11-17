<!DOCTYPE html>
<html>
<head>
    <title>Primzahlen & Logarithmus</title>
</head>
<body>

<h2>Primzahlen & Logarithmus</h2>

<!-- Eingabeformular für Primzahlen -->
<form method="post">
    Zahl eingeben für Primzahlen:
    <input type="number" name="zahl" required>
    <button type="submit">Berechnen</button>
</form>

<hr>

<?php

// -----------------------------------------
//  TEIL 1: PRIMZAHLEN bis zur eingegebenen Zahl
// -----------------------------------------
if (isset($_POST['zahl'])) {

    $n = $_POST['zahl'];

    echo "<h3>Primzahlen von 1 bis $n:</h3>";

    // Zahlen von 2 bis n prüfen
    for ($i = 2; $i <= $n; $i++) {

        $isPrime = true;

        // Prüfen, ob i eine Primzahl ist
        for ($j = 2; $j <= $i / 2; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            echo $i . " ";
        }
    }
}

echo "<hr>";

// -----------------------------------------
//  TEIL 2: LOGARITHMUS von 1 bis 100
// -----------------------------------------

echo "<h3>Logarithmus-Ausgabe für 1 bis 100</h3>";

for ($i = 1; $i <= 100; $i++) {

    // log10 berechnen
    $log = log10($i);

    // Sterne sichtbar machen (x10)
    $sterne = str_repeat("*", intval($log * 10));

    echo "$sterne <br>";
}

?>

</body>
</html>
