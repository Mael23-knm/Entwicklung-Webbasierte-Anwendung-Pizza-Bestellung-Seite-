<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

session_start();

require_once './Page.php';

class Bestellung extends Page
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
        $Article = $this->getViewData(); //NOSONAR ignore unused $data
        $this->generatePageHeader('Bestellung Übersicht'); //to do: set optional parameters

        if (isset($_GET['error']) && $_GET['error'] === 'empty_selection') {
        echo "<p style='color: red;'>Fehlende Auswahl oder Adresse. Bitte erneut versuchen.</p>";
        }

        echo <<<HTML
        <header>
            <h1>Bestellung</h1>
        </header>
        <main>
            <section id="pizzaMenu">
                <h2>Speisekarte</h2>
        HTML;

        foreach ($Article as $pizza) {
            $name = htmlspecialchars($pizza["name"]);
            $price = number_format((float)$pizza["price"], 2, ',', '') . ' €';
            $pic = htmlspecialchars($pizza["picture"]);

            echo <<<HTML
            <article>
                <h3>{$name}</h3>
                <img src="../../Bilder/{$pic}" width="250" height="250" alt="" title="{$name}">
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

        foreach ($Article as $pizza) {
            $articleId = htmlspecialchars($pizza["article_id"]);
            $name = htmlspecialchars($pizza["name"]);
            echo "<option value='{$articleId}'>{$name}</option>";
        }

        //to do: change hardcoded price
        echo <<<HTML
                </select>
                <p>45,5€</p>

                <input type="hidden" name="totalPrice" value="45.5€">
                <input type="text" name="adresse" placeholder="Ihre Adresse" size="30" maxlength="80" required>
                <input type="submit" value="Bestellen">
                <input type="reset" value="Alle Löschen">
            </form>
        </section>
    </main>
    HTML;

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
        //parent::processReceivedData();
        // to do: call processReceivedData() for all members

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

// This call is starting the creation of the page. 
// That is input is processed and output is created.
Bestellung::main();

// Zend standard does not like closing php-tag!
// PHP doesn't require the closing tag (it is assumed when the file ends). 
// Not specifying the closing ? >  helps to prevent accidents 
// like additional whitespace which will cause session 
// initialization to fail ("headers already sent"). 
//? >

