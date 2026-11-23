<?php

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\JFactory;
use Joomla\CMS\Factory;
//global $db;$db = Factory::getDbo();

// use Joomla\CMS\Factory;
// use Joomla\CMS\MVC\Controller\BaseController;
// use Joomla\CMS\Response\JsonResponse;


global $model;




class RegnModelKlienter extends ListModel
{
    // use Joomla\CMS\Factory;

    function lag_kontoplan($poster)
    {
        $database = $this->get_database();
        $regnskapsar = RegnModelKlienter::regnskapsar();
        // sjekke om kontoplanen eksisterer. kopierer fra bk dersom det ikke er tilfelle
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);
        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_kto"';
        $db->setQuery((string) $query);
        $kto = $db->loadResult();

        // sjekker om bk finnes
        $query = $db->getQuery(true);
        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_kto_bk"';
        $db->setQuery((string) $query);
        $bk = $db->loadResult();


        // kto kopieres fra bk hvis det ikke finnes, for å unngå feil i kontoplanen
        if ($kto == 0)
            if ($bk != 0) {  // kto kopieres fra bk hvis det ikke finnes, for å unngå feil i kontoplanen
                $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_kto AS SELECT * FROM ' . $database . 'qo7sn_regn_kto_bk;';
                $db->setQuery((string) $sql);
                $ret = $db->execute();
            } else
                return null;  //returerer null dersom ingen kto-tabeller finnes


        //sletter kontoplan, oppretter ny fra kto og tømmer den.
        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        //    $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_kontoplan AS SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
        $sql = 'DROP TABLE if exists ' . $database . 'qo7sn_regn_kontoplan;';
        $db->setQuery((string) $sql);
        $ret = $db->execute();

        $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_kontoplan AS SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
        $db->setQuery((string) $sql);
        $ret = $db->execute();

        // $sql = 'TRUNCATE TABLE ' . $database . 'qo7sn_regn_kontoplan;';
        // $db->setQuery((string) $sql);
        // $ret = $db->execute();

        // $sql = "SELECT kontoklasse 
        //         FROM INFORMATION_SCHEMA.COLUMNS 
        //         WHERE TABLE_NAME = '" . $database . "qo7sn_regn_kontoplan' 
        //         AND COLUMN_NAME = 'kontoklasse'  
        //         AND TABLE_SCHEMA = DATABASE()";

        // $stmt = $pdo->prepare($sql);
        // $stmt->execute([$table, $column]);

        // $exists = $stmt->fetch() ? true : false;

        // if ($exists) {
        //     echo "Column exists";
        // } else {
        //     echo "Column does not exist";
        // }



        // sjekk om kontoplanen eksisterer. Returner dersom det ikke er tilfelle
        $sql = 'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = "' . substr($database, 0, -1) . '"  AND TABLE_NAME = "qo7sn_regn_kontoplan"   AND COLUMN_NAME = "kontoklasse";';
        $db->setQuery((string) $sql);
        $result = $db->loadResult();
        if ($result == 0) {
            $sql = 'ALTER TABLE  ' . $database . 'qo7sn_regn_kontoplan ADD COLUMN kontoklasse VARCHAR(80),  ADD COLUMN saldo VARCHAR(80),  ADD COLUMN saldoar  VARCHAR(40);';
            $db->setQuery((string) $sql);
            $db->execute();
        }

        $sum = 0;
        foreach ($poster as $post) {
            if ($post->chk == 1) {
                $k = (int) substr($post->kto, 0, 4);
                if ($k < 3000) $B = 'B';
                else $B = 'R';
                $sql = 'insert into ' . $database . 'qo7sn_regn_kontoplan set 
                Navn="' . $post->Kontonavn . '",
                Ktonr="' .  preg_replace('/\D+/', '',  $post->Konto) . '",                   
                ResBal="' . $B . '",
                saldo="' . preg_replace('/(?<!^)\D+/', '',  $post->saldo) . '",     
                kontoklasse="' . end($post) . '";';
                $db->setQuery((string) $sql);
                $db->execute();
                $sum += $post->saldo;
            }
        }


        // legg til egenkap kto 9000
        $query = $db->getQuery(true);
        $sql = 'insert into ' . $database . 'qo7sn_regn_kontoplan set 
                Navn="Egenkapital",
                Ktonr="' .  preg_replace('/\D+/', '', 9000) . '",                   
                ResBal="' . $B . '",
                saldo="' . preg_replace('/(?<!^)\D+/', '', -$sum) . '",     
                kontoklasse="Egenkapital";';
        $db->setQuery((string) $sql);
        $db->execute();


        /// Oppdater saldoliste og historikk med saldobeløp



        $query = $db->getQuery(true);
        $sql = 'select * from  ' . $database . 'qo7sn_regn_kontoplan;';
        $db->setQuery((string) $sql);
        try {
            $kontoer = $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }

        $ref = '1';

        foreach ($kontoer as $konto) {
            if (!(($konto->saldo == '') || ($konto->saldo == '0'))) {
                $sql = 'insert into  ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,hittil,saldo,resbal) values '
                    . '(' . $regnskapsar . ',0,' . $konto->Ktonr . ',0,0,' . $konto->saldo . ',"B");';
                $db->setQuery((string) $sql);
                $res = $db->execute();


                if ($konto->saldo > 0)
                    $sql = 'insert into  ' . $database . 'qo7sn_regn_hist (ref,bilagsart,Bilag,Dato,debet,kredit,belop,Tekst) values '
                        . '(' . $ref++ . ',0,0,"' . $regnskapsar . '-01-01",' . $konto->Ktonr . ',0,' . $konto->saldo . ',"Saldo");';
                else
                    $sql = 'insert into  ' . $database . 'qo7sn_regn_hist (ref,bilagsart,Bilag,Dato,debet,kredit,belop,Tekst) values '
                        . '(' . $ref++ . ',0,0,"' . $regnskapsar . '-01-01",0,' . $konto->Ktonr . ',' . $konto->saldo . ',"Saldo");';
                $db->setQuery((string) $sql);
                $res = $db->execute();
            }
        }



        $sql = 'select * from ' . $database . 'qo7sn_regn_kontoplan order by Ktonr;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadAssocList();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
        // }
        //       } catch (Exception $e) {
        //     echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';

    }

    function hent_saldoer()  //************** doblet 
    {
        $database = $this->get_database();
        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select count(*) as antall from ' . $database . 'qo7sn_regn_hist;';
        $db->setQuery((string) $query);
        try {
            $ant_hist = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error hent_hist: ' . $e->getMessage() . '<br>';
        }

        $query = $db->getQuery(true);
        $query = 'select count(*) as antall from ' . $database . 'qo7sn_regn_saldo;';
        $db->setQuery((string) $query);
        try {
            $ant_saldo = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error hent_hist: ' . $e->getMessage() . '<br>';
        }

        $query = $db->getQuery(true);
        $query = 'select count(*) as antall from ' . $database . 'qo7sn_regn_trans;';
        $db->setQuery((string) $query);
        try {
            $ant_trans = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error hent_trans: ' . $e->getMessage() . '<br>';
        }


        if ($ant_hist > 0 || $ant_saldo > 0 || $ant_trans > 0)
            // if ($ant_hist > 0 && $ant_saldo > 0 && $ant_trans > 0)
            return "eksisterer " . $ant_hist . ' , ' . $ant_saldo . ' , ' . $ant_trans;
        else
            return "ikke_eksisterer ";
    }

    public function ny_saldo($ar, $poster, $startvariable)
    {
        $database = $this->get_database();
        if (!$database)
            return null;
        //   return null;
        $database = $this->get_database();
        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        $query = 'delete from ' . $database . 'qo7sn_regn_saldo where ar="' . $ar . '";';
        $db->setQuery((string) $query);
        try {
            $db->execute();
        } catch (Exception $e) {
            echo 'Error hent_hist: ' . $e->getMessage() . '<br>';
        }

        $ref = $startvariable->ref + 1;
        $bilag = $startvariable->bilag + 1;
        $bunt = $startvariable->buntn + 1;
        $bilagsart = 0;
        $dagens_dato = date('Y-m-d');


        foreach ($poster as $post) {
            if ($post->chk == 1) {
                $k = (int) substr($post->kto, 0, 4);
                if ($k < 3000) $B = 'B';
                else $B = 'R';
                $sql = 'insert into ' . $database . 'qo7sn_regn_saldo set 
             ar="' . $ar . '",
            periode="Januar",
            kto="' .  preg_replace('/\D+/', '',  $post->kto) . '",                   
            belop=0,
            hittil=0,
            saldo=' . preg_replace('/(?<!^)\D+/', '',  $post->saldo) . ',     
            resbal="' . $B . '";';
                $db->setQuery((string) $sql);
                $db->execute();

                $sql = 'insert into ' . $database . 'qo7sn_regn_hist set 
                   ref="' . $ref++ . '",
                   bilagsart=' . $bilagsart . ', 
                   bunt="' . $bunt . '",    
                   dato="' . $ar . '-01-01",';
                if ($post->saldo > 0)
                    $sql .= ' debet="' .  $post->kto . '",';
                else
                    $sql .= ' kredit="' .  $post->kto . '",';
                $sql .= ' belop="' . preg_replace('/(?<!^)\D+/', '',  $post->saldo) . '",
                tekst="Saldo",
                  regdato="' . $dagens_dato . '",
                buntnr=' . $bunt . ';';
                $db->setQuery((string) $sql);
                try {
                    $db->execute();
                } catch (Exception $e) {
                    echo 'Error hent_hist: ' . $e->getMessage() . '<br>';
                }
            }
        }
    }

    function grant()
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = "GRANT ALL PRIVILEGES ON *.* TO 'admin'@'%' WITH GRANT OPTION;";
        $db->setQuery((string) $sql);
        try {
            return $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
    }

    function get_database()
    {
        $model = new RegnModelKlienter;
        $user = Factory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if ($database) {
            if (($database[0] == "X") || ($database[0] == "$"))
                $database = substr($database, 1);
            $database = $database . '.';
        }
        //  $model->oppdater_user($user);
        return $database;
    }
    function hent_firma()
    {
        //$model = new RegnModelKlienter;
        $database = $this->get_database();

        if (!$database)
            return null;
        //   return null;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadObject();
            return $ret;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function opprett_klient($username)
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_users order by authProvider desc limit 1';
        $db->setQuery((string) $sql);
        $last = $db->loadAssoc();
        if ($last['authProvider']) {
            if (($last['authProvider'])[0] == "X")
                $last['authProvider'] = substr($last['authProvider'], 1);
            $letters = preg_replace('/[^a-zA-Z]/', '', $last['authProvider']); // "abcdef"

            // Extract only numbers
            $numbers = (int) preg_replace('/[^0-9]/', '', $last['authProvider']); // "123456"
            $numbers++;
            $nyfolder = $letters . $numbers;
        } else
            $nyfolder = 'reg100001';


        $sql = $db->getQuery(true);
        $sql = 'SHOW DATABASES LIKE "' . $nyfolder . '";';
        $db->setQuery((string) $sql);
        $last = $db->loadAssoc();
        // if ($last)
        //     return $nyfolder;

        // tiigang for admin på alle baaser:
        $sql = $db->getQuery(true);
        $sql = "GRANT ALL PRIVILEGES ON *.* TO 'admin'@'%' WITH GRANT OPTION;";
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error grant  all: ' . $e->getMessage() . '<br>';
        }


        //opprette database
        $sql = $db->getQuery(true);
        $sql = "DROP DATABASE IF EXISTS " . $nyfolder . ";";
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error creating databse: ' . $e->getMessage() . '<br>';
        }

        //opprette database
        $sql = $db->getQuery(true);
        $sql = "CREATE DATABASE " . $nyfolder . ";";
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error creating databse: ' . $e->getMessage() . '<br>';
        }

        // Grant privileges to user at the new database
        $sql = 'GRANT ALL PRIVILEGES ON ' . $nyfolder . '.* TO "' . $username . '"@"%"  IDENTIFIED BY "230751";';
        //   $sql = 'GRANT ALL PRIVILEGES ON ' . $nyfolder . '.* TO admin  IDENTIFIED BY "230751";';
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            //   echo 'Error grant: ' . $e->getMessage() . '<br>';
        }

        return $nyfolder;  // returnerer ny klient, oppdatert klientliste og opprettet en tom database
    }

    function hent_mal($database, $fil)  // henter regnskapsmal og legger den inn i databasen for klienten
    {

        $host = "localhost";
        $user = "admin";
        $pass = "230751";
        $dbname = $database;

        // // 1. Connect WITHOUT database
        // $conn = new mysqli($host, $user, $pass);

        // if ($conn->connect_error) {
        //     die("Connection failed: " . $conn->connect_error);
        // }

        // // 2. Check if database exists
        // $result = $conn->query("SHOW DATABASES LIKE '$dbname'");

        // if ($result->num_rows === 0) {
        //     // Database does not exist → create it
        //     if ($conn->query("CREATE DATABASE `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        //         echo "Database created successfully<br>";
        //     } else {
        //         die("Error creating database: " . $conn->error);
        //     }
        // } else {
        //     echo "Database already exists<br>";
        // }

        // // 3. Select the database
        // $conn->select_db($dbname);

        // $conn->close();



        $servername = "localhost";
        $username = "admin";
        // $password = ""; // your MySQL password
        $password = "230751"; // your MySQL password

        // Create connection
        $conn = new mysqli($servername, $username, $password);
        // copy content of mal.sql to the new database
        $targetDbName = $database; //$array->idref; // The database you want to import into
        include 'import.php';   //$importfolder
        $kontomaler = 'c:\sql\klientmaler\\';
        $dir = $kontomaler;
        //     $dir = 'c:\sql/klientmaler/';
        echo 'dir: ' . $dir . '<br>';
        $sqlFilePath = $dir . $fil; //"e:\sql\mal1.sql"; // Path to your SQL file

        // Create connection
        //  $conn = new mysqli($servername, $username, $password);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Select the target database
        $conn->select_db($targetDbName);

        // Read the entire SQL file
        $sql = file_get_contents($sqlFilePath);
        if ($sql === false) {
            die("Error reading SQL file.");
        }

        // Execute the SQL commands
        if ($conn->multi_query($sql)) {
            do {
                // Store first result set
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            } while ($conn->more_results() && $conn->next_result());
            //  echo "SQL file imported successfully!";
        } else {
            echo "Error importing SQL file: " . $conn->error;
        }
        // $conn->close();
        // // use the test database
        // $sql = "USE test ;";
        // if ($conn->query($sql) === TRUE) {
        //     //       echo "use  test <br>";
        // } else {
        //     echo "Error creating database: " . $conn->error . '<br>';
        // }
        // // Update the firma name in the new database
        // $db = Factory::getDbo();
        // $sql = $db->getQuery(true);
        // $sql = "update " . $array['folder_name'] . ".qo7sn_regn_firma set Firmanavn='" . $array['firma'] . "',epost='"
        //     . $array['epost'] . "',brukernavn='" . $array['brukernavn'] . "',telefon='" . $array['telefon'] . "',passord='" . $array['passord'] . "';";
        // $db->setQuery((string) $sql);
        // try {
        //     $firma = $db->execute();
        //     return $array['folder_name'];
        // } catch (Exception $e) {
        //     echo "Error loading object list: " . $e->getMessage();
        // }
        //   echo 'Klient opprettet: ' . $array->idref . '      ' . $array->folder_name . '<br>';
        //  JFactory::getApplication()->close();

    }


    function oppdater_user($user) // oppdaterr firma for klient med info fra user reg i joomla
    {
        $model = new RegnModelKlienter;
        $database = $model->get_database();
        //$model->oppdater_user($user);
        $db = Factory::getDbo();    // oppdaterer user-reg i joomla med ny status
        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_users  set authProvider="' . $user->authProvider . '" where username="' . $user->username . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }

        // $sql = $db->getQuery(true);
        // $sql = 'select * from qo7sn_users;';
        // $db->setQuery((string) $sql);
        // try {
        //     $users = $db->loadAssoclist();
        // } catch (Exception $e) {
        //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        // }

        // $sql = $db->getQuery(true);
        // $sql = 'select * from qo7sn_regn_firma;';
        // $db->setQuery((string) $sql);
        // try {
        //     $firmadata = $db->loadAssoclist();
        // } catch (Exception $e) {
        //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        // }
        // name,username,email,password,authProvider
        // $sql = $db->getQuery(true);
        // //       $sql = 'update '.$database.'qo7sn_regn_firma a INNER JOIN qo7sn_users b  SET a.Firmanavn=b.name,a.epost=b.email,a.kontaktperson=b.username;
        // $sql = 'update ' . $database . 'qo7sn_regn_firma   SET Firmanavn="' . $user->name . '", epost= "' . $user->email . '", kontaktperson="' . $user->username . '";';
        // $db->setQuery((string) $sql);
        // try {
        //     $ret = $db->execute();
        // } catch (Exception $e) {
        //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        // }

        $db1 = str_replace(".", "", $database);  // oppdater klientregisteret hos master/admin
        $sql = $db->getQuery(true);
        $sql = 'SELECT * FROM qo7sn_regn_klienter WHERE folder_name like "%' . $db1 . '%";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
        if (!$ret) {
            $sql = $db->getQuery(true);
            $sql = 'insert into qo7sn_regn_klienter  (firma,epost,telefon,folder_name,brukernavn) values '
                . '("' . $user->name . '","' . $user->email . '","12345","' . $user->authProvider . '","' . $user->username . '");';
            $db->setQuery((string) $sql);
            try {
                $ret = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching row: ' . $e->getMessage() . '<br>';
            }
        } else {
            $sql = $db->getQuery(true);
            //    $sql = 'update qo7sn_regn_klienter a inner join  set firma="' . $user->name . '", epost="' . $user->email . '", telefon= "' . $database . 'qo7sn_regn_firma.telefon ;';
            $sql = 'update qo7sn_regn_klienter a INNER JOIN  ' . $db1 . '.qo7sn_regn_firma b set a.firma="' . $user->name . '", a.epost="' . $user->email . '", a.telefon= b.telefon,folder_name= "' . $user->authProvider . '" where folder_name like "%' . $db1 . '%";';
            $db->setQuery((string) $sql);
            try {
                $ret = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching row: ' . $e->getMessage() . '<br>';
            }
        }
    }

    function oppdater_firma($firma)
    {
        $model = new RegnModelKlienter;
        $database = $model->get_database();
        //   return null;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_firma set firmanavn="' . $firma["firmanavn"] . '",'
            . ' postnr="' . $firma["postnr"] . '", poststed="' . $firma["poststed"] . '", regnskapsar="' . $firma["regnskapsar"] . '",'
            . ' epost="' . $firma["epost"] . '", telefon="' . $firma["telefon"] . '", adresse="' . $firma["adresse"] . '",regnskapsmal="' . $firma["regnskapsmal"] . '",kontomal="' . $firma["kontomal"] . '",kontoplan="' . $firma["kontoplan"] . '", '
            . ' kontaktperson="' . $firma["kontaktperson"] . '";';

        //     . ', regnskapsar="' . $firma->regnskapsar . '", orgnr="' . $firma->orgnr . '", epost="' . $firma->epost . '", '
        //     . 'telefon="' . $firma->telefon . '", adresse="' . $firma->adresse . '", postnr="' . $firma->postnr . '", '
        //     . 'poststed="' . $firma->poststed . '", kontonr="' . $firma->kontonr . '", '
        //     . 'faktura_tekst="' . $firma->faktura_tekst . '", faktura_ekstra="' . $firma->faktura_ekstra . '", '
        //     . 'faktura_mva="' . $firma->faktura_mva . '", faktura_kundeinfo="' . $firma->faktura_kundeinfo . '", '
        //     . 'faktura_levinfo="' . $firma->faktura_levinfo . '", faktura_varelinjer="' . $firma->faktura_varelinjer . '", '
        //     . 'faktura_tekst_bunn="' . $firma->faktura_ tekst_bunn . '", faktura_egenref="' . $firma->faktura_egenref . '", '
        //     . 'faktura_lev_egenref="' . $firma->faktura ->lev_egenref . '", faktura_lev_mva="' . $firma->faktura_lev_mva . '";';
        // //  . ' where ID=1;';           
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute();
        } catch (Exception $e) {
            echo 'Error oppdater firmareg: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_users set name="' . $firma["firmanavn"] . '", email="' . $firma["epost"] . '" where username="' . $firma["brukernavn"] . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute();
        } catch (Exception $e) {
            echo 'Error oppdater firmareg: ' . $e->getMessage() . '<br>';
        }
    }
    function kontomal()
    {
        $database = $this->get_database();

        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");

        $query = $db->getQuery(true);
        $query = 'select  * from   ' . $database . 'qo7sn_regn_ktomal';
        $db->setQuery((string) $query);
        try {
            return   $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error kontolilste: ' . $e->getMessage() . '<br>';
        }
    }


    function check_achk()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('achk', 0);
        $sql = $db->getQuery(true);
        $sql = 'SELECT IF(COUNT(*) = SUM(chk = 1), 1, 0) AS result FROM ' . $database . 'qo7sn_regn_ktomal;';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadResult();
            return $ret;
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    public function hent_csv_kontomal($csvfil_liste)   // henter csv-fil med kontoplan og legger det i kontomalregisteret
    {

        // dropper kontomalregisteret

        $database = $this->get_database();

        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");

        $query = $db->getQuery(true);
        $query = ' TRUNCATE TABLE  ' . $database . 'qo7sn_regn_ktomal';
        $db->setQuery((string) $query);
        try {
            $db->execute();
        } catch (Exception $e) {
            echo 'Error kontolilste: ' . $e->getMessage() . '<br>';
        }

        //leser første linje
        $query = $db->getQuery(true);
        $query = 'insert into  ' . $database . 'qo7sn_regn_ktomal (chk,ktoid,kto,navn,ktotype,config,br) values ';

        foreach ($csvfil_liste as $linje) {
            if (substr($linje, 0, 6) != "Konto;") {
                $items = explode(";", $linje);
                if ($items[0] >= 3000) $br = "R";
                else $br = "B";
                $query .= '(0,' . $items[0] . ',' . $items[0] . ',"' . $items[1] . '","' . $items[2] . '","","' . $br . '"),';
            }
        };
        $query = substr($query, 0, -1);
        $query .= ';';
        $db->setQuery((string) $query);
        try {
            $db->execute(true);
        } catch (Exception $e) {
            echo 'Error kontolilste: ' . $e->getMessage() . '<br>';
        }

        $query = $db->getQuery(true);
        $query = 'select * from  ' . $database . 'qo7sn_regn_ktomal';
        $db->setQuery((string) $query);
        try {
            $ret =  $db->loadObjectList();
            return $ret;
        } catch (Exception $e) {
            echo 'Error kontolilste: ' . $e->getMessage() . '<br>';
        }
    }


    function regnskapsar()  // regnskapsar fra firmaregisteret
    {
        // $user = JFactory::getUser();
        // $username = $user->username;
        $database = $this->get_database();
        // finn buntnr som er brukt i hostorikken  for balansaldo for regnskapsåret

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select Regnskapsar from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadAssoc()["Regnskapsar"];
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
    }
    function regnskapsarliste()  // generer regnskapsår fra historikken. Legger på nåværende ¨åar
    {
        // $user = JFactory::getUser();
        // $username = $user->username;
        $database = $this->get_database();
        // finn buntnr som er brukt i hostorikken  for balansaldo for regnskapsåret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'SELECT YEAR(dato) AS regnskapsar FROM ' . $database . 'qo7sn_regn_hist GROUP BY YEAR(dato);';
        $db->setQuery((string) $sql);
        try {
            $arliste = $db->loadObjectList();

            if (!in_array(date('Y'), $arliste))
                $arliste[] = date('Y');
            return $arliste;
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
    }

    public function startvariable($ar)
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select buntnr from ' . $database . 'qo7sn_regn_hist where year(dato)="' . $ar . '" order by buntnr desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $buntnr =  $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
        $sql = 'select bilag from ' . $database . 'qo7sn_regn_hist where year(dato)="' . $ar . '" order by buntnr bilag limit 1;';
        $db->setQuery((string) $sql);
        try {
            $bilag =  $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
        $sql = 'select ref from ' . $database . 'qo7sn_regn_hist  order by ref desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $ref =  $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }

        startvariable = [];
        startvariable['buntnr'] = $buntnr;
        startvariable['bilag'] = $bilag;
        startvariable['ref'] = $ref;
        return startvariable;
    }


    function hent_poster($fil, $mode, $funk) // $mode er klasse
    {

        $database = $this->get_database();
        if (!$funk)
            $funk = "Alle";
        // sjekke om kontoplanen eksisterer. Returner null dersom det ikke er tilfelle
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);
        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_ktomal"';
        $db->setQuery((string) $query);
        $ret = $db->loadResult();
        if ($ret == 0) return null; //"Ingen kontomal er opprettet";

        // slett saldo for resultatkontoer dersom det er resultatposter som skal hentes. Dette for å unngå at gamle saldoer vises i resultatregnskapet
        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_' . $fil . ' set saldo=null where kto>=3000;';
        $db->setQuery((string) $query);
        $ret = $db->execute(true);

        // leser feltnavn:
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' limit 1;';
        $db->setQuery((string) $query);
        $ret = $db->loadObject();
        if (!$ret) return null; //"Ingen kontomal er opprettet";

        // ekstrakt feltnavn og verdier til objekter
        $fields = implode(';', array_keys(get_object_vars($ret)));
        $words = explode(";", $fields);
        if (count($words) > 6)
            $select = $words[6];

        // Leser postene:
        $query = $db->getQuery(true);
        if ($funk == 'Alle') {
            if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil;
            else if ($mode == "Resultat")
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where kto>="3000"';
            else if ($mode == "Balanse")
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where kto<"3000"';
            else
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where ktotype="' . $mode . '"';
        } else if ($funk == "Valgte") {
            if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where  chk="1"';
            else if ($mode == "Resultat")
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where kto>="3000" and chk="1"';
            else if ($mode == "Balanse")
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where kto<"3000" and chk="1"';

            else
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where ktotype="' . $mode . '" and  chk="1"';
        } else if ($funk == "Nye") {
            if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where   LEFT(ktoid, 1)="X"';
            else
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where  (( LEFT(ktoid, 1)="X") and ( ktotype="' . $mode . '"))';
        }
        $query .= ' order by kto;';
        $db->setQuery((string) $query);
        try {
            $ret = $db->loadObjectList();
            if ($funk == "Nye") {
                $obj1 = new stdClass();
                $obj1->chk = "1";
                $obj1->kto = "&lt;kto&gt;";
                $obj1->ktoid = "$ ny";
                $obj1->navn = "&lt;navn&gt;";
                $obj1->ktotype = "&lt;ktotype&gt;";
                $obj1->config =  "";
                $obj1->br =  "";
                $obj1->saldo =  "";
                $ret[] = $obj1;
            }
            return $ret;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function  kontotyper($poster, $words)
    {

        // check if the table exists
        $database = $this->get_database();
        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        $last = end($words);

        $query = 'SELECT ' . $last . ', COUNT(*) AS total FROM ' . $database . 'qo7sn_regn_ktomal GROUP BY ' . $last . ';';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
            $ret1 = [];

            foreach ($res as $r)
                $ret1[] = $r->$last;
            return $ret1;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function konti()
    {
        $database = $this->get_database();
        $db = Factory::getDBO();
        $query = $db->getQuery(true);

        $query = 'SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }
}
