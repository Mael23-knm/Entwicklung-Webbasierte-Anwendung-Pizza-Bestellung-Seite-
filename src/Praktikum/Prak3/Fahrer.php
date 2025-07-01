<?php declare(strict_types=1);
//UTF-8 marker äöüÄÖÜß€

require_once './page.php';

class Fahrer extends Page
{

    protected function __construct()
    {
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    protected function getViewData()
    {
        $SQLabfrage = "SELECT o.ordering_id, o.address,   
                  GROUP_CONCAT(a.name ORDER BY oa.ordered_article_id, a.name SEPARATOR ', ') as pizzas,
                  SUM(a.price) as total_price,
                  MAX(oa.status) as status
                  FROM ordering o
                  JOIN ordered_article oa ON o.ordering_id = oa.ordering_id
                  JOIN article a ON oa.article_id = a.article_id
                  WHERE o.ordering_id NOT IN ( -- Show only pizzas with status 2 (fertig) or 3 (unterwegs) 
                        SELECT ordering_id
                        FROM ordered_article
                        WHERE status < 2
                  ) AND o.ordering_id NOT IN (
                        SELECT ordering_id
                        FROM ordered_article
                        WHERE status > 3
                  )
                  GROUP BY o.ordering_id
                  ORDER BY o.ordering_id";

        $RECORDSET = $this->_database->query($SQLabfrage);
        $bestellungen = array();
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
                $RECORDSET->free();
            }
        return $bestellungen;
    }

    protected function generateView(): void
    {
        $bestellungen = $this->getViewData();
        $this->generatePageHeader('Fahrer Übersicht');
        
        echo <<<HTML
        <header class="container">
        <section class="container">
            <h1>Fahrer Übersicht</h1>
            <ul>
                <li><a href="Bestellung.php">Bestellung</a></li>
                <li><a href="Baecker.php">Bäcker</a></li>
                <li><a href="Kunde.php">Kunde</a></li>
                <li><a href="Fahrer.php">Fahrer</a></li>
            </ul>
HTML;
        if (empty($bestellungen)) {
            echo "<p>Keine Lieferungen stehen an.</p>";
        } else {
            echo <<<HTML
            <form action="Fahrer.php" method="post">
                <table>
HTML;
            $statusOptionen = ['fertig', 'unterwegs', 'geliefert'];
            
            foreach ($bestellungen as $index => $bestellung) {
                $safeKunde = htmlspecialchars($bestellung['kunde']);
                $safePizzen = htmlspecialchars($bestellung['pizzen']);
                $safePreis = htmlspecialchars($bestellung['preis']);
                
                $statusText = "fertig"; // Default
                $statusNum = (int)$bestellung['status'];
                if ($statusNum === 2) {
                    $statusText = "fertig";
                } elseif ($statusNum === 3) {
                    $statusText = "unterwegs";
                } elseif ($statusNum === 4) {
                    $statusText = "geliefert";
                }
                
                echo "<tr>";
                echo "<td colspan='2'><b>{$safeKunde}</b><br>{$safePizzen}</td>";
                echo "<td><b>{$safePreis}</b></td>";
                echo "</tr>";

                echo "<tr>";
                echo "<td>";
                echo "<input type='hidden' name='ordering_id[$index]' value='{$bestellung['ordering_id']}'>";
                echo "<input type='hidden' name='kunde[$index]' value='{$safeKunde}'>";
                echo "</td>";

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

            echo <<<HTML
                </table>
                <input type="submit" value="Status aktualisieren">
            </form>
HTML;
        }
        
        echo <<<HTML
        </section>
        </header>
HTML;

        $this->generatePageFooter();
    }

    protected function processReceivedData(): void
    {        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
            foreach ($_POST['status'] as $ordering_id => $new_status) {
                $ordering_id = (int)$ordering_id;
                $new_status = $this->_database->real_escape_string($new_status);
                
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

                $updateQuery = "UPDATE ordered_article SET status = $statusValue 
                               WHERE ordering_id = $ordering_id";
                $this->_database->query($updateQuery);
            }
            
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }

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

Fahrer::main();