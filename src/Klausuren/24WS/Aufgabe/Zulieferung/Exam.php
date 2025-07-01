<?php declare(strict_types=1);
// UTF-8 marker äöüÄÖÜß€
require_once './Page.php';

class Exam extends Page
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
        $result = [];

        return $result;
    }

    protected function generateView():void
    {
        $this->generatePageHeader('H_DA Registrierung');
        echo <<<HTML
        <header>
            <h1>H_DA Registrierung</h1>
            <nav>
                <a href="#">Home</a>
                <a href="#">Unterseite 1</a>
                <a href="#">Unterseite 2</a>
            </nav>
        </header>
        <main>
            <section id="benutzer_anlegen">
                <h2>Benutzer anlegen</h2>
                <form action="Exam.php" method="post" accept-charset="UTF-8">
                    <input type="text" name="benutzer" placeholder="Benutzername eingeben" size="30" maxlength="80" required>
                    <input type="password" name="passwort" placeholder="Passwort eingeben" size="30" required>
                    <input type="submit" value="Anlegen">
                </form>
            </section>
            <section id="passwortstärke">
                <h2>Passwortstärke</h2>
            </section>
HTML;

        $this->generatePageFooter();
        
    }

    protected function processReceivedData():void
    {
        //parent::processReceivedData();
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            if (isset($_POST['name'], $_POST['passwort']) && 
                !empty($_POST['name']) && 
                !empty($_POST['passwort'])
                ) {
                    $username = $this->_database->real_escape_string($_POST['name']);
                    $passwort = $this->_database->real_escape_string($_POST['passwort']);

                    $sql_check_benutzer = "SELECT name FROM user WHERE name=$username"
                    $record_set = $this->_database->query($sql_check_benutzer);
                    $record = $record_set->fetch_associate();
                    if ($record){
                        header('Location: Exam.php?success=false');
                        exit();
                    } else {
                        $sql = "INSERT INTO user (name, password) VALUES ('$name', '$')"
                        $this->_database->query($sql);
                        
                        header('Location: Exam.php?success=true');
                        exit();
                    }
                }
        }
    }

    public static function main():void
    {
        try {
            $page = new Exam();
            $page->processReceivedData();
            $page->generateView();
        } catch (Exception $e) {
            header("Content-type: text/html; charset=UTF-8");
            echo $e->getMessage();
        }
    }
}

Exam::main();
