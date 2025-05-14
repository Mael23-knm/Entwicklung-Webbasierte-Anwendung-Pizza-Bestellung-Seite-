<?php
// Formularverarbeitung
$ausgabe = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ausgabe .= "<h2>Gesamte Bestellungen:</h2>";

    if (!empty($_POST['pizza'])) {
        $ausgabe .= "<ul>";
        foreach ($_POST['pizza'] as $pizza) {
            $ausgabe .= "<li>" .$pizza. "</li>";
        }
        $ausgabe .= "</ul>";
    } else {
        $ausgabe .= "<p> oups keine Pizza würde ausgewählt.</p>";
    }

    if (!empty($_POST['adresse'])) {
        $ausgabe .= "<h3>Lieferadresse: ".$_POST['adresse']. "</h3>";
    } else {
        $ausgabe .= "<p>Leider wurde Keine Adresse angegeben.</p>";
    }
}

// HTML mit Heredoc ausgeben
echo <<<HTML
<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" />
    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="XXX.css"/> -->
    <!-- für später: JavaScript include -->
    <!-- <script src="XXX.js"></script> -->
    <title>Pizza Bestellung's Seite</title>
</head>
<body>
   <header class = "container ">
         <section class = "container">
            <h1>Bestellung</h1>
            <h2>SpeiseKarte</h2>
            <img src = "margherita.jpg" alt="Pizza" width="150" height = "150">
            <h3>Margherita</h3>
            <p>4,00 €</p>
            <img src = "salami.jpg" alt="Pizza" width="150" height = "150">
            <h3>Salami</h3>
            <p>4,50 €</p>
            <img src = "hawaii.jpg" alt="Pizza" width="150" height = "150">
            <h3>Hawaii</h3>
            <p>5,50 €</p>
            <h1> Warenkorb</h1>
            <form method ="post" action = "https://echo.fbi.h-da.de/" accept-charset="utf-8">
            <select name = "pizza[]" multiple size = "5" tabindex = "1">
                <option value ="Margherita" selected >Margherita</option>
                <option value ="Salami">Salami</option>
                <option value ="Hawaii">Hawaii</option>
            </select>
            <p> 14,50 € </p>
            <input type = "text" name= "adresse" value = "" placeholder=" Ihre Adresse" ><br>
            <button type="reset" accesskey="b" tabindex="2"> Alle Löschen </button>
            <button type ="reset" accesskey="b" tabindex="3"> Auswahl Löschen </button>
            <button type ="submit" accesskey="b" tabindex="4"> Bestellen </button>
            </form>
            
            $ausgabe
         </section>
   </header>
   <footer>
    <p> diese Seite würde von Mael entwickelt</p>
   </footer>
</body>
</html>
HTML;
 ?>  
