<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

require_once './Page.php';

class Baecker extends Page
{
    // to do: declare reference variables for members 
    // representing substructures/blocks

    /**
     * Instantiates members (to be defined above).
     * Calls the constructor of the parent i.e. page class.
     * So, the database connection is established.
     * @throws Exception
     */
    protected function __construct()
    {
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    /**
     * Fetch all data that is necessary for later output.
     * Data is returned in an array e.g. as associative array.
	 * @return array An array containing the requested data. 
	 * This may be a normal array, an empty array or an associative array.
     */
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

    /**
     * First the required data is fetched and then the HTML is
     * assembled for output. i.e. the header is generated, the content
     * of the page ("view") is inserted and -if available- the content of
     * all views contained is generated.
     * Finally, the footer is added.
	 * @return void
     */
    protected function generateView():void
    {
        $Pizza = $this->getViewData(); //NOSONAR ignore unused $data
        $this->generatePageHeader('Pizzabäcker Übersicht'); //to do: set optional parameters
        //var_dump($Pizza);
        echo <<<EOT
        <header class="container">
        <section class="container">
            <h2>Pizzabäcker Übersicht</h2>
EOT;
        if (empty($Pizza)){
            echo "<p>Keine Pizzen in der Warteschlange.</p>";
        } else {
            echo <<<EOT
            <form action="Baecker.php" method="post">
                <table>
                    <tr>
                        <th></th>
                        <th>bestellt</th>
                        <th>im Ofen</th>
                        <th>fertig</th>
                    </tr>
EOT;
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
                        $checked = ($value === $Status) ? 'checked' : ''; // Check the current status
                        echo "<td>";
                        echo "<input type='radio' name='pizza_{$Name}_{$OrderingId}_{$OrderedArticleId}' value='$state' id='{$OrderingId}_{$OrderedArticleId}_{$safeState}' $checked>";
                        echo "</td>";
                    }
                    echo "</tr>";
                }

        echo <<<EOT
            </table>
            <input type="submit" value="Status aktualisieren">
        </form>
    </section>
</header>
EOT;

        $this->generatePageFooter();
    }

    /**
     * Processes the data that comes via GET or POST.
     * If this page is supposed to do something with submitted
     * data do it here.
	 * @return void
     */
    protected function processReceivedData():void
    {
        // Elternklassen-Methode aufrufen , aber es gibt keine , deswegen habe ich es auskommentiert
        //parent::processReceivedData();
        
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

    /**
     * This main-function has the only purpose to create an instance
     * of the class and to get all the things going.
     * I.e. the operations of the class are called to produce
     * the output of the HTML-file.
            * The name "main" is no keyword for php. It is just used to
     * indicate that function as the central starting point.
     * To make it simpler this is a static function. That is you can simply
     * call it without first creating an instance of the class.
	 * @return void
     */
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

// This call is starting the creation of the page. 
// That is input is processed and output is created.
Baecker::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >