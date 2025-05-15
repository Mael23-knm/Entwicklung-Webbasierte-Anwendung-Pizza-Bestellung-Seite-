<?php
// Ausgabe vorbereiten
$ausgabe = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ausgabe .= "<h2>Ihre Bestellung:</h2>";

    if (!empty($_POST['pizza'])) {
        $ausgabe .= "<ul>";
        foreach ($_POST['pizza'] as $pizza) {
            $ausgabe .= "<li>" . htmlspecialchars($pizza) . "</li>";
        }
        $ausgabe .= "</ul>";
    } else {
        $ausgabe .= "<p>Keine Pizza ausgewählt.</p>";
    }

    if (!empty($_POST['adresse'])) {
        $ausgabe .= "<h3>Lieferadresse: " . htmlspecialchars($_POST['adresse']) . "</h3>";
    } else {
        $ausgabe .= "<p>Keine Adresse angegeben.</p>";
    }
}

echo <<<HTML
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kundenseite - Pizza Bestellung</title>
</head>
<body>
    <header>
        <h1>Pizzaservice – Kundenseite</h1>
    </header>

    <main>
        <section>
            <h2>Wählen Sie Ihre Pizza</h2>
            <form method="post" action="https://echo.fbi.h-da.de/" accept-charset="utf-8">
                <label for="pizza">Pizzasorten:</label><br>
                <select name="pizza[]" id="pizza" multiple size="5">
                    <option value="Margherita">Margherita – 4,00 €</option>
                    <option value="Salami">Salami – 4,50 €</option>
                    <option value="Hawaii">Hawaii – 5,50 €</option>
                    <option value="Funghi">Funghi – 5,00 €</option>
                    <option value="Tonno">Tonno – 5,50 €</option>
                </select>

                <br><br>

                <label for="adresse">Lieferadresse:</label><br>
                <input type="text" name="adresse" id="adresse" placeholder="Ihre Adresse eingeben" required>

                <br><br>

                <button type="reset">Zurücksetzen</button>
                <button type="submit">Bestellen</button>
            </form>
        </section>

        <section>
            $ausgabe
        </section>
    </main>

    <footer>
        <p>Diese Seite wurde von Mael entwickelt.</p>
    </footer>
</body>
</html>
HTML;
?>
