<?php declare(strict_types=1);
//UTF-8 marker äöüÄÖÜß€

// Einbinden der übergeordneten Seitenklasse
require_once './page.php';

// Klasse für die Fahreransicht, erbt von der Basisklasse Page
class Fahrer extends Page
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
    // Konstruktor der Elternklasse aufrufen
    parent::__construct();
    // to do: instantiate members representing substructures/blocks
}

public function __destruct()
{
    // Destruktor der Elternklasse aufrufen
    parent::__destruct();
}


    /**
     * Fetch all data that is necessary for later output.
     * Data is returned in an array e.g. as associative array.
	 * @return array An array containing the requested data. 
	 * This may be a normal array, an empty array or an associative array.
     */

protected function getViewData(){

    // SQL-Abfrage um alle relevanten Bestellungsdaten zu holen
    // Gruppiert nach Bestellungs-ID mit Summen und Verknüpfungen
    $SQLabfrage = "SELECT o.ordering_id, o.address, 
                  MAX(oa.status) as status,  
                  GROUP_CONCAT(a.name SEPARATOR ', ') as pizzas,
                  SUM(a.price) as total_price
                  FROM ordering o
                  JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
                  JOIN article a ON oa.article_id = a.article_id
                  WHERE oa.status IN ('fertig', 'unterwegs', 'geliefert')
                  GROUP BY o.ordering_id";

// Ausführen der Datenbankabfrage
$RECORDSET = $this->_database->query($SQLabfrage);

// Fehlerbehandlung falls keine Bestellungen vorhanden
if(empty($RECORDSET)){
    throw new Exception("Keine Bestellungen vorhanden" . $this->_database->error);
}

// Array für die Bestellungsdaten erstellen
$bestellungen = array();
        // Durchlaufen der Datensätze und Formatierung der Daten
        while ($Record = $RECORDSET->fetch_assoc()) {
            $total_price = (float)$Record['total_price'];

            $bestellungen[] = [
                'ordering_id' => $Record['ordering_id'],
                'kunde' => $Record['address'],
                'pizzen' => $Record['pizzas'],
                'preis' => number_format($total_price, 2, ',', '') . ' €',
                'status' => $Record['status']
            ];
        }
        // Speicher freigeben
        $RECORDSET->free();
        
        return $bestellungen;
}

    /**
     * First the required data is fetched and then the HTML is
     * assembled for output. i.e. the header is generated, the content
     * of the page ("view") is inserted and -if available- the content of
     * all views contained is generated.
     * Finally, the footer is added.
	 * @return void
     */

    protected function generateView(): void
    {
        // Bestelldaten abrufen und Seitenkopf generieren
        $bestellungen = $this->getViewData();
        $this->generatePageHeader('Fahrer Übersicht');
        
        // HTML-Grundstruktur für die Fahreransicht
        echo <<<EOT
        <header class="container">
        <section class="container">
            <h2>Fahrer Übersicht</h2>
            <form action="Fahrer.php" method="post">
                <table>
EOT;

        // Mögliche Status-Optionen definieren
        $statusOptionen = ['fertig', 'unterwegs', 'geliefert'];
        
        // Für jede Bestellung eine Tabellenzeile erstellen
        foreach ($bestellungen as $index => $bestellung) {
            // XSS-Schutz durch Escaping der Ausgabewerte
            $safeKunde = htmlspecialchars($bestellung['kunde']);
            $safePizzen = htmlspecialchars($bestellung['pizzen']);
            $safePreis = htmlspecialchars($bestellung['preis']);
            $currentStatus = htmlspecialchars($bestellung['status']);
            
            // Kundeninformationen und Bestelldetails anzeigen
            echo "<tr>";
            echo "<td colspan='2'><b>{$safeKunde}</b><br>{$safePizzen}</td>";
            echo "<td><b>{$safePreis}</b></td>";
            echo "</tr>";

            // Versteckte Felder für Bestellungs-ID und Kundeninformationen
            echo "<tr>";
            echo "<td>";
            echo "<input type='hidden' name='ordering_id[$index]' value='{$bestellung['ordering_id']}'>";
            echo "<input type='hidden' name='kunde[$index]' value='{$safeKunde}'>";
            echo "</td>";

            // Radio-Buttons für die Status-Auswahl
            echo "<td colspan='2'>";
            foreach ($statusOptionen as $status) {
                $safeStatus = htmlspecialchars($status);
                $checked = ($status === $currentStatus) ? 'checked' : '';
                echo "<input type='radio' name='status[{$bestellung['ordering_id']}]' value='{$safeStatus}' id='status_{$index}_{$safeStatus}' {$checked}>";
                echo "<label for='status_{$index}_{$safeStatus}'>$safeStatus</label> ";
            }
            echo "</td>";
            echo "</tr>";
        }

        // Formular abschließen
        echo <<<EOT
                </table>
                <input type="submit" value="Status aktualisieren">
            </form>
        </section>
        </header>
EOT;

        $this->generatePageFooter();
    }

    protected function processReceivedData(): void
    {
        // Elternklassen-Methode aufrufen,aber es gibt keine, deswegen habe ich es 
        //parent::processReceivedData();
        
        // Überprüfen ob POST-Daten mit Status vorhanden sind
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
            foreach ($_POST['status'] as $ordering_id => $new_status) {
                // SQL-Injection verhindern durch Escaping
                $ordering_id = $this->_database->real_escape_string($ordering_id);
                $new_status = $this->_database->real_escape_string($new_status);
                
                // Status in der Datenbank aktualisieren
                $updateQuery = "UPDATE ordering SET status = '$new_status' 
                               WHERE ordering_id = $ordering_id";
                $this->_database->query($updateQuery);
            }
        }
    }

    /**
     * This main- function has the only purpose to create an instance
     * of the class and to get all the things going.
     * I.e. the operations of the class are called to produce
     * the output of the HTML-file.
     * The name "main" is no keyword for php. It is just used to
     * indicate that function as the central starting point.
     * To make it simpler this is a static function. That is you can simply
     * call it without first creating an instance of the class.
	 * @return void
     */

    // Hauptmethode zum Starten der Anwendung
    public static function main(): void
    {
        try {
            $page = new Fahrer();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

// Seite initialisieren und ausführen
Fahrer::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >
