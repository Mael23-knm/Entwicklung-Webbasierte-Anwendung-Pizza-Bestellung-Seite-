<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" />
    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="style.css"/> -->
    <!-- für später: JavaScript include -->
    <!-- <script src="script.js"></script> -->
    <title>Pizzabäcker Übersicht</title>
</head>
<body>
    <header class="container">
        <section class="container">
            <table cellpadding="5">
                <tr>
                    <th colspan="4">Pizzabäcker (bestellte Pizzen)</th>
                </tr>
                <tr>
                    <th></th>
                    <th>bestellt</th>
                    <th>im Ofen</th>
                    <th>fertig</th>
                </tr>

                <?php
                // Beispiel-Daten (später aus Datenbank oder Formular möglich)
                $pizzen = [
                    "Margherita" => ["⚫", "⚪", "⚪"],
                    "Salami"     => ["⚫", "⚪", "⚪"],
                    "Hawaii"     => ["⚪", "⚪", "⚫"]
                ];

                // Tabelle dynamisch ausgeben
                foreach ($pizzen as $sorte => $status) {
                    echo "<tr>";
                    echo "<td>$sorte</td>";
                    foreach ($status as $symbol) {
                        echo "<td>$symbol</td>";
                    }
                    echo "</tr>";
                }
                ?>

            </table>
        </section>
    </header>

    <footer>
        <p>Diese Seite wurde von Mael entwickelt</p>
    </footer>
</body>
</html>
