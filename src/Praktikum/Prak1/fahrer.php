<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" >
    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="XXX.css"/> -->
    <!-- für später: JavaScript include -->
    <!-- <script src="XXX.js"></script> -->
    <title>Text des Titels</title>
</head>
<body>
    <h2>Fahrer Übersicht</h2>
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
            foreach ($statusOptionen as $status) {
                echo "<td>";
                echo "<input type='radio' name='status_$index' value='$status' id='{$status}_$index' " 
                      . ($bestellung['status'] == $status ? 'checked' : '') . " >";
                echo "<label for='{$status}_$index'>$status</label>";
                echo "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
