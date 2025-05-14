<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" />
    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="XXX.css"/> -->
    <!-- für später: JavaScript include -->
    <!-- <script src="XXX.js"></script> -->
    <title>Text des Titels</title>
</head>
<body>
    <table cellpadding="5">
        <tr>
            <th colspan="3">Fahrer (auslieferbare Bestellungen)</th>
        </tr>

        <?php
        // Beispielhafte Liste von Bestellungen
        $bestellungen = [
            [
                'kunde' => 'Schulz, Kasinostr. 5',
                'pizzen' => 'Margherita, Salami, Tonno',
                'preis' => '13,50 €',
                'status' => ['fertig' => '⚪', 'unterwegs' => '⚫', 'geliefert' => '⚪']
            ],
            [
                'kunde' => 'Müller, Rheinst. 11',
                'pizzen' => 'Salami, Prosciutto',
                'preis' => '10,00 €',
                'status' => ['fertig' => '⚫', 'unterwegs' => '⚪', 'geliefert' => '⚪']
            ]
        ];

        // Ausgabe der Bestellungen
        foreach ($bestellungen as $bestellung) {
            echo "<tr>";
            echo "<td colspan='2'><b>{$bestellung['kunde']}</b><br>{$bestellung['pizzen']}</td>";
            echo "<td colspan='2'><b>{$bestellung['preis']}</b></td>";
            echo "</tr>";

            echo "<tr align='center'>";
            echo "<td>fertig<br>{$bestellung['status']['fertig']}</td>";
            echo "<td>unterwegs<br>{$bestellung['status']['unterwegs']}</td>";
            echo "<td>geliefert<br>{$bestellung['status']['geliefert']}</td>";
            echo "<td></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
