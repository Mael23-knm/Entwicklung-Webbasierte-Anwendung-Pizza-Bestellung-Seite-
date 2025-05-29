<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€
require_once './Page.php';

class PageTemplate extends Page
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
        $sql = "
            SELECT 
                ordered_article.ordering_id,   
                ordered_article.ordered_article_id,
                ordered_article.status,
                article.article_id,
                article.name,
                article.picture,
                article.price,
                ordering.address
            FROM ordered_article
            JOIN article ON ordered_article.article_id = article.article_id
            JOIN ordering ON ordered_article.ordering_id = ordering.ordering_id
            ORDER BY ordered_article.ordering_id
        ";

        $recordset = $this->_database->query($sql);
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
        return $result;
    }

    protected function generateView(): void
    {
        $allOrders = $this->getViewData();
        $this->generatePageHeader("Alle Bestellungen");

               echo <<<EOT
             <main><section class='container'>
            <form action="" method="post">
          EOT;

        foreach ($allOrders as $orderingId => $orderData) {
            $adresse = htmlspecialchars($orderData['address']);
            $artikel = $orderData['articles'];
            $gesamtpreis = 0;

            echo <<<EOT
                <h2>Bestellung Nr. $orderingId</h2>
              <p><strong>Lieferadresse:</strong> $adresse</p>
             <ul>
          EOT;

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
                    default => 'unbekannt'
                };
                $farbe = match ($status) {
                    'bestellt' => 'orange',
                    'im Ofen' => 'red',
                    'fertig' => 'green',
                    'unterwegs' => 'blue',
                    default => 'black'
                };

                    echo <<<EOT
                <li>$name - Status: <span style='color: $farbe'>$status</span></li>
              <input type='hidden' name='bestellungen[$orderingId][$index][name]' value='$name'>
           <input type='hidden' name='bestellungen[$orderingId][$index][status]' value='$status'>
           EOT;
            }

               $gesamtpreisFormatted = number_format($gesamtpreis, 2, ',', '.') . " €";
             echo <<<EOT
           </ul><p><strong>Gesamtpreis:</strong> $gesamtpreisFormatted</p><hr>
        <input type='hidden' name='adresse[$orderingId]' value='$adresse'>
        EOT;   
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

    protected function processReceivedData(): void
    {
       // parent::processReceivedData();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bestellungen'])) {
        foreach ($_POST['bestellungen'] as $orderingId => $artikelListe) {
            foreach ($artikelListe as $artikel) {
                $name = $this->_database->real_escape_string($artikel['name']);
                $status = $this->_database->real_escape_string($artikel['status']);

                // Optional: Status als Zahl zurückkonvertieren
                $statusCode = match ($status) {
                    'bestellt' => 0,
                    'im Ofen' => 1,
                    'fertig' => 2,
                    'unterwegs' => 3,
                    default => 0
                };

                // Update Statement (angenommen: name eindeutig für Artikel)
                $sql = "
                    UPDATE ordered_article 
                    SET status = $statusCode 
                    WHERE ordering_id = $orderingId 
                    AND article_id = (
                        SELECT article_id FROM article WHERE name = '$name' LIMIT 1
                    )
                ";
                $this->_database->query($sql);
            }
        }
     }
    }

    public static function main(): void
    {
        try {
            $page = new PageTemplate();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

PageTemplate::main();
