<?php

$ausgabe = "";
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $ausgabe .= "<h2>Gesamte Bestellungen:</h2>";

    if (!empty($_POST['selectedPizzas'])){
        $ausgabe .= "<ul>";
        foreach ($_POST['selectedPizzas'] as $pizza) {
            $ausgabe .= "<li>" .$pizza. "</li>";
        }
        $ausgabe .= "</ul>";
    } else {
        $ausgabe .= "<p> Oops keine Pizza wurde ausgewählt.<p>";
    }

    if (!empty($_POST['adresse'])) {
        $ausgabe .= "<h3>Lieferadresse: ".$_POST['adresse'].  "</h3>";
    } else {
        $ausgabe .= "<p>Leider wurde keine Adresse ausgegeben.</p>";
    }
}

echo <<<HTML
    <!DOCTYPE html>
    <html lang="de">

    <head>
        <meta charset="UTF-8"   >
        <!-- für später: CSS include -->
        <!-- <link rel="stylesheet" href="XXX.css"/> -->
        <!-- für später: JavaScript include -->
        <!-- <script src="XXX.js"></script> -->
        <title>Text des Titels</title>
    </head>

    <body>
        <header>
            <h1>Bestellung</h1>
        </header>
        <main>
            <section id="pizzaMenu">
                <h2>Speisekarte</h2>
                <article id="pizzaMargherita">
                    <h3>Margherita</h3>
                    <img src="../../Bilder/pizza_margherita.jpg" width="250" height="250" alt="" title="pizza_margherita" >
                    <p>10€</p>
                </article>
                <article id="pizzaSalami">
                    <h3>Salami</h3>
                    <img src="../../Bilder/pizza_salami.jpg" width="250" height="250" alt="" title="pizza_salami" >
                    <p>11,5€</p>
                </article>
                <article id="pizzaProsciuttoCrudo">
                    <h3>Prosciutto Crudo</h3>
                    <img src="../../Bilder/pizza_prosciutto.jpg" width="250" height="250" alt="" title="pizza_prosciutto" >
                    <p>12,5€</p>
                </article>
                <article id="pizzaVegetariana">
                    <h3>Vegetariana</h3>
                    <img src="../../Bilder/pizza_vegetariana.jpg" width="250" height="250" alt="" title="pizza_vegetariana" >
                    <p>11,5€</p>
                </article>
            </section>
            <section id="Warenkorb">
                <h2>Warenkorb</h2>
                <form action="https://echo.fbi.h-da.de/" method="post" accept-charset="UTF-8">
                    <select name="selectedPizzas[]" size="5" multiple>
                        <option value="Margherita">                   Margherita</option>
                        <option value="Salami">                       Salami</option>
                        <option value="Prosciutto Crudo">   Prosciutto Crudo</option>
                        <option value="Salami">                  Salami</option>
                    </select>
                    <p>45,5€</p>

                    <input type="hidden" name="totalPrice" value="45.5€">
                    <input type="text" name="adresse" value="" placeholder="Ihre Adresse" size="30"
                    maxlength="80" >
                    <input type="submit" value="Bestellen">
                    <input type="reset" value="Alle Löschen">
                    <input type="reset" value="Auswahl Löschen">
                </form>

                $ausgabe
            </section>
        </main>
    </body>

    </html>
    HTML;
    ?>






    
