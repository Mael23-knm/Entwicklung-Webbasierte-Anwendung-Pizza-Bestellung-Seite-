<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

session_start();

require_once './Page.php';

class Bestellung extends Page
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
        $SQLabfrage = "SELECT article_id, name, price, picture FROM article";
        $Recordset = $this->_database->query($SQLabfrage);
        if (!$Recordset) {
            throw new Exception("Fehler beim Aufrufen der Pizza-Daten");
        }
        $Articles = array();
        $Record = $Recordset->fetch_assoc();
        while ($Record){
            $MyArticleID = $Record['article_id'];
            $MyName = $Record['name'];
            $MyPrice = $Record['price'];
            $MyPicture = $Record['picture'];
            $Articles[] = [
                'article_id' => $MyArticleID,
                'name' => $MyName,
                'price' => $MyPrice,
                'picture' => $MyPicture
            ];

            $Record = $Recordset->fetch_assoc();
        }
        $Recordset->free();

        return $Articles;
    }

    protected function generateView():void
    {
        $Article = $this->getViewData(); //NOSONAR ignore unused $data
        $this->generatePageHeader('Bestellung Übersicht'); //to do: set optional parameters

        if (isset($_GET['error']) && $_GET['error'] === 'empty_selection') {
        echo "<p style='color: red;'>Fehlende Auswahl oder Adresse. Bitte erneut versuchen.</p>";
        }

        echo <<<HTML
        <header>
            <h1>Bestellung</h1>
            <ul>
                <li><a href="Bestellung.php">Bestellung</a></li>
                <li><a href="Baecker.php">Bäcker</a></li>
                <li><a href="Kunde.php">Kunde</a></li>
                <li><a href="Fahrer.php">Fahrer</a></li>
            </ul>
        </header>
        <main>
            <section id="pizzaMenu">
                <h2>Speisekarte</h2>
        HTML;

        foreach ($Article as $pizza) {
            $id = htmlspecialchars($pizza["article_id"]);
            $name = htmlspecialchars($pizza["name"]);
            $rawPrice = (float)$pizza["price"];
            $price = number_format((float)$pizza["price"], 2, ',', '') . ' €';
            $pic = htmlspecialchars($pizza["picture"]);

            echo <<<HTML
            <article>
                <h3>{$name}</h3>
                <img class="responsive-image" id="{$id}" data-pizza-name="{$name}" data-pizza-price="{$rawPrice}" src="../../Bilder/{$pic}" width="250" height="250" alt="">
                <p>{$price}</p>
            </article>
            HTML;
        }

        echo <<<HTML
        </section>

        <section id="Warenkorb">
            <h2>Warenkorb</h2>
            <form action="Bestellung.php" method="post" accept-charset="UTF-8">
                <select name="selectedPizzas[]" size="5" multiple>
        HTML;

        //to do: change hardcoded price
        echo <<<HTML
                </select>
                <p id="totalPrice">0 €</p>

                <input type="hidden" id="hiddenTotalPrice" name="totalPrice" value="0">
                <input type="text" name="adresse" placeholder="Ihre Adresse" size="30" maxlength="80" required>
                <input type="submit" value="Bestellen">
                <input type="button" id="removeSelected" value="Auswahl löschen">
                <input type="reset" value="Alle Löschen">
            </form>
        </section>
        </main>
        <script src="bestellung.js"></script>
    
        HTML;

        $this->generatePageFooter();
    }

    protected function processReceivedData():void
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (isset($_POST['selectedPizzas'], $_POST['adresse']) && 
                !empty($_POST['selectedPizzas']) && 
                !empty($_POST['adresse'])
                ) {
                $adresse = $this->_database->real_escape_string(trim($_POST['adresse']));

                // 1. Insert into ordering
                $sql = "INSERT INTO `ordering` (`address`, `ordering_time`) VALUES ('{$adresse}', NOW())";
                $this->_database->query($sql);

                if ($this->_database->affected_rows <= 0) {
                   throw new Exception("Konnte Bestellung nicht speichern.");
                }

                $orderingId = $this->_database->insert_id;
                $_SESSION['last_ordering_id'] = $orderingId;

                // 2. Insert each selected pizza into ordered_article
                foreach ($_POST['selectedPizzas'] as $articleId) {
                    $articleId = intval($articleId);
                    $sql = "INSERT INTO `ordered_article` (`article_id`, `ordering_id`, `status`) VALUES ({$articleId}, {$orderingId}, 0)";
                    $this->_database->query($sql);
                }

                // Fetch articles again to get their names
                $articles = $this->getViewData(); // Fetch articles again

                header("Location: Kunde.php?orderId={$orderingId}");
                exit();

            } else {
                header("Location: Bestellung.php?error=empty_selection");
                exit();
            }
        }
    }

    public static function main():void
    {
        try {
            $page = new Bestellung();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Bestellung::main();