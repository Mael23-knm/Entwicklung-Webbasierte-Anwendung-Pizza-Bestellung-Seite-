<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

require_once './Page.php';

class Baecker extends Page
{
    protected function __construct()
    {
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    protected function getViewData():array
    {
        $SQLabfrage = "SELECT oa.ordered_article_id, oa.ordering_id, oa.article_id, oa.status, a.name 
                       FROM ordered_article oa
                       JOIN article a ON oa.article_id = a.article_id
                       WHERE oa.status < 3
                       ORDER BY oa.ordering_id, oa.ordered_article_id, a.name";
        $Recordset = $this->_database->query($SQLabfrage);
        if (!$Recordset) {
            throw new Exception("Keine Pizza wurde bestellt");
        }
        $Pizzas = array();

        $Record = $Recordset->fetch_assoc();
        while ($Record){
            $MyOrderedArticleId = $Record['ordered_article_id'];
            $MyOrderingId = $Record['ordering_id'];
            $MyArticleId = $Record['article_id'];
            $MyName = $Record['name'];
            $MyStatus = $Record['status'];
            $Pizzas[] = [
                'ordered_article_id' => $MyOrderedArticleId,
                'ordering_id' => $MyOrderingId,
                'article_id' => $MyArticleId,
                'name' => $Record['name'],
                'status' => $MyStatus
            ];

            $Record = $Recordset->fetch_assoc();
        }
        $Recordset->free();

        return $Pizzas;
    }

    protected function generateView():void
    {
        $Pizza = $this->getViewData(); 
        $this->generatePageHeader('Pizzabäcker Übersicht');
        //var_dump($Pizza);
        echo <<<HTML
        <header class="container">
        <section class="container">
            <h1>Pizzabäcker Übersicht</h1>
            <ul>
                <li><a href="Bestellung.php">Bestellung</a></li>
                <li><a href="Baecker.php">Bäcker</a></li>
                <li><a href="Kunde.php">Kunde</a></li>
                <li><a href="Fahrer.php">Fahrer</a></li>
            </ul>
HTML;
        if (empty($Pizza)){
            echo "<p>Keine Pizzen in der Warteschlange.</p>";
        } else {
            echo <<<HTML
            <form id="baeckerForm" action="Baecker.php" method="post">
                <table>
                    <tr>
                        <th></th>
                        <th>bestellt</th>
                        <th>im Ofen</th>
                        <th>fertig</th>
                    </tr>
HTML;
        }

                $statusMapping = [
                    0 => "bestellt",
                    1 => "im Ofen",
                    2 => "fertig"
                ];

                foreach ($Pizza as $pizza) {
                    $OrderedArticleId = htmlspecialchars($pizza['ordered_article_id']);
                    $OrderingId = htmlspecialchars($pizza['ordering_id']);
                    $ArticleId = htmlspecialchars($pizza['article_id']);
                    $Name = htmlspecialchars($pizza['name']);
                    $Status = (int) $pizza['status'];

                    echo "<tr>";
                    echo "<td>$OrderingId-$Name</td>";

                    $statuses = ["bestellt", "im Ofen", "fertig"];
                    foreach ($statusMapping as $value => $state) {
                        $safeState = str_replace(' ', '_', $state);
                        $checked = ($value === $Status) ? 'checked' : '';
                        echo "<td>";
                        echo "<input type='radio' name='pizza_{$Name}_{$OrderingId}_{$OrderedArticleId}' value='$state' id='{$OrderingId}_{$OrderedArticleId}_{$safeState}' $checked onclick=\"document.forms['baeckerForm'].submit();\">";

                        echo "</td>";
                    }
                    echo "</tr>";
                }

        echo <<<HTML
            </table>
        </form>
    </section>
</header>
HTML;

        $this->generatePageFooter();
    }

    protected function processReceivedData():void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {     // Überprüft ob die Anfrage vom Typ Post ist
            // Durchläuft alle POST-Parameter
            foreach ($_POST as $key => $value) {
                
                if (strpos($key, 'pizza_') === 0) {      // Prüft ob der Parameter mit 'pizza_' beginnt
               
                    $parts = explode('_', $key);         // Teilt den Parameter-Namen an den Unterstrichen auf
                    
                    // Korrektur für Pizzanamen mit Leerzeichen (z.B. "Prosciutto Crudo")
                    $count = count($parts);
                    if ($count >= 3) {
                        $orderedArticleId = $parts[$count-1];  // Letztes Element ist die Bestellartikel-ID
                        $orderingId = $parts[$count-2];        // Vorletztes Element ist die Bestellungs-ID
                        
                        // Konvertiert den Textstatus in einen numerischen Wert
                        $statusValue = 0;
                        if ($value === "bestellt") {
                            $statusValue = 0;
                        } elseif ($value === "im Ofen") {
                            $statusValue = 1;
                        } elseif ($value === "fertig") {
                            $statusValue = 2;
                        }

                        // Verwendung einer vorbereiteten Anweisung, um SQL-Injection zu verhindern
                        $stmt = $this->_database->prepare("UPDATE ordered_article 
                                                          SET status = ? 
                                                          WHERE ordering_id = ? AND ordered_article_id = ? AND status < 3");
                        
                        // Bindet die Parameter an die vorbereitete SQL-Anweisung. "iss" bedeutet: Integer und zwei Strings
                        $stmt->bind_param("iss", $statusValue, $orderingId, $orderedArticleId);
                        // Führt die vorbereitete SQL-Anweisung mit den gebundenen Parametern aus
                        $stmt->execute();
                        // Schließt die vorbereitete Anweisung und gibt die Ressourcen frei
                        $stmt->close();
                    }
                }
            }
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }

    public static function main():void
    {
        try {
            $page = new Baecker();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Baecker::main();