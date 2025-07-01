<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€

session_start();

require_once './Page.php';

class KundenStatus extends Page
{
    protected function __construct()
    {
        parent::__construct();
        // to do: instantiate members representing substructures/blocks
    }

    public function __destruct()
    {
        parent::__destruct();
    }

    protected function getViewData():array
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
                $result[] = $row;
            }

            $recordset->free();
        }
        return $result;
    }

    protected function generateView():void
    {
        $data = $this->getViewData(); //NOSONAR ignore unused $data
        header("Content-Type: application/json; charset=UTF-8");
        $serializedData = json_encode($data);
        echo $serializedData;
        //$this->generatePageHeader('to do: change headline'); //to do: set optional parameters
        //$this->generatePageFooter();
    }

    protected function processReceivedData():void
    {
        //parent::processReceivedData();
    }

    public static function main():void
    {
        try {
            $page = new KundenStatus();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            //header("Content-type: text/plain; charset=UTF-8");
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

KundenStatus::main();