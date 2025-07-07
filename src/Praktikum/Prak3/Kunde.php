<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

session_start();

require_once './Page.php';

class Kunde extends Page
{
    protected function __construct()
    {
        parent::__construct();
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    protected function getViewData(): array
    {
        $result = [];

        if (isset($_SESSION['last_ordering_id'])){
            $orderingId = $_SESSION['last_ordering_id'];
            $SQLabfrage = "
            SELECT 
                oa.ordering_id,
                oa.status,
                a.name,
                a.price,
                o.address
            FROM ordered_article oa
            JOIN article a ON oa.article_id = a.article_id
            JOIN ordering o ON oa.ordering_id = o.ordering_id
            WHERE oa.ordering_id = $orderingId
            ORDER BY oa.ordering_id
        ";

            $recordset = $this->_database->query($SQLabfrage);
            if (!$recordset) {
                throw new Exception("Abfrage fehlgeschlagen: " . $this->_database->error);
            }

            $result = [];
            while ($row = $recordset->fetch_assoc()) {
                $orderingId = (int)$row['ordering_id'];
                if (!isset($result[$orderingId])) {
                    $result[$orderingId] = [
                        'address' => $row['address'],
                        'articles' => []
                    ];
                }
                $result[$orderingId]['articles'][] = $row;
            }

            $recordset->free();
        }
        return $result;
    }

    protected function generateView(): void
    {
        $allOrders = $this->getViewData();
        $this->generatePageHeader("Kunde Übersicht");

               echo <<<HTML
             <main>
                <section class='container'>
                    <h1>Kunde Übersicht</h1>
                    <ul>
                        <li><a href="Bestellung.php">Bestellung</a></li>
                        <li><a href="Baecker.php">Bäcker</a></li>
                        <li><a href="Kunde.php">Kunde</a></li>
                        <li><a href="Fahrer.php">Fahrer</a></li>
                    </ul>
                    <form action="Kunde.php" method="post">
          HTML;
        if (empty($allOrders)) {
            echo "<p>Keine Bestellungen gefunden.</p>";
        } else {

            foreach ($allOrders as $orderingId => $orderData) {
                $adresse = htmlspecialchars($orderData['address']);
                $artikel = $orderData['articles'];
                $gesamtpreis = 0;

                echo <<<HTML
                    <h2>Bestellung Nr. $orderingId</h2>
                <p><strong>Lieferadresse:</strong> $adresse</p>
                <ul>
            HTML;

                foreach ($artikel as $index => $pizza) {
                    $name = htmlspecialchars($pizza['name']);
                    $preis = floatval($pizza['price']);
                    $gesamtpreis += $preis;

                    $statusCode = (int)$pizza['status'];
                    $status = match ($statusCode) {
                        0 => 'bestellt',
                        1 => 'im Ofen',
                        2 => 'fertig',
                        3 => 'unterwegs',
                        4 => 'geliefert',
                        default => 'unbekannt'
                    };
                    $farbe = match ($status) {
                        'bestellt' => 'orange',
                        'im Ofen' => 'red',
                        'fertig' => 'green',
                        'unterwegs' => 'blue',
                        'geliefert' => 'purple',
                        default => 'black'
                    };

                        echo <<<HTML
                        <li>$name - Status: <span style='color: $farbe'>$status</span>
                            <input type='hidden' name='bestellungen[$orderingId][$index][name]' value='$name'>
                            <input type='hidden' name='bestellungen[$orderingId][$index][status]' value='$status'>
                        </li>
HTML;
                }

                $gesamtpreisFormatted = number_format($gesamtpreis, 2, ',', '.') . " €";
                echo <<<HTML
                </ul><p><strong>Gesamtpreis:</strong> $gesamtpreisFormatted</p><hr>
                <input type='hidden' name='adresse[$orderingId]' value='$adresse'>
HTML;   
            }
        }
            echo <<<HTML
               <input type="submit" value="Status aktualisieren">
             </form>
            </section>
           </main>
HTML;

        $this->generatePageFooter();
    }

    protected function processReceivedData(): void
    {
       parent::processReceivedData();
    }

    public static function main(): void
    {
        try {
            $page = new Kunde();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Kunde::main();
