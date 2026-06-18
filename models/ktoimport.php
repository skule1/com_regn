  <style>
      .upload-btn {
          padding: 8px 14px;
          background: #2b7cff;
          color: white;
          cursor: pointer;
          border-radius: 5px;
      }
  </style>
  <html lang="nb">
  <?php

    /*
execute()	Run query, no result
loadResult()	Single value
loadRow()	One row (numeric)
loadAssoc()	One row (assoc)
loadObject()	One row (object)
loadRowList()	Many rows (numeric)
loadAssocList()	Many rows (assoc)
loadObjectList()	Many rows (object)
insertObject()	Insert row
updateObject()	Update row
insertid()	Last insert ID


*/
    defined('_JEXEC') or die;

    use Joomla\CMS\MVC\Model\ListModel;
    use Joomla\CMS\Factory;

    class RegnModelKtoimport extends ListModel
    {
        function get_database()
        {
            $user = Factory::getUser();
            $username = $user->username;
            $database = $user->authProvider;
            if ($database) {
                if (($database[0] == "X") || ($database[0] == "$"))
                    $database = substr($database, 1);
                $database = $database . '.';
            }
            return $database;
        }



        public function ar()
        {
            $database = $this->get_database();
            $db = Factory::getDBO();
            $query = $db->getQuery(true);
            $query = 'select * from ' . $database . '#__regn_firma;';
            $db->setQuery((string) $query);
            try {
                $res = $db->loadObject();
                return  $res->regnskapsar;
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }

        function hent_filnavn()
        {

            //         if (isset($_GET['csv_file'])) {
            //             echo $_GET['csv_file'] . '<br>';
            //             //exit();
            //      //     $f= new ModStorebrandHelper;
            //    //  echo    ModStorebrandHelper::read_csv($_GET['csv_file']);
            //      echo    ModStorebrandHelper::read_csv($_GET['csv_file']);

            //             $data = ModStorebrandHelper::getData();
            //             echo 'gg<br>';
            //             // Load the layout
            //             require ModuleHelper::getLayoutPath('mod_storebrand');
            //         }

            //   echo 'gg<br>';



            if (isset($_POST['upload'])) {
                //    echo ' Check if a file was uploaded <br>';
                if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
                    // Get file details
                    $fileTmpPath = $_FILES['csv_file']['tmp_name'];
                    $fileName = $_FILES['csv_file']['name'];
                    $fileSize = $_FILES['csv_file']['size'];
                    $fileType = $_FILES['csv_file']['type'];
                    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                    // echo "File is successfully uploaded. <br>";
                    //  echo "Filnavn: $fileName <br>";
                    //       echo "Fil størrelse: $fileSize bytes <br>";
                    // echo "File Type: $fileType <br>";
                    //    echo "File Path: $dest_path";
                    // Check if the uploaded file is a CSV
                    if (
                        $fileExtension === 'csv'
                    ) {
                        // Specify the upload directory
                        $uploadDir = './components/com_regn/uploads/';
                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true); // Create directory if it doesn't exist
                        }

                        $destination = $uploadDir . $fileName;

                        // Move the file to the uploads directory
                        if (move_uploaded_file($fileTmpPath, $destination)) {
                            echo "Vellykket opplasting av " . $fileName . "! <br>";
                            // echo "File saved at: $destination <br>";
                        }
                    }
                    return $fileName;

                    // $csvhent = new ModStorebrandHelper;
                    // // $csvhent->read_csv($destination);
                    // $data = $csvhent->getData();
                    // foreach ($data as $line) {
                    //     echo $line['dato'] . '<br>';
                    // }
                    // //     $t=json_decode($line);

                    // $csvhent->getData($destination);

                    // foreach ($csvhent as $line) {
                    //     //     $t=json_decode($line);
                    //     //       echo $t[0].'<br>';
                    //     echo $line . '<br>';
                    // }
                    // require JModuleHelper::getLayoutPath(
                    //     'mod_storebrand',
                    //     'default'
                    // );
                }
            } else
                echo '  <html lang="nb">
            <form action="" method="POST" enctype="multipart/form-data">
        <label for="csv_file" >Last opp en kontoplan csv fil: </label>
        <input type="file" name="csv_file"  id="csv_file" accept=".csv">
        <button type="submit" class="upload-btn" name="upload" >Last opp</button>
    </form><br>';






            //   <html lang="nb">

            //   <label for="fileUpload" class="upload-btn">Velg fil</label>
            //   <input type="file" id="fileUpload" hidden>
















        }

        public function opprett_impkto($llines, $base)
        {
            $firstItem = trim(array_shift($llines));

            if (str_contains($firstItem, ";"))
                $words = explode(";", $firstItem);
            else if (str_contains($firstItem, ":"))
                $words = explode(":", $firstItem);
            else if (str_contains($firstItem, ","))
                $words = explode(",", $firstItem);
            else
                return "feil i separere feltnavn i csv-fil. Bruk semikolon eller komma som separator.";
            $database = $this->get_database();
            // $db = Factory::getDBO();
            $db = Factory::getContainer()->get('DatabaseDriver');
            // $db = $this->getDatabase();
            $sql = $db->getQuery(true);
            $sql = 'DROP TABLE IF EXISTS ' . $database . 'qo7sn_regn_' . $base . ' ;';
            $db->setQuery((string) $sql);
            try {
                $res = $db->execute();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            };
            $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_' . $base . ' (';
            $sql .= 'chk BINARY,kto varchar(50), saldo varchar(50),';
            foreach ($words as $word) {
                $sql .= $word . ' VARCHAR(100),';
            }
            //     $sql .= 'Saldo  VARCHAR(100),';
            //    $sql .= ' PRIMARY KEY (' . $words[0] . '  ));';
            //   $sql .= ' PRIMARY KEY (kto));';
            $sql[strlen($sql) - 1] = ')';
            $sql .= ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;';
            $db->setQuery((string) $sql);
            try {
                $res = $db->execute();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }

            $newString = str_replace(";", ",", $firstItem);
            //     $newString = 'chk,' . $newString;

            $sql = $db->getQuery(true);
            $sql .= 'insert into ' . $database . 'qo7sn_regn_' . $base . '   (chk,kto,saldo,' . $newString . ') VALUES ';

            foreach ($llines as $line) {
                $line = trim($line);
                if (str_contains($firstItem, ";"))
                    $val = explode(";", $line);
                else if (str_contains($line, ":"))
                    $val = explode(":", $line);
                else if (str_contains($line, ","))
                    $val = explode(",", $line);

                $sql .= '(0,"' . substr($val[0], 0, 4) . '","0",';
                for ($i = 0; $i < count($val); $i++)
                    $sql .= '"' . $val[$i] . '",';
                $sql = substr($sql, 0, -1);
                $sql .=  '),';
            }
            $sql = substr($sql, 0, -1);
            $sql .= ";";
            $db->setQuery((string) $sql);
            try {
                $res = $db->execute();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }

            $sql = 'select * from  ' . $database . 'qo7sn_regn_' . $base . ' order by kto';
            $db->setQuery((string) $sql);
            try {
                $res = $db->loadObjectList();
                return $res;
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }
        function lag_kontoplan($poster)
        {
            $database = $this->get_database();
            $db = Factory::getDBO();
            $query = $db->getQuery(true);
            //    $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_kontoplan AS SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
            $sql = 'DROP TABLE if exists ' . $database . 'qo7sn_regn_kontoplan;';
            $db->setQuery((string) $sql);
            $ret = $db->execute();

            $sql = 'CREATE TABLE ' . $database . 'qo7sn_regn_kontoplan AS SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
            $db->setQuery((string) $sql);
            $ret = $db->execute();

            $sql = 'TRUNCATE TABLE ' . $database . 'qo7sn_regn_kontoplan;';
            $db->setQuery((string) $sql);
            $ret = $db->execute();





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


            foreach ($poster as $post) {
                if ($post->chk == 1) {
                    $k = (int) substr($post->kto, 0, 4);
                    if ($k < 3000) $B = 'B';
                    else $B = 'R';
                    $sql = 'insert into ' . $database . 'qo7sn_regn_kontoplan set 
                Navn="' . $post->Kontonavn . '",
                Ktonr="' .  preg_replace('/\D+/', '',  $post->Konto) . '",                   
                ResBal="' . $B . '",
                saldo="' . preg_replace('/\D+/', '',  $post->saldo) . '",
                kontoklasse="' . end($post) . '";';
                    $db->setQuery((string) $sql);
                    $db->execute();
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
        function kopier_kto()
        {
            $database = $this->get_database();
            $db = Factory::getDBO();

            $query = $db->getQuery(true);
            $query = 'DROP TABLE IF EXISTS  ' . $database . 'qo7sn_regn_kto_bk;';
            $db->setQuery((string) $query);
            $res = $db->execute();

            $query = $db->getQuery(true);
            $query = 'CREATE TABLE ' . $database . 'qo7sn_regn_kto_bk AS SELECT * FROM ' . $database . 'qo7sn_regn_kto;';
            $db->setQuery((string) $query);
            $res = $db->execute();

            $query = $db->getQuery(true);
            $query = 'DROP TABLE IF EXISTS  ' . $database . 'qo7sn_regn_kto;';
            $db->setQuery((string) $query);
            $res = $db->execute();

            $query = $db->getQuery(true);
            $query = 'CREATE TABLE ' . $database . 'qo7sn_regn_kto AS SELECT * FROM ' . $database . 'qo7sn_regn_kontoplan;';
            $db->setQuery((string) $query);
            $res = $db->execute();
        }

        function hent_saldoer()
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


            if ($ant_hist > 0 && $ant_saldo > 0 && $ant_trans > 0)
                return "eksisterer " . $ant_hist . ' , ' . $ant_saldo . ' , ' . $ant_trans;
            else
                return "ikke_eksisterer ";
        }


        function antall_poster()
        {
            $database = $this->get_database();
            $db = Factory::getDBO();
            $query = $db->getQuery(true);
            $query = 'SELECT COUNT(*) FROM ' . $database . 'qo7sn_regn_ktomal;';
            $db->setQuery((string) $query);
            try {
                return $db->loadResult();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }

        function hent_poster($fil, $mode, $funk) // $mode er klasse
        {

            $database = $this->get_database();

            // sjekke om kontoplanen eksisterer. Returner dersom det ikke er tilfelle
            $db = Factory::getDBO();
            $datab = $str = rtrim($database, ".");
            $query = $db->getQuery(true);
            $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_ktomal"';
            $db->setQuery((string) $query);
            $ret = $db->loadResult();
            if ($ret == 0) return 0; //"Ingen kontomal er opprettet";

            // leser feltnavn:
            $db = Factory::getDBO();
            $datab = $str = rtrim($database, ".");
            $query = $db->getQuery(true);
            $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' limit 1';
            $db->setQuery((string) $query);
            $ret = $db->loadObject();
            if (!$ret) return null; //"Ingen kontomal er opprettet";
            $fields = implode(';', array_keys(get_object_vars($ret)));
            $words = explode(";", $fields);
            if (count($words) > 5)
                $select = $words[5];

            // Leser postene:
            $query = $db->getQuery(true);
            if ($funk == 'Alle') {
                if ($mode == 'nykonto')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  order by Ktonr ';
                else if ($mode == 'kontoplan')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ';
                else  if ($mode == 'Alle')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  order by kto ';
                else {
                    if ($mode == 'Resultat')
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(kto,1,5)>=3000 order by kto ;';
                    else  if ($mode == 'Balanse')
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where substring(kto,1,5)<3000 order by kto ;';
                    else {
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(' . $select . ',1,5) IN (SUBSTRING("' . $mode . '",1,5)) order by kto ;';
                        //          $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where chk=1';
                    }
                    // $resultat = "('Innte', 'Kostn', 'Finan')";
                    // $balanse = "('Eiend', 'Egenk', 'Gjeld')";

                    // if ($mode == 'Resultat')
                    //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN ' . $resultat . ' order by kto ;';
                    // else  if ($mode == 'Balanse')
                    //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN ' . $balanse . ' order by kto ;';
                    // else
                    //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN (SUBSTRING("' . $mode . '",1,5)) order by kto ;';
                }
            } else if ($funk == 'Valgte') {

                if ($mode == 'nykonto')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by Ktonr ';
                else if ($mode == 'kontoplan')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ';
                else  if ($mode == 'Alle')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ';
                else {
                    if ($mode == 'Resultat')
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(kto,1,5)>=3000  and chk=1 order by kto ;';
                    else  if ($mode == 'Balanse')
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where substring(kto,1,5)<3000 and chk=1 order by kto ;';
                    else
                        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN (SUBSTRING("' . $mode . '",1,5)) and chk=1  order by kto ;';

                    // $resultat = "('Innte', 'Kostn', 'Finan')";
                    // $balanse = "('Eiend', 'Egenk', 'Gjeld')";

                    // if ($mode == 'Resultat')
                    //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN ' . $resultat . ' order by kto ;';
                    // else  if ($mode == 'Balanse')
                    //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(Kontoklasse,1,5) IN ' . $balanse . ' order by kto ;';
                    // else
                    //     $query = 'select * from



                }
            }

            $db->setQuery((string) $query);
            try {
                $ret = $db->loadObjectList();
                return $ret;
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }

        public function tab_describe($table)
        {
            $database = $this->get_database();
            $db = Factory::getDBO();
            $sql = $db->getQuery(true);

            // $table = 'your_table';
            $sql = "DESCRIBE `$table`";
            $types = [];
            while ($row = $result->fetch_assoc()) {
                echo "Field: {$row['Field']}<br>";
                echo "Type: {$row['Type']}<br>";
                echo "Null: {$row['Null']}<br>";
                echo "Key: {$row['Key']}<br>";
                echo "Default: {$row['Default']}<br>";
                echo "Extra: {$row['Extra']}<br><hr>";
            }
        }

        public function __construct($config = array())
        {
            parent::__construct($config);

            //     // Set the default sorting order and column
            //     $this->setState('list.ordering', 'id');
            //     $this->setState('list.direction', 'ASC');
        }

        public function getListQuery1($h)
        {

            // Get the database object
            $db = $this->getDbo();
            $query = $db->getQuery(true);

            // Select all fields from your table
            // $query->select('*')
            //     ->from($db->quoteName('csv'));
            $query = 'select * from #__regn_hist where belop=' . $h . ' limit 10;';

            $db->setQuery((string) $query);
            $message1 = $db->loadObjectList();
            //  echo $message1[0]['Dato'];
            // if ($message1) {
            //     foreach ($message1 as $message) {
            //         echo $message->Dato. '<br>';}}
            // if ($message1)
            // $debet = $message1->debet;
            // else
            //     $debet = "ukjent";
            //echo $query.'<br>';

            return $message1;
        }

        public function kontoer()
        {
            $database = $this->get_database();
            $db = Factory::getDBO();
            $query = $db->getQuery(true);
            //       $query = 'select * from "'.database.'"#__regn_kto where Ktonr=' . $_GET["ktonr"] . ' order by Ktonr';
            $query = 'select * from "' . $database . '"#__regn_kto  order by Ktonr';
            $db->setQuery((string) $query);
            try {
                $res = $db->loadObjectList();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }

        public function saldoliste()
        {
            $database = $this->get_database();
            $db = Factory::getDBO();

            $query = $db->getQuery(true);
            $query = 'select ar,periode,kto,belop,navn from ' . $database . '#__regn_saldo a '
                . ' INNER join ' . $database . '#__regn_regnskapsar b '
                . ' INNER JOIN ' . $database . '#__regn_kto c  '
                . ' INNER JOIN  ' . $database . '#__regn_perioder d '
                . ' ON a.periode=d.nr and  a.ar=b.regnskapsar AND   a.kto =c.Ktonr '
                . ' ORDER BY b.regnskapsar,c.Ktonr,d.nr ;';

            $db->setQuery((string) $query);
            try {
                return $db->loadObjectList();
            } catch (Exception $e) {
                echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
            }
        }

        public function arliste()
        {
            $db = Factory::getDBO();
            $database = $this->get_database();
            $query = $db->getQuery(true);
            $query = 'select * from "' . $database . '" #__regn_saldo WHERE ar=' . $ar . ' AND kto=' . $kto . ' ORDER BY periode;';
            $message = $db->loadObjectlist();
            try {
                return $db->loadObjectList();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
        }
    }

    ?>

  </html>
  <script>
      function submitForm(v) {
          if (v == 2) {
              window.location.href = "?hent=false";
              console.log("ERedirecting to hent=false");
          }
          console.log("Button clicked: " + v);

          document.getElementById('myForm').submit();

      }
  </script>