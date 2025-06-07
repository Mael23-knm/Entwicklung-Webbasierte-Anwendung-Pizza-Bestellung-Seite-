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
                  WHERE oa.status = 2 -- Nur fertige Bestellungen (status = 2 für 'fertig')
                  GROUP BY o.ordering_id";

// Ausführen der Datenbankabfrage
$RECORDSET = $this->_database->query($SQLabfrage);

// Keine Fehler werfen, stattdessen leeres Array zurückgeben
$bestellungen = array();

// Array für die Bestellungsdaten erstellen
$bestellungen = array();
        // Durchlaufen der Datensätze und Formatierung der Daten, falls Bestellungen vorhanden sind
        if ($RECORDSET && $RECORDSET->num_rows > 0) {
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
        }
        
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
EOT;

        // Prüfen ob Bestellungen vorhanden sind
        if (empty($bestellungen)) {
            echo "<p>Keine Lieferungen stehen an.</p>";
        } else {
            echo <<<EOT
            <form action="Fahrer.php" method="post">
                <table>
EOT;

            // Mögliche Status-Optionen definieren - nur fertig, unterwegs und geliefert
            $statusOptionen = ['fertig', 'unterwegs', 'geliefert'];
            
            // Für jede Bestellung eine Tabellenzeile erstellen
            foreach ($bestellungen as $index => $bestellung) {
                // XSS-Schutz durch Escaping der Ausgabewerte
                $safeKunde = htmlspecialchars($bestellung['kunde']);
                $safePizzen = htmlspecialchars($bestellung['pizzen']);
                $safePreis = htmlspecialchars($bestellung['preis']);
                
                // Status numerisch zu Text konvertieren
                $statusText = "fertig"; // Default
                $statusNum = (int)$bestellung['status'];
                if ($statusNum === 2) {
                    $statusText = "fertig";
                } elseif ($statusNum === 3) {
                    $statusText = "unterwegs";
                } elseif ($statusNum === 4) {
                    $statusText = "geliefert";
                }
                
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
                    $checked = ($status === $statusText) ? 'checked' : '';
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
EOT;
        }
        
        echo <<<EOT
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
                // Konvertieren des ordering_id zu einem Integer für sichere Verwendung in der Abfrage
                $ordering_id = (int)$ordering_id;
                // SQL-Injection verhindern durch Escaping (nur für Strings notwendig)
                $new_status = $this->_database->real_escape_string($new_status);
                
                // Konvertiert den Textstatus in einen numerischen Wert
                $statusValue = 0;
                if ($new_status === "bestellt") {
                    $statusValue = 0;
                } elseif ($new_status === "im Ofen") {
                    $statusValue = 1;
                } elseif ($new_status === "fertig") {
                    $statusValue = 2;
                } elseif ($new_status === "unterwegs") {
                    $statusValue = 3;
                } elseif ($new_status === "geliefert") {
                    $statusValue = 4;
                }
                

                
                // Status in der Datenbank aktualisieren (in der ordered_article Tabelle, nicht in ordering)
                $updateQuery = "UPDATE ordered_article SET status = $statusValue 
                               WHERE ordering_id = $ordering_id";
                $this->_database->query($updateQuery);
            }
            
            // PRG-Pattern: Nach POST-Verarbeitung umleiten, um Formular-Resubmission zu verhindern
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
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
