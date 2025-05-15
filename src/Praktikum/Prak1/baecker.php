<!DOCTYPE html>
<html lang="de">  
<head>
    <meta charset="UTF-8" >
    <!-- für später: CSS include -->
    <!-- <link rel="stylesheet" href="style.css"/> -->
    <!-- für später: JavaScript include -->
    <!-- <script src="script.js"></script> -->
    <title>Pizzabäcker Übersicht</title>
</head>
<body>
    <header class="container">
        <section class="container">
            <h2>Pizzabäcker Übersicht</h2>
            <table>
                <tr>
                    <th></th>
                    <th>bestellt</th>
                    <th>im Ofen</th>
                    <th>fertig</th>
                </tr>

                <?php
                // Beispiel-Daten (später aus Datenbank oder Formular möglich)
                $pizzen = [
                    "Margherita" => ["bestellt", "im Ofen", "fertig"],
                    "Salami"     => ["bestellt", "im Ofen", "fertig"],
                    "Vegetariana"     => ["bestellt", "im Ofen", "fertig"]
                ];

                // Tabelle dynamisch ausgeben
                foreach ($pizzen as $sorte => $status) {
                    echo "<tr>";
                    echo "<td>$sorte</td>";
                    foreach ($status as $state) {
                        $safeState = str_replace(' ', '_', $state);
                        echo "<td>";
                        echo "<input type='radio' name='$sorte' value='$state' id='{$sorte}_{$safeState}' >";
                        echo "</td>";
                    }
                    echo "</tr>";
                }
                ?>

            </table>
        </section>
    </header>
</body>
</html>
