<?php
defined('_JEXEC') or die;


// namespace Joomla\Component\Regn\Components\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;



class RegnControllerKlienter extends BaseController
{

    function get_database()
    {
        $db = Factory::getDbo();
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if ($database) {
            if (($database[0] == "X") || ($database[0] == "$"))
                $database = substr($database, 1);
            $database = $database . '.';
        }
        return $database;
    }

    function oppdat_ktomal()
    {
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $klasse = $input->getString('klasse', '');
        $funksjon = $input->getString('funksjon', '');
        $sql = 'select * from ' . $database . '.qo7sn_regn_ktomal where';
        if ($funksjon == "Valgte") $sql .= ' chk="1"';
        elseif ($funksjon == "Nye poster") $sql .= ' chk="$" ';

        if ($klasse != "Alle")
            $sql .= ' and ';

        $klasse = trim($klasse);

        if ($klasse === "Balanse") {
            $sql .= 'ktype = "ktonr < 4000';
        } elseif ($klasse == "Resultat") {
            $sql .= 'ktype = " ktonr >= 4000';
        } elseif ($klasse != "Alle")
            $sql .= $klasse;
        $sql .= ';';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadObjectList();
            echo  json_encode($ref);
            JFactory::getApplication()->close();
            // return json_encode($ref);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }



        // $sql = $db->getQuery(true);
        // $sql = 'select Ref from ' . $database . '.qo7sn_regn_trans order by Ref desc limit 1;';
        // $db->setQuery((string) $sql);
        // try {
        //     $ref = $db->loadResult();
        // } catch (Exception $e) {
        //     echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        // }
    }


    function postnummer()
    {
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $postnr = $input->getString('postnr', '');
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_postnummer where postnummer="' . $postnr . '";';
        $db->setQuery((string) $sql);
        try {
            $sv = $db->loadObject();
            if ($sv)
                echo $sv->poststed;
            else
                echo 'ukjent';
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error postnmmer: ' . $e->getMessage() . '<br>';
        }
    }

    public function bruker()
    {
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $bruker = $input->getString('bruker', '');
        $sql = $db->getQuery(true);
        $sql = 'select * from klienter where brukernavn="' . $bruker . '";';
        $db->setQuery($sql);
        $svar = '';
        $result = $db->loadObject();
        if ($result)
            $svar = 'gammel';
        else
            $svar = 'ny';
        echo $svar;
        JFactory::getApplication()->close();
    }

    public function reg()
    {
        //    echo 'f_reg subcontroller klienter     ';
        //           JFactory::getApplication()->close();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $bruker = $input->getString('bruker', '');
        $passw = $input->getString('passwd', '');
        //      echo '  bruker: ' . $bruker;
        //      echo '  passw: ' . $passw;

        $sql = "select count(*) as cnt from klienter where brukernavn='" . $bruker . "' and passord='" . $passw . "'";
        $db->setQuery($sql);
        try {
            $result = $db->loadObject();
            // echo json_encode($result);
            // echo 'Row inserted successfully!';
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }

        if ($result->cnt > 0) {
            echo 'Bruker finnes allerede';
            JFactory::getApplication()->close();
            // User exists, redirect to the main page
            // return new JsonResponse(['status' => 'success', 'message' => 'User exists, redirecting...']);
            // // $app = Factory::getApplication();
            // $app->redirect('index.php?option=com_klient&view=klienter&layout=default');
            // $app->close();
        }
        // User does not exist, create a new user
        $model = $this->getModel('klienter');

        // Fetch the record
        // $klientliste = $model->klientliste();
        // if (!$klientliste) {
        //     $lastEl = 1;
        // } else {
        //     $feil = false;
        //     $lastElement = end($klientliste);
        //     // $lastEl = (string) $lastElement->ID + 1;
        // }

        // Fetch the record
        $klientliste = $model->klientliste();
        if ($klientliste) {
            //  $feil = false;
            $siste_klient = end($klientliste);
            //   $lastEl = (string) $lastElement->ID + 1;

            // $array = ["idref" => "reg100001", "ID" => 1, "firma" => "test", "brukernavn" => "test", "telefon" => "123456780", "epost" => "test@test.com", "passord" => "test"];

            $siste_klient->brukernavn = $bruker;
            $siste_klient->passord = $passw;
            $ny_klient = $model->opprett_klient($siste_klient);

            //    $sv=   json_encode($ny_klient->idref)    ;
            $sv = $ny_klient->idref;
            echo $sv;
            JFactory::getApplication()->close();
        }

        // Insert  ny klient into the database
        // $sql = 'INSERT INTO klienter (brukernavn, passord) VALUES (' . $bruker . ', ' . $passw . ');';
        // //    echo 'sql: ' . $sql . '<br>';
        // $db->setQuery($sql);
        // try {
        //     $result = $db->execute();
        //     echo 'kode: ' . $array['idref'];
        //     JFactory::getApplication()->close();
        //     // echo json_encode($result);
        //     // echo 'Row inserted successfully!';
        // } catch (Exception $e) {
        //     echo 'Error inserting row: ' . $e->getMessage();
        // }
        // JFactory::getApplication()->close();
    }

    public function egenkap()
    {

        $model = $this->getModel('klienter');

        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if (($database[0] == "X") || ($database[0] == "$"))
            $database = substr($database, 1);

        // $database = $model->hent_database($value);
        // if ($database[0] == "X")
        //     $value = substr($database, 1);
        // else
        //     $value = $database;
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $kto = $input->getString('id', '');
        $belop = $input->getString('saldo', '');
        $regnskapsar = $input->getString('regnskapsar', '');
        $dato = $regnskapsar . '-01-01';

        // Finne ref-nummer fra transaksjonstegisteret:

        $sql = $db->getQuery(true);
        $sql = 'select Ref from ' . $database . '.qo7sn_regn_trans order by Ref desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        // Oppdatere ktosaldo:

        $sql = $db->getQuery(true);
        $sql = 'select belop,debet,kredit from ' . $database . '.qo7sn_regn_trans where debet=' . $kto . ' or kredit=' . $kto . ';';
        $db->setQuery((string) $sql);
        try {
            $result = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        if ($result) {
            $sql = $db->getQuery(true);
            if ($belop > 0)
                $sql = 'update ' . $database . '.qo7sn_regn_trans  set  belop=' . abs($belop) . ' where debet=' . $kto . ';';
            else
                $sql = 'update ' . $database . '.qo7sn_regn_trans  set  belop=' . abs($belop) . ' where kredit=' . $kto . ';';

            $db->setQuery((string) $sql);
            try {
                $belop = $db->loadResult();
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        } else {
            $ref++;
            $sql = $db->getQuery(true);
            $belop = str_replace(",", ".", $belop);
            if ($belop > 0)
                $sql = 'insert into ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop,Tekst,bilag) values ('
                    . $ref . ',0,0,"' . $dato . '",' . $kto . ',0,' . abs((float) $belop) . ',"Balansesaldo 2025",0);';
            else
                $sql = 'insert into  ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop,Tekst,bilag) values ('
                    . $ref . ',0,0,"' . $dato . '",0,' . $kto . ',' . abs((float) $belop) . ',"Balansesaldo 2025,0);';
            $db->setQuery((string) $sql);
            try {
                $db->execute(true);
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        }

        // Oppdatere egenkapitalsaldo:


        $sql = $db->getQuery(true);
        $sql = 'SELECT sum(belop) FROM  ' . $database . '.qo7sn_regn_trans WHERE Buntnr=0  AND debet>0 AND debet!=9000;';
        $db->setQuery((string) $sql);
        try {
            $sumdebet = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'SELECT sum(belop) FROM  ' . $database . '.qo7sn_regn_trans WHERE Buntnr=0 AND kredit>0 AND kredit!=9000;';
        $db->setQuery((string) $sql);
        try {
            $sumkredit = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        $egenkap = $sumkredit - $sumdebet;

        $sql = $db->getQuery(true);
        $sql = ' select * FROM  ' . $database . '.qo7sn_regn_trans WHERE Buntnr=0 AND kredit=9000';
        $db->setQuery((string) $sql);
        try {
            $res = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        if (!$res) {
            $sql = $db->getQuery(true);
            if ($egenkap > 0)
                $sql = ' insert into ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop) values (' . ++$ref . ',0,0,"' . $dato . '",9000,0,' . abs($egenkap) . ');';
            else
                $sql = ' insert into ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop) values (' . ++$ref . ',0,0,"' . $dato . '",0,9000,' . abs($egenkap) . ');';
            $db->setQuery((string) $sql);
            try {
                $res = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        } else {
            $sql = $db->getQuery(true);
            if ($egenkap > 0)
                $sql = 'update ' . $database . '.qo7sn_regn_trans set belop=' . abs($egenkap) . ' WHERE Buntnr=0 AND debet=9000';
            else
                $sql = 'update ' . $database . '.qo7sn_regn_trans set belop=' . abs($egenkap) . ' WHERE Buntnr=0 AND kredit=9000';
            $db->setQuery((string) $sql);
            try {
                $sumkredit = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        }
        echo (int) $egenkap;
        JFactory::getApplication()->close();
    }

    function lag_balansesaldo($ar)
    {
        $database = $this->get_database();
        $model = new getModel('klienter');
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'SELECT sum(belop) FROM  ' . $database . '.qo7sn_regn_trans WHERE Buntnr=0 AND debet<9000 AND kredit<9000;';
        $db->setQuery((string) $sql);
        try {
            $egenkap = $db->loadResult();
            $egenkap = -$egenkap;
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'select belop from ' . $database . '.qo7sn_regn_trans where debet=9000 or kredit=9000';
        $db->setQuery((string) $sql);
        try {
            $result = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
        if ($result) {
            $sql = $db->getQuery(true);
            if ($egenkap > 0)
                $sql = 'update ' . $database . '.qo7sn_regn_trans  set belop=' . abs($egenkap) . ' where debet=9000;';
            else
                $sql = 'update ' . $database . '.qo7sn_regn_trans  set belop=' . abs($egenkap) . ' where kredit=9000;';

            $db->setQuery((string) $sql);
            try {
                $svar = $db->execute(true);
                echo 'update egenkap';
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        } else {
            $ref++;
            $sql = $db->getQuery(true);
            if ($egenkap > 0)
                $sql = 'insert into ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop) values (' . $ref . ',0,0,"' . $dato . '",9000,0,' . abs($egenkap) . ');';
            else
                $sql = 'insert into  ' . $database . '.qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop) values (' . $ref . ',0,0,"' . $dato . '",0,9000,' . abs($egenkap) . ');';
            $db->setQuery((string) $sql);
            try {
                $svar = $db->execute(true);
                echo 'insert egenkap';
            } catch (Exception $e) {
                echo 'Error fetching database: ' . $e->getMessage() . '<br>';
            }
        }
        echo 'ferdig';
    }


    function oppd()
    {

        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        // $chk = $input->get('chk', 0);
        // $kto = $input->get('kto', 0);
        // $kto1 = $input->get('kto1', 0);
        // $saldo = $input->get('saldo', 0);
        // $navn = $input->get('navn', 0);
        // $klasse = $input->get('klasse', 0);

        $chk = $input->get('chk', 0);
        $k1 = $input->get('k1', 0);
        $kto = $input->get('k1', 0);
        $k2 = $input->get('k2', 0);
        $k3 = $input->get('k3', 0);
        $saldo = $input->get('saldo', 0);
        $k4 = $input->get('k4', 0);
        $k5 = $input->get('k5', 0);

        $word = [];


        if ($chk == 'on')
            $chk = 1;
        else
            $chk = 0;
        $word[] = $chk;

        for ($i = 1; $i < 6; $i++)
            $word[] = $input->get("k" . $i, 0);



        // leser feltnavn:  det første fletnavn er chk,ktonr,saldo
        // $db = Factory::getDBO();
        // $datab = $str = rtrim($database, ".");
        // $query = $db->getQuery(true);
        // $query = 'select * from ' . $database . 'qo7sn_regn_ktomal limit 1';
        // $db->setQuery((string) $query);
        // $ret = $db->loadObject();
        // $fields = implode(';', array_keys(get_object_vars($ret)));
        // $felts = explode(";", $fields);
        // if (count($felts) > 5)
        //  //   $select = $words[5];

        // if ($chk == 'on')
        //     $chk = 1;
        // else
        //     $chk = 0;

        // $word = [];
        // if (count($felts) > 5)
        //     for ($i = 3; $i < count($felts); $i++)
        //         $word[] = $input->get($felts[$i], 0);

        $sql = $db->getQuery(true);
        $sql = 'SHOW COLUMNS FROM ' . $database . 'qo7sn_regn_ktomal;';
        $db->setQuery((string) $sql);
        $results = $db->loadAssocList();
        if ($results) {
            $felts = [];
            foreach ($results as $result)
                $felts[] = $result["Field"];
            //       $kto1 = substr($kto, 0, 4);
            $sql = 'update ' . $database . 'qo7sn_regn_ktomal set ';
            $sql .= 'chk=' . $chk . ',  kto="' . $kto . '", saldo="' . $k2 . '"';
            for ($i = 4; $i < count($felts); $i++)
                // if ($i == 0)
                //     $sql .= $felts[$i] . ' = "' . $word[$i] . '"';
                // else
                $sql .= ', ' . $felts[$i] . ' = "' . $word[$i - 1] . '"';


            $sql .= ' where ' . $felts[2] . ' = "' . $word[1] . '";';
            $db->setQuery((string) $sql);
            $db->execute();
        }
        echo 'Opdatert konto: '; // . $kto . ' med saldo: ' . $saldo;
        JFactory::getApplication()->close();
    }

    function xchk1A($user)
    {
        echo 'xchk controller';
    }


    function achk()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_ktomal set chk=' . $chk . ';';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
            echo $chk;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function check_achk()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        $sql = $db->getQuery(true);
        $sql = 'SELECT IF(COUNT(*) = SUM(chk = 1), 1, 0) AS result FROM ' . $database . 'qo7sn_regn_ktomal;';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadResult();
            echo $ret;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }
    function lag_konti()
    {
        $database = $this->get_database();
        $model = $this->getModel('klienter');

        // sletter gamle kto backup
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = ' DROP TABLE IF EXISTS ' . $database . 'qo7sn_regn_kto_bk';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        // lager kopi av kto til kto_bk
        $sql = $db->getQuery(true);
        $sql = 'CREATE table  ' . $database . 'qo7sn_regn_kto_bk AS SELECT * FROM  ' .  $database . 'qo7sn_regn_kto;';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }


        //slett ktoregisteret
        // tøm ktoregisteret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = ' DROP TABLE  ' . $database . 'qo7sn_regn_kto';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }


        // lopier fra ktoplan
        // tøm ktoregisteret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'CREATE TABLE  ' . $database . 'qo7sn_regn_kto LIKE  ' . $database . 'qo7sn_regn_kontoplan';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
        $sql = $db->getQuery(true);
        $sql = 'INSERT INTO  ' . $database . 'qo7sn_regn_kto  SELECT * FROM  ' . $database . 'qo7sn_regn_kontoplan';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }


        // // tøm ktoregisteret
        // $db = Factory::getDbo();
        // $sql = $db->getQuery(true);
        // $sql = ' TRUNCATE TABLE  ' . $database . 'qo7sn_regn_kto';
        // $db->setQuery((string) $sql);
        // try {
        //     $res = $db->execute(true);
        // } catch (Exception $e) {
        //     echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        // }

        // // liste av kontomal
        // $sql = $db->getQuery(true);
        // $sql = 'select * from ' . $database . 'qo7sn_regn_ktomal;';
        // $db->setQuery((string) $sql);
        // try {
        //     $kontomal = $db->loadObjectList();
        // } catch (Exception $e) {
        //     echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        // };

        // foreach ($kontomal as $ktom)
        //     if ($ktom->chk) {
        //         $sql = $db->getQuery(true);
        //         if (!$ktom->saldo) $ktom->saldo = 0;
        //         $sql = 'insert into ' . $database . 'qo7sn_regn_kto set konfig="' . $ktom->konfig . '",  saldo =' . $ktom->saldo . ',  Ktonr ="'
        //             . $ktom->Konto . '" ,  Navn ="' . $ktom->Kontonavn . '", Kontotype ="' . $ktom->Kontotype . '";';
        //         $db->setQuery((string) $sql);
        //         try {
        //             $kontomal = $db->execute(true);
        //         } catch (Exception $e) {
        //             echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        //         };
        //     }

        // $firma = $model->hent_firma();
        // $firma["kontoplan"] = $firma["kontomal"];
        // $model->oppdater_firma($firma);
    }

    function oppdater_ktomal()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        $kto = $input->get('kto', 0);
        $ktoid = $input->get('ktoid', 0);
        $navn = $input->get('navn', 0);
        $ktotype = $input->get('ktotype', 0);
        $config = $input->get('config', 0);
        $br = $input->get('br', 0);
        $saldo = $input->get('saldo', 0);
        $sql = $db->getQuery(true);
        $sql = 'update  ' . $database . 'qo7sn_regn_ktomal set '
            . ' ktoid="' . $ktoid . '",'
            . ' chk="' . $chk . '",'
            . ' kto="' . $kto . '",'
            . ' ktoid="' . $ktoid . '",'
            . ' br="' . $br . '",'
            . ' navn="' . $navn . '",'
            . ' ktotype="' . $ktotype . '",'
            . ' config="' . $config . '",'
            . ' saldo="' . $saldo . '"'
            . ' where ktoid="' . $ktoid . '";';
        $db->setQuery((string) $sql);
        // echo 'sql: ' . $sql . '<br>';

        try {
            $res = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function velg_ktotype()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $ktonr = $input->get('ktonr', 0);
        $navn = $input->get('navn', 0);
        $type = $input->get('type', 0);
        $resbal = $input->get('resbal', 0);
        $rap1 = $input->get('rap1', 0);
        $rap2 = $input->get('rap2', 0);
        $rap3 = $input->get('rap3', 0);
        $sql = $db->getQuery(true);
        $sql = 'update  ' . $database . 'qo7sn_regn_kto set '
            . ' ktonr="' . $ktonr . '",'
            . ' navn="' . $navn . '",'
            . ' type="' . $type . '",'
            . ' resbal="' . $resbal . '",';
        if ($rap1 != "valg")
            $sql .= ' rapport1="' . $rap1 . '",';
        if ($rap2 != "valg")
            $sql .= ' rapport2="' . $rap2 . '",';
        if ($rap3 != "valg")
            $sql .= ' rapport3="' . $rap3 . '"';
        if (substr($sql, -1) == ",")
            $sql = substr($sql, 0, -1);
        $sql .= ' where ktonr="' . $ktonr . '";';
        $db->setQuery((string) $sql);
        // echo 'sql: ' . $sql . '<br>';

        try {
            $res = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }


    function achk1()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_ktomal set chk=' . $chk . ';';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
            echo $ret;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }


    function maloppdat()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $regnmalmaster = $input->get('regnmal', 0);
        $ktomalmaster = $input->get('ktomal', 0);
        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_regn_klienter set regnmalmaster=' . $regnmalmaster . ',ktomalmaster=' . $ktomalmaster . ';';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
            echo $ret;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }


    function slettoo($id)
    {
        echo 'slettklient ' . $id;
    }

    function slettk($id)
    {
        echo 'test';
    }
    function slett_klient()
    {
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $id = $input->get('id', 0);

        // $id = Factory::getApplication()->id;
        $sql = $db->getQuery(true);
        $sql = 'drop database ' . $id;
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_users set authProvider="" where authProvider="' . $id . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'delete from  qo7sn_regn_klienter where folder_name="' . $id . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function genkto()
    {
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $ktonr = $input->get('ktonr', 0);
        $ktonavn = $input->get('ktonavn', 0);
        $ktotype = $input->get('ktotype', 0);
        $ktoklasse = $input->get('ktoklasse', 0);
        $saldo = $input->get('saldo', 0);
        $felt = [];
        $felt["ktonr"] = $ktonr;
        $felt["ktonavn"] = $ktonavn;
        $felt["ktotype"] = $ktotype;
        $felt["ktoklasse"] = $ktoklasse;
        $felt["saldo"] = $saldo;
        $ret = json_encode($felt);
    }

    function chk()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        $ktonr = $input->get('ktonr', 0);
        $navn = $input->get('navn', 0);
        $ktotype = $input->get('ktotype', 0);
        $saldo = $input->get('saldo', 0);
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_ktomal  set chk=' . $chk . ', ktonavn="' . $navn . '", ktotype="' . $ktotype . '"';
        if ($saldo != "")
            $sql .= ', saldo=' . $saldo;
        $sql .= ' where ktonr="' . $ktonr . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }
}
