<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kunden Übersicht</title>
</head>
<body>
    <header class="container">
        <h1>Meine Bestellung</h1>
    </header>
    <main>
        <section class="container">
            <form action="https://echo.fbi.h-da.de/" method="post">
                <?php
                // Beispiel-Daten für die Bestellung des aktuellen Kunden
                $kundenBestellung = [
                    "Kundennummer" => "12345",
                    "Adresse" => "Musterstraße 10, 64289 Darmstadt",
                    "Pizzen" => [
                        ["Name" => "Margherita", "Status" => "im Ofen"],
                        ["Name" => "Salami", "Status" => "bestellt"],
                        ["Name" => "Vegetariana", "Status" => "fertig"]
                    ],
                    "Gesamtpreis" => "33,50 €"
                ];

                // Kundendaten anzeigen
                echo "<h2>Kundennummer: {$kundenBestellung['Kundennummer']}</h2>";
                echo "<p><strong>Lieferadresse:</strong> {$kundenBestellung['Adresse']}</p>";
                
                // Bestellte Pizzen mit Status anzeigen
                echo "<h3>Meine Pizzen:</h3>";
                echo "<ul>";
                foreach ($kundenBestellung['Pizzen'] as $pizza) {
                    echo "<li>{$pizza['Name']} - Status: ";
                    
                    // Status mit entsprechender Formatierung anzeigen
                    switch ($pizza['Status']) {
                        case 'bestellt':
                            echo "<span style='color: orange;'>{$pizza['Status']}</span>";
                            break;
                        case 'im Ofen':
                            echo "<span style='color: red;'>{$pizza['Status']}</span>";
                            break;
                        case 'fertig':
                            echo "<span style='color: green;'>{$pizza['Status']}</span>";
                            break;
                        case 'unterwegs':
                            echo "<span style='color: blue;'>{$pizza['Status']}</span>";
                            break;
                        default:
                            echo $pizza['Status'];
                    }
                    
                    echo "</li>";
                }
                echo "</ul>";
                
                // Gesamtpreis anzeigen
                echo "<p><strong>Gesamtpreis:</strong> {$kundenBestellung['Gesamtpreis']}</p>";
                
                // Versteckte Felder für Formularübertragung
                echo "<input type='hidden' name='kundennummer' value='{$kundenBestellung['Kundennummer']}'>";
                echo "<input type='hidden' name='adresse' value='{$kundenBestellung['Adresse']}'>";
                echo "<input type='hidden' name='gesamtpreis' value='{$kundenBestellung['Gesamtpreis']}'>";
                
                foreach ($kundenBestellung['Pizzen'] as $index => $pizza) {
                    echo "<input type='hidden' name='pizzen[$index][name]' value='{$pizza['Name']}'>";
                    echo "<input type='hidden' name='pizzen[$index][status]' value='{$pizza['Status']}'>";
                }
                ?>
                
                <input type="submit" value="Status aktualisieren">
            </form>
        </section>
    </main>
</body>
</html>