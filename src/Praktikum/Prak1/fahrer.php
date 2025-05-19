<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" >
    <title>Fahrer Übersicht</title>
</head>
<body>
    <h2>Fahrer Übersicht</h2>
    <form action="https://echo.fbi.h-da.de/" method="post">
        <table>
            <?php
            // Beispielhafte Liste von Bestellungen
            $bestellungen = [
                [
                    'kunde' => 'Schulz, Kasinostr. 5',
                    'pizzen' => 'Margherita, Salami, Prosciutto Crudo',
                    'preis' => '34,00 €',
                    'status' => 'fertig'
                ],
                [
                    'kunde' => 'Müller, Rheinst. 11',
                    'pizzen' => 'Salami, Prosciutto Crudo',
                    'preis' => '24,00 €',
                    'status' => 'unterwegs'
                ]
            ];

            $statusOptionen = ['fertig', 'unterwegs', 'geliefert'];

            // Ausgabe der Bestellungen
            foreach ($bestellungen as $index => $bestellung) {
                echo "<tr>";
                echo "<td colspan='2'><b>{$bestellung['kunde']}</b><br>{$bestellung['pizzen']}</td>";
                echo "<td><b>{$bestellung['preis']}</b></td>";
                echo "</tr>";

                echo "<tr>";
                echo "<td>";
                echo "<input type='hidden' name='kunde[$index]' value='{$bestellung['kunde']}'>";
                echo "<input type='hidden' name='pizzen[$index]' value='{$bestellung['pizzen']}'>";
                echo "<input type='hidden' name='preis[$index]' value='{$bestellung['preis']}'>";
                echo "</td>";

                // Create a single cell for status options with colspan='2' to match the first row
                echo "<td colspan='2'>";
                foreach ($statusOptionen as $status) {
                    echo "<input type='radio' name='status[$index]' value='$status' id='status_{$index}_$status' " 
                          . ($bestellung['status'] == $status ? 'checked' : '') . " >";
                    echo "<label for='status_{$index}_$status'>$status</label> ";
                }
                echo "</td>";
                echo "</tr>";
            }
            ?>
        </table>
        <input type="submit" value="Daten senden">
    </form>
</body>
</html>
