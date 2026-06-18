<?php

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
//global $db;$db = Factory::getDbo();

// use Joomla\CMS\Factory;
// use Joomla\CMS\MVC\Controller\BaseController;
// use Joomla\CMS\Response\JsonResponse;


global $model;




class RegnModelAbc extends ListModel
{

    function lag_kontoplan($poster)
    {
        $database = $this->get_database();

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
        // $db->setQuery((string) $sql);
        // $result = $db->loadResult();
        // if ($result == 0) {
        //     $sql = 'ALTER TABLE  ' . $database . 'qo7sn_regn_kontoplan ADD COLUMN kontoklasse VARCHAR(80),  ADD COLUMN saldo VARCHAR(80),  ADD COLUMN saldoar  VARCHAR(40);';
        //     $db->setQuery((string) $sql);
        //     $db->execute();
        // }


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
        $sql = 'select b.Navn, a.* from ' . $database . 'qo7sn_regn_kontoplan a inner join' . $database . 'qo7sn_regn_kontoplan b on a.kto=b.Ktonr order by  by a.Ktonr;';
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


        if ($ant_hist > 0 || $ant_saldo > 0 || $ant_trans > 0)
            return "eksisterer " . $ant_hist . ' , ' . $ant_saldo . ' , ' . $ant_trans;
        else
            return "ikke_eksisterer ";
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
        $user = Factory::getUser();
        $user->authProvider;
        $database = $user->authProvider;
        while ($database[0] != "r")
            $database = substr($database, 1);
        $database = $database . '.';

        //  $model->oppdater_user($user);
        return $database;
    }

    function regnskapsar()
    {

        $user = JFactory::getUser();
        $username = $user->username;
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

    function klienterA()
    {

        $user = JFactory::getUser();
        $username = $user->username;
        $database = $this->get_database();
        // finn buntnr som er brukt i hostorikken  for balansaldo for regnskapsåret

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error fetching regnskapsar: ' . $e->getMessage() . '<br>';
        }
    }

    function hent_saldo($ar)
    {
        // henter inn saldoliste fra historikken og legger det i trans med buntnr 0 og bilagsart 0 og dat 2025-01-01

        $database = $this->get_database();
        $db = Factory::getDbo();
        // $sql = $db->getQuery(true);
        // $sql = 'select count(*) from ' . $database . 'qo7sn_regn_trans where bilagsart=0 and Dato="' . $ar . '-01-01" ;';
        // $db->setQuery((string) $sql);
        // try {
        //     $cnt = $db->loadAssoc();
        // } catch (Exception $e) {
        //     echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        // }
        // if ($cnt["count(*)"] > 0)
        //     return; // det er allerede saldoposter for dette regnskapsåret

        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_trans where bilagsart=0 and Dato="' . $ar . '-01-01" ;';
        $db->setQuery((string) $sql);
        try {
            $hitrans = $db->loadAssoclist();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        if (count($hitrans) > 0)
            return; // det er allerede saldoposter for dette regnskapsåret
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_hist where bilagsart=0 and Dato="' . $ar . '-01-01" ;';
        $db->setQuery((string) $sql);
        try {
            $histtranser = $db->loadAssoclist();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        };

        // Fjerner tidliger saldoposter i trans 



        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'delete from ' . $database . 'qo7sn_regn_trans where bilagsart=0 and Buntnr=0 and Dato="' . $ar . '-01-01" ;';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        // henter ref fra trans


        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select Ref from ' . $database . 'qo7sn_regn_hist order by Ref desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadResult();
            if (!$ref)
                $ref = 0;
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }


        //Oppdaterer trans med balanseposter fra regnskapsåret

        foreach ($histtranser as $hist) {

            $sql = $db->getQuery(true);
            $sql = 'insert into ' . $database . 'qo7sn_regn_trans (Ref,Buntnr,bilag,bilagsart,Dato,debet,kredit,belop,tekst) value '
                . '(' . $ref++ . ',0,' . $hist["Bilag"] . ',0,"' . $ar . '-01-01","' . $hist["debet"] . '","' . $hist["kredit"] . '","' . $hist["belop"] . '","' . $hist["Tekst"] . '");';
            $db->setQuery((string) $sql);
            try {
                $histrestranser = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching saldop fra hist: ' . $e->getMessage() . '<br>';
            }
        }
    }
    function kopier_kto()  // oppretter ny bk foro fra kontoplan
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

        // $query = $db->getQuery(true);
        // $query = 'DROP TABLE IF EXISTS  ' . $database . 'qo7sn_regn_kto;';
        // $db->setQuery((string) $query);
        // $res = $db->execute();

        // $query = $db->getQuery(true);
        // $query = 'CREATE TABLE ' . $database . 'qo7sn_regn_kto AS SELECT * FROM ' . $database . 'qo7sn_regn_kontoplan;';
        // $db->setQuery((string) $query);
        // $res = $db->execute();
    }

    function lag_ny_kto($poster)
    { //lag ny kto fra ktomal
        $database = $this->get_database();
        $db = Factory::getDBO();



        $query = $db->getQuery(true);
        $query = 'TRUNCATE TABLE ' . $database . 'qo7sn_regn_kto;';
        $db->setQuery((string) $query);
        $res = $db->execute();

        // sjekk om kontotyper er definert i kto:
        $query = $db->getQuery(true);
        //$query = 'SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME ="' . $database . 'qo7sn_regn_kto"  AND COLUMN_NAME = kontotype  AND TABLE_SCHEMA = DATABASE();';
        $query = 'SHOW COLUMNS FROM  ' . $database . 'qo7sn_regn_kto  LIKE "kontotype";';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching saldop fra hist: ' . $e->getMessage() . '<br>';
        }

        if (!$res) {  // hvis ikke, definer nytt felt i kto 'kontotype'
            $query = 'ALTER TABLE ' . $database . 'qo7sn_regn_kto ADD kontotype varchar(60);';
            $db->setQuery((string) $query);
            $res = $db->execute();
        }



        foreach ($poster as $post) {
            if ($post->kto >= 3000) $RB = "R";
            else $RB = "B";
            $query = $db->getQuery(true);
            $last = end($post);
            $query = 'insert into ' . $database . 'qo7sn_regn_kto (Ktonr,Navn,ResBal,kontotype) value  ("' . $post->kto . '","' . $post->Kontonavn . '","' . $RB . '","' . $last . '");';
            $db->setQuery((string) $query);
            $res = $db->execute();
        }
    }

    function oppdater_saldo($ar)  // oppdaterer trans med ny saldoliste  fra kontomal foor valgt år. Sletter saldoliste i hist og trans
    {
        $user = JFactory::getUser();
        $model = new RegnModelKlienter;
        $database = $model->get_database();
        $buntnr = 0;
        $bilag = 0;

        // // finn buntnr og bilagsnr som er brukt i historikken tidligere for balansaldo for regnskapsåret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select Buntnr  from ' . $database . 'qo7sn_regn_hist where bilagsart!=0 or Dato="' . $ar . '-01-01" order by buntnr desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $buntnr = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }
        if (!$buntnr)
            $buntnr = 1;
        else
            $buntnr++;
        // Finne ref nr enten fra transaksjonsregisteret eller historikken

        // $db = Factory::getDbo();
        // $sql = $db->getQuery(true);
        // $sql = 'select Ref from ' . $database . 'qo7sn_regn_trans order by Ref desc limit 1;';
        // $db->setQuery((string) $sql);
        // try {
        //     $reftrans = $db->loadResult();
        // } catch (Exception $e) {
        //     echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        // }
        // if (!$reftrans)
        //     $reftrans = 0;

        // // Finne ref nr enten fra transaksjonsregisteret eller historikken

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);

        $sql = 'select Ref from ' . $database . 'qo7sn_regn_hist  WHERE ((bilagsart!=0) AND ( Dato="' . $ar . '-01-01")) order by Ref desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        if (!$ref)
            $ref = 0;
        else
            $ref++;

        // slett gamle balanseposter i historikken for regnskapsaret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'delete from ' . $database . 'qo7sn_regn_hist where  bilagsart=0 and Dato="' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        // slett gamle balanseposter i trans for regnskapsaret
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'delete from ' . $database . 'qo7sn_regn_trans where  bilagsart=0 and Dato="' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        // // // Hente alle transaksjoner:
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_trans where Buntnr=0 and bilagsart=0 and Dato="' . $ar . '-01-01"  order by Ref;';
        $db->setQuery((string) $sql);
        try {
            $transer = $db->loadAssoclist();
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }

        // //Sette inn verdier for balansesaldi på samme buntnr i historikken
        $bilag = 0;
        // foreach ($transer as $trans) {
        //     $db = Factory::getDbo();
        //     $sql = $db->getQuery(true);
        //     $sql = 'insert into  ' . $database . 'qo7sn_regn_hist (Ref,bilag,Bilagsart,Buntnr, Dato,debet,kredit,belop,Tekst,currency,kontoinfo,Regdato) value '
        //         . '(' . $ref . ',' . $bilag . ',0,' . $buntnr . ',"' . $ar . '-01-01",' . $trans["debet"] . ',' . $trans["kredit"] . ','
        //         . $trans["belop"] . ',"Balansesaldo ' . $ar . '","NOK","",NOW());';
        //     $db->setQuery((string) $sql);
        //     try {
        //         $res = $db->execute();
        //     } catch (Exception $e) {
        //         echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        //     }

        //     // $sql = $db->getQuery(true);
        //     // $sql = 'delete from ' . $database . 'qo7sn_regn_trans where Ref=' . $trans["Ref"] . ';';
        //     // $db->setQuery((string) $sql);
        //     // try {
        //     //     $res = $db->execute();
        //     // } catch (Exception $e) {
        //     //     echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        //     // }
        //     $ref++;
        // }

        //Sletter gamle saldoposter i saldo registeret, på periode 0 og år xx
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'delete from ' . $database . 'qo7sn_regn_saldo where ar=year("' . $ar . '")  and periode=0';
        $db->setQuery((string) $sql);
        try {
            $count = $db->execute();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }

        // Legger inn nye saldoposter i saldo registeret, på periode 0 og år xx
        // foreach ($transer as $trans) {

        //     if ($trans["debet"] != 0) {
        //         $sql = $db->getQuery(true);
        //         // $sql = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,resbal,saldo) value '
        //         //     . '(' . $ar . ',0,' . $trans["debet"] . ',' . $trans["belop"] . ');';
        //         $sql = 'INSERT INTO ' . $database . 'qo7sn_regn_saldo  (ar,periode,kto,belop,resbal,saldo)'
        //             . 'VALUES (' . $ar . ',0,' . $trans["debet"] . ',0,'
        //             . ' (SELECT resbal FROM ' . $database . 'qo7sn_regn_kto WHERE Ktonr = ' . $trans["debet"] . '), ' . $trans["belop"] . ' );'; //         (SELECT saldo FROM ' . $database . 'qo7sn_regn_kto WHERE Ktonr = ' . $trans["debet"] . '));';
        //         $db->setQuery((string) $sql);
        //         try {
        //             $res = $db->execute();
        //         } catch (Exception $e) {
        //             echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        //         }
        //     }
        //     if ($trans["kredit"] != 0) {
        //         $sql = $db->getQuery(true);
        //         // $sql = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,resbal) value '
        //         //     . '(' . $ar . ',0,' . $trans["kredit"] . ',' . -$trans["belop"] . ');';
        //         $sql = 'INSERT INTO ' . $database . 'qo7sn_regn_saldo  (ar,periode,kto,belop,resbal,saldo)'
        //             . 'VALUES (' . $ar . ',0,' . $trans["kredit"] . ',0, (SELECT resbal FROM ' . $database . 'qo7sn_regn_kto WHERE Ktonr = ' . $trans["kredit"] . '),' . -$trans["belop"] . ');';
        //         $db->setQuery((string) $sql);
        //         try {
        //             $res = $db->execute();
        //         } catch (Exception $e) {
        //             echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        //         }
        //     }
        // }

        // // //Sletter bunten i transaksjonsregisteret
        // $db = Factory::getDbo();
        // $sql = $db->getQuery(true);
        // $sql = 'delete from ' . $database . 'qo7sn_regn_trans where Bilagsart=0  and Buntnr=0 and Dato="' . $ar . '-01-01"';
        // $db->setQuery((string) $sql);
        // try {
        //     $res = $db->execute();
        // } catch (Exception $e) {
        //     echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        // }


        $poster = $this->hent_poster('ktomal', 'Alle', 'Valgte');
        $sum = 0;
        $egenkap = "9000";
        foreach ($poster as $post)
            if ($post->saldo) {
                $sum = $sum + $post->saldo;
                $query = $db->getQuery(true);
                if ($post->saldo > 0)
                    $query = 'insert into ' . $database . 'qo7sn_regn_trans (Ref, Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato) '
                        . ' value(' . $ref++ . ',' . $buntnr++ . ',0,"Januar",' . $bilag++ . ',"' . $ar . '-01-01",' . $post->kto . ',null,' . abs($post->saldo) . ',"Saldo","",NOW());';
                else
                    $query = 'insert into ' . $database . 'qo7sn_regn_trans (Ref, Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato) '
                        . ' value(' . $ref++ . ',' . $buntnr++ . ',0,"Januar",' . $bilag++ . ',"' . $ar . '-01-01",null,' . $post->kto . ',' . abs($post->saldo) . ',"Saldo","",NOW());';
                $db->setQuery((string) $query);
                try {
                    $res = $db->execute(true);
                } catch (Exception $e) {
                    echo 'Error oppdat saldo: ' . $e->getMessage() . '<br>';
                }
            }
        if ($sum != 0) {
            $sum = -$sum;
            if ($post->saldo > 0)
                $query = 'insert into ' . $database . 'qo7sn_regn_trans (Ref, Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato) '
                    . ' value(' . $ref++ . ',' . $buntnr++ . ',0,"Januar",' . $bilag++ . ',"' . $ar . '-01-01",' . $egenkap . ',null,' . abs($sum) . ',"Saldo","",NOW());';
            else
                $query = 'insert into ' . $database . 'qo7sn_regn_trans (Ref, Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato) '
                    . ' value(' . $ref++ . ',' . $buntnr++ . ',0,"Januar",' . $bilag++ . ',"' . $ar . '-01-01",null,' . $egenkap . ',' . abs($sum) . ',"Saldo","",NOW());';
            $db->setQuery((string) $query);
            try {
                $res = $db->execute(true);
                //  return 'Saldo oppdatert';
                // if (!$debet)
                //     $debet = 0;
                // $debet = floatval($debet . '.0');
            } catch (Exception $e) {
                echo 'Error fOpdpater saldo egenkap: ' . $e->getMessage() . '<br>';
            }
        }
    }

    function hent_transer($kto)
    {
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if (($database[0] == "X") || ($database[0] == "$"))
            $database = substr($database, 1) . '.';

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select belop from ' . $database . 'qo7sn_regn_trans where debet = ' . $db->quote($kto) . ';';
        $db->setQuery((string) $sql);
        try {
            $debet = $db->loadResult();
            if (!$debet)
                $debet = 0;
            //   $debet = floatval($debet.'.0');
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }
        $sql = $db->getQuery(true);
        $sql = 'select belop from ' . $database . 'qo7sn_regn_trans where kredit = ' . $db->quote($kto) . ';';
        $db->setQuery((string) $sql);
        try {
            $kredit = $db->loadResult();
            if (!$kredit)
                $kredit = 0;
            //    $kredit = floatval($kredit.'.0');
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }
        $svar = $debet - $kredit;
        return $svar;
    }

    function oppdater_klient($res)
    {
        if (!$res)
            return; // Check if the array is empty or not set

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'UPDATE qo7sn_regn_klienter SET ';
        $fields = array();

        foreach ($res as $key => $value) {
            $fields[] = $db->quoteName($key) . ' = ' . $db->quote($value);
        }

        $sql .= implode(', ', $fields);
        $sql .= ' WHERE folder_name = ' . $db->quote($res['folder_name']) . ';';

        $db->setQuery((string) $sql);
        try {
            $db->execute();
            return 'Bruker oppdatert';
        } catch (Exception $e) {
            echo 'Error updating row: ' . $e->getMessage() . '<br>';
        }
    }

    function postnummer($postnr)
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from postnr;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadAssoc;
        } catch (Exception $e) {
            echo 'Error postnmmer: ' . $e->getMessage() . '<br>';
        }
    }

    function periode($periodenr)
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . '.qo7sn_regn_perioder where nr=' . $periodenr;
        $db->setQuery((string) $sql);
        try {
            return $db->loadAssoc;
        } catch (Exception $e) {
            echo 'Error periodenr: ' . $e->getMessage() . '<br>';
        }
    }

    // function lagre_klient($res);
    // {
    //     if (!$res)
    //         return; // Check if the array is empty or not set
    //     $a = $res['ID'];
    //     $b = $res['ID'];
    //     $db = Factory::getDbo();
    //     $sql = $db->getQuery(true);
    //     $sql = 'select * from klienter order by idref desc limit 1';
    //     $db->setQuery((string) $sql);
    //     try {
    //         $res = $db->loadObject(); // Returns 
    //     } catch (Exception $e) {
    //         echo 'Error inserting row: ' . $e->getMessage() . '<br>';
    //     }
    //     $res->brukernavn = $res['brukernavn'];
    //     $res->passord = $res['passord'];

    //     $letters = preg_replace('/[^a-zA-Z]/', '', $res->folder_name); // "abcdef"

    //     // Extract only numbers
    //     $numbers = (int) preg_replace('/[^0-9]/', '', $res->folder_name); // "123456"
    //     $numbers++;
    //     $nyfolder = $letters . $numbers;
    //     $res->idref = $nyfolder;
    //     $res->folder_name = $nyfolder;
    //     //  $input = Factory::getApplication()->input;
    //     //  $nr = $input->get('nr', 0);
    //     //       $sql = insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost)  '.$array['ID'].';';  
    //     $sql = 'insert into qo7sn_regn_klienter (idref,firma,folder_name,brukernavn,telefon,epost,passord) '
    //         . 'values ("' . $res->idref . '","' . $res->firma . '","' . $res->folder_name . '","' . $res->brukernavn . '","' . $res->telefon . '","' . $res->epost . '","' . $res->passord . '");';
    //     $db->setQuery((string) $sql);
    //     try {
    //         $db->execute(); // Returns 
    //         return 'Bruker opprettet';
    //     } catch (Exception $e) {
    //         echo 'Error inserting row: ' . $e->getMessage() . '<br>';
    // {
    //     $db = Factory::getDbo();
    //     $input = Factory::getApplication()->input;
    //     $bruker = $input->getString('bruker', '');
    //     $passw = $input->getString('passwd', '');
    //     $firma = $input->getString('firma', '');
    //     $telefon = $input->getString('telefon', '');
    //     $epost = $input->getString('epost', '');
    //     $base = $input->getString('jsVar', '');

    //     //      echo '  bruker: ' . $bruker;
    //     //      echo '  passw: ' . $passw;

    //     $sql = "update qo7sn_regn_klienter set firma='" . $firma . "', telefon='" . $telefon . "', epost='" . $epost . "' where brukernavn='" . $bruker . "' and passord='" . $passw . "'";
    //     $db->setQuery($sql);
    //     try {
    //         $result = $db->execute();
    //         echo 'Bruker oppdatert';
    //         // echo json_encode($result);
    //         // echo 'Row inserted successfully!';
    //     } catch (Exception $e) {
    //         echo 'Error inserting row: ' . $e->getMessage();
    //     }
    // }

    function hent_filnavnA()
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



        if (isset($_POST['trinn0'])) {
            //    echo ' Check if a file was uploaded <br>';
            if (isset($_FILES['sql_file']) && $_FILES['sql_file']['error'] === UPLOAD_ERR_OK) {
                // Get file details
                $fileTmpPath = $_FILES['sql_file']['tmp_name'];
                $fileName = $_FILES['sql_file']['name'];
                $fileSize = $_FILES['sql_file']['size'];
                $fileType = $_FILES['sql_file']['type'];
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                // echo "File is successfully uploaded. <br>";
                //     echo "Filnavn: $fileName <br>";
                //    echo "Fil størrelse: $fileSize bytes <br>";
                // echo "File Type: $fileType <br>";
                //    echo "File Path: $dest_path";
                // Check if the uploaded file is a CSV
                // if (
                //     $fileExtension === 'sql'
                // ) {
                //     // Specify the upload directory
                //     $uploadDir = './modules/mod_storebrand/uploads/';
                //     if (!is_dir($uploadDir)) {
                //         mkdir($uploadDir, 0755, true); // Create directory if it doesn't exist
                //     }

                //     $destination = $uploadDir . $fileName;

                //     // Move the file to the uploads directory
                //     if (move_uploaded_file($fileTmpPath, $destination)) {
                //         // echo "File uploaded successfully! <br>";
                //         // echo "File saved at: $destination <br>";
                //     }
                // }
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
            echo '  
            <form action="" method="POST" enctype="multipart/form-data">
        <label for="sql_file">Last opp kontomal: </label>
        <input type="file" name="csv_file" id="csv_file" accept=".csv">
        <button type="submit" name="upload">Last opp</button>
    </form>';
    }

    function hent_klient($bruker, $password)
    {
        //   return null;

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter where brukernavn = ' . $db->quote($bruker) . ' and passord = ' . $db->quote($password);
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
            if ($ret)
                return $ret;
            else
                return null;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function klienter()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter;';
        $db->setQuery((string) $sql);
        try {
            $klienter = $db->loadObjectList();
            return $klienter;
        } catch (Exception $e) {
            echo 'Error fetching transactions: ' . $e->getMessage() . '<br>';
        }
    }

    function hent_klient1($base)
    {
        //   return null;

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter where folder_name = ' . $db->quote($base);
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
            if ($ret)
                return $ret;
            else
                return null;
        } catch (Exception $e) {
            //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }
    function hent_klient2($username)
    {
        //   return null;

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter where firma = "' . $username . '" or brukernavn= "' . $username . '" or kontaktperson="' . $username . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
            if ($ret)
                return $ret;
            else
                return null;
        } catch (Exception $e) {
            //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }
    function klientliste()
    {

        /* Første post innlegges i instalasjonsfasen, hvis ikke tabellen er tom.
        Dette er for å unngå at det ikke finnes noen klienter i tabellen.
        */

        $db = Factory::getDbo();
        //  $input = Factory::getApplication()->input;
        //  $nr = $input->get('nr', 0);
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadObjectlist();
            if ($ret)
                return $ret;
            // else { /*  Hvis ikke første post finnes, legges ny post i registeret. Egentlig skal dette gjøres i installasjonsprosedyren*/
            //     $sql = 'insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost,folder_name) values (1,"test","test","test","regn100001","123456780","test@test.com","regn100001")';
            //     $db->setQuery((string) $sql);
            //     try {
            //         $db->execute(); // Returns
            //         $array = ["idref" => "reg100001", "ID" => 1, "firma" => "test", "brukernavn" => "regn100001", "telefon" => "123456780", "epost" => "test@test.com", "passord" => "test"];
            //         $this->opprett_klient($array);

            //     } catch (Exception $e) {
            //         echo 'Error inserting row: ' . $e->getMessage() . '<br>';
            //     }
            // }
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }

        //        
    }
    function opprett_klient($user)
    {
        $db = Factory::getDbo();
        // $user = Factory::getUser(); // henter fra joomla bruker tabellen
        // //$name = $user->name;

        $klient = $user->authProvider;

        if (is_dir("reg" . $klient)) {



            if ($klient != 'r')
                $klient = substr($klient, 1);


            // sjekk om directory for database eksisterer
            $sql = $db->getQuery(true);
            $sql = 'SELECT SCHEMA_NAME FROM information_schema.SCHEMATA WHERE SCHEMA_NAME ="' . $klient . '" limit 1;';
            $db->setQuery($sql);
            $dir = $db->loadAssoc();
            if ($dir) return $dir;



            // //  sjekke om tabeller er lagt inn
            // $sql = $db->getQuery(true);
            // $sql = 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $klient . '" AND table_name = "qo7sn_regn_firma"';
            // $db->setQuery($sql);
            // $files = $db->loadresult();







            // sjekk om database eksisterer, hvis ikke opprett database og legg inn tabeller

            $sql = $db->getQuery(true);
            $sql = 'select authProvider from qo7sn_users where name="' . $user->name . '";';
            $db->setQuery((string) $sql);
            $authProvider = $db->loadAssoc();

            if ($authProvider[0] == "X")
                $authProvider = substr($authProvider, 1);
            $letters = preg_replace('/[^a-zA-Z]/', '',  $authProvider); // "abcdef"

            // Extract only numbers
            $numbers = (int) preg_replace('/[^0-9]/', '',  $authProvider); // "123456"
            $numbers++;
            $nyfolder = $letters . $numbers;
        } else {
            $nyfolder = 'reg100001';
        }


        //SJEKKE OM databasen allerede finnes
        $sql = $db->getQuery(true);
        $sql = 'SHOW DATABASES LIKE "' . $nyfolder . '";';
        $db->setQuery((string) $sql);
        $last = $db->loadAssoc();
        if ($last)
            return $nyfolder;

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
        $sql = "CREATE DATABASE " . $nyfolder . ";";
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error creating databse: ' . $e->getMessage() . '<br>';
        }

        // Grant privileges to user at the new database
        $sql = 'GRANT ALL PRIVILEGES ON ' . $nyfolder . '.* TO "' . $user->username . '"@"%"  IDENTIFIED BY "230751";';
        //   $sql = 'GRANT ALL PRIVILEGES ON ' . $nyfolder . '.* TO admin  IDENTIFIED BY "230751";';
        $db->setQuery((string) $sql);
        try {
            $array = $db->execute(); // Returns 
        } catch (Exception $e) {
            //   echo 'Error grant: ' . $e->getMessage() . '<br>';
        }
        // $database = "X" . $nyfolder;  // indikerer at det er en ny klient som må initialiseres	
        // $user->authProvider = $database;
        // $this->oppdater_user($user);  // oppdaterer user i joomla og firma i klienten
        return $nyfolder;  // returnerer ny klient, oppdatert klientliste og opprettet en tom database
    }

    function opprett_klient1($array)
    {
        if (!$array)
            return; // Check if the array is empty or not set
        //     $a = $array->ID;
        // $b = $array->ID;
        $array_bk = $array;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter order by idref desc limit 1';
        $db->setQuery((string) $sql);
        try {
            $array = $db->loadAssoc(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }
        if (!$array)  // $array er null dersom ingen poster finnes i klienter. Ellers lik oppsettarray
        {
            $brukernavn = $array_bk["brukernavn"];
            $passord = $array_bk["passord"];

            /*  Hvis ikke første post finnes, legges ny post i registeret. Egentlig skal dette gjøres i installasjonsprosedyren*/
            $sql = 'insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost,folder_name,idref) values (1,"test","test","test","reg100001","123456780","test@test.com","reg100001","reg100001")';
            $db->setQuery((string) $sql);
            try {
                $db->execute(); // Returns
                $array = ["idref" => "reg100001", "ID" => 1, "firma" => "test", "brukernavn" => $brukernavn, "telefon" => "123456780", "epost" => "test@test.com", "passord" => $passord];
                //     $this->opprett_klient($array);

            } catch (Exception $e) {
                echo 'Error inserting row: ' . $e->getMessage() . '<br>';
            }
        }


        // $array->brukernavn = $array_bk->brukernavn;
        // $array->passord = $array_bk->passord;

        $letters = preg_replace('/[^a-zA-Z]/', '', $array["idref"]); // "abcdef"

        // Extract only numbers
        $numbers = (int) preg_replace('/[^0-9]/', '', $array["idref"]); // "123456"
        $numbers++;
        $nyfolder = $letters . $numbers;
        $array["idref"] = $nyfolder;
        $array["folder_name"] = $nyfolder;
        // echo 'nyfolder: |' . $nyfolder . '|<br>';   
        //  $input = Factory::getApplication()->input;
        //  $nr = $input->get('nr', 0);
        //       $sql = insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost)  '.$array['ID'].';';  
        $sql = 'insert into qo7sn_regn_klienter (idref,firma,folder_name,brukernavn,telefon,epost,passord) '
            . 'values ("' . $array["idref"] . '","' . $array["firma"] . '","' . $array["folder_name"] . '","' . $array_bk["brukernavn"] . '","' . $array["telefon"] . '","' . $array["epost"] . '","' . $array_bk["passord"] . '");';

        $db->setQuery((string) $sql);
        try {
            $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }

        $servername = "localhost";
        $username = "admin";
        $password = "230751"; // your MySQL password
        //   $password = "Z1c2v3b4n5$"; // your MySQL password


        // Create connection
        $conn = new mysqli($servername, $username, $password);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Create database
        $sql = "CREATE DATABASE " . $array["idref"] . ";";
        if ($conn->query($sql) === TRUE) {
            //      echo "Database created successfully<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }

        // Use the newly created database
        $sql = "USE " . $array["idref"] . ";";
        if ($conn->query($sql) === TRUE) {
            //            echo "use ". $array['idref']."<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }

        // Grant privileges to the new database
        $sql = "GRANT ALL PRIVILEGES ON *.* TO 'admin'@'%' WITH GRANT OPTION;";
        // $sql = "GRANT ALL PRIVILEGES ON " . $array["idref"] . ".* TO 'admin'@'%'";
        //  $sql = "GRANT ALL PRIVILEGES ON * TO 'admin'@'%' IDENTIFIED BY '230751';";
        if ($conn->query($sql) === TRUE) {
            //          echo "grant successfull " . $array['idref'] . "<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }


        // use the test database
        $sql = "USE test ;";
        if ($conn->query($sql) === TRUE) {
            //         echo "use  test <br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }


        //
        //  system('mysql -u root -p < e:\sql\mal.sql');
        // $output = shell_exec('cd e:\xampp');
        // $r="mysql\bin\mysqld -uadmin -p230751 " . $array['idref'] . " < e:\sql\mal.sql";
        // $output = shell_exec($r);
        // echo "<pre>$output</pre>";
        return $array;   // returnerer ny klient, oppdatert klientliste og opprettet en tom database
    }

    function opprett_klient_bk($array)
    {
        if (!$array)
            return; // Check if the array is empty or not set
        //     $a = $array->ID;
        // $b = $array->ID;
        $array_bk = $array;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter order by idref desc limit 1';
        $db->setQuery((string) $sql);
        try {
            $array = $db->loadAssoc(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }
        if (!$array)  // $array er null dersom ingen poster finnes i klienter. Ellers lik oppsettarray
        {
            $brukernavn = $array_bk["brukernavn"];
            $passord = $array_bk["passord"];

            /*  Hvis ikke første post finnes, legges ny post i registeret. Egentlig skal dette gjøres i installasjonsprosedyren*/
            $sql = 'insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost,folder_name,idref) values (1,"test","test","test","reg100001","123456780","test@test.com","reg100001","reg100001")';
            $db->setQuery((string) $sql);
            try {
                $db->execute(); // Returns
                $array = ["idref" => "reg100001", "ID" => 1, "firma" => "test", "brukernavn" => $brukernavn, "telefon" => "123456780", "epost" => "test@test.com", "passord" => $passord];
                //     $this->opprett_klient($array);

            } catch (Exception $e) {
                echo 'Error inserting row: ' . $e->getMessage() . '<br>';
            }
        }


        // $array->brukernavn = $array_bk->brukernavn;
        // $array->passord = $array_bk->passord;

        $letters = preg_replace('/[^a-zA-Z]/', '', $array["idref"]); // "abcdef"

        // Extract only numbers
        $numbers = (int) preg_replace('/[^0-9]/', '', $array["idref"]); // "123456"
        $numbers++;
        $nyfolder = $letters . $numbers;
        $array["idref"] = $nyfolder;
        $array["folder_name"] = $nyfolder;
        // echo 'nyfolder: |' . $nyfolder . '|<br>';   
        //  $input = Factory::getApplication()->input;
        //  $nr = $input->get('nr', 0);
        //       $sql = insert into qo7sn_regn_klienter (ID,fornavn,etternavn,firma,brukernavn,telefon,epost)  '.$array['ID'].';';  
        $sql = 'insert into qo7sn_regn_klienter (idref,firma,folder_name,brukernavn,telefon,epost,passord) '
            . 'values ("' . $array["idref"] . '","' . $array["firma"] . '","' . $array["folder_name"] . '","' . $array_bk["brukernavn"] . '","' . $array["telefon"] . '","' . $array["epost"] . '","' . $array_bk["passord"] . '");';

        $db->setQuery((string) $sql);
        try {
            $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }

        $servername = "localhost";
        $username = "admin";
        $password = "230751"; // your MySQL password
        //      $password = "Z1c2v3b4n5$"; // your MySQL password


        // Create connection
        $conn = new mysqli($servername, $username, $password);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Create database
        $sql = "CREATE DATABASE " . $array["idref"] . ";";
        if ($conn->query($sql) === TRUE) {
            //      echo "Database created successfully<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }

        // Use the newly created database
        $sql = "USE " . $array["idref"] . ";";
        if ($conn->query($sql) === TRUE) {
            //            echo "use ". $array['idref']."<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }

        // Grant privileges to the new database
        $sql = "GRANT ALL PRIVILEGES ON " . $array["idref"] . ".* TO 'admin'@'%'";
        //  $sql = "GRANT ALL PRIVILEGES ON * TO 'admin'@'%' IDENTIFIED BY '230751';";
        if ($conn->query($sql) === TRUE) {
            //          echo "grant successfull " . $array['idref'] . "<br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }


        // use the test database
        $sql = "USE test ;";
        if ($conn->query($sql) === TRUE) {
            //         echo "use  test <br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }


        //
        //  system('mysql -u root -p < e:\sql\mal.sql');
        // $output = shell_exec('cd e:\xampp');
        // $r="mysql\bin\mysqld -uadmin -p230751 " . $array['idref'] . " < e:\sql\mal.sql";
        // $output = shell_exec($r);
        // echo "<pre>$output</pre>";
        return $array;   // returnerer ny klient, oppdatert klientliste og opprettet en tom database
    }
    function ttt()
    {
        echo 'test';
    }
    function hent_mal($database, $fil)  // henter regnskapsmal og legger den inn i databasen for klienten
    {

        $db = JFactory::getDbo();
        $sql = $db->getQuery(true);
        if ($database[0] == "r")
            $klient = $database;
        else
            $klient = mb_substr($database, 1);
        $sql = 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $klient . '" AND table_name = "qo7sn_regn_firma"';
        $db->setQuery($sql);
        $files = $db->loadresult();
        if ($files) return $files;

        // fortsetter dersom tabeller ikke er installert 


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
        if ($database[0] != "r")
            $targetDbName = mb_substr($database, 1);
        else
            $targetDbName = $database; //$array->idref; // The database you want to import into
        include 'import.php';   //$importfolder
        $dir = $importfolder;
        //     $dir = 'c:/sql/klientmaler/';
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
    function hent_mal1($array, $fil)
    {
        $servername = "localhost";
        $username = "admin";
        // $password = ""; // your MySQL password
        $password = "230751"; // your MySQL password

        // Create connection
        $conn = new mysqli($servername, $username, $password);
        // copy content of mal.sql to the new database
        // $targetDbName = $array['folder_name']; //$array->idref; // The database you want to import into
        // $sqlFilePath = $fil; //"e:\sql\mal1.sql"; // Path to your SQL file

        $targetDbName = $array['folder_name']; //$array->idref; // The database you want to import into
        $dir = 'e:/sql/klientmaler/';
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




        // use the test database
        $sql = "USE test ;";
        if ($conn->query($sql) === TRUE) {
            //       echo "use  test <br>";
        } else {
            echo "Error creating database: " . $conn->error . '<br>';
        }


        // Update the firma name in the new database
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = "update " . $array['folder_name'] . ".qo7sn_regn_firma set Firmanavn='" . $array['firma'] . "',epost='"
            . $array['epost'] . "',brukernavn='" . $array['brukernavn'] . "',telefon='" . $array['telefon'] . "',passord='" . $array['passord'] . "';";
        $db->setQuery((string) $sql);
        try {
            $firma = $db->execute();
        } catch (Exception $e) {
            echo "Error loading object list: " . $e->getMessage();
        }




        //   echo 'Klient opprettet: ' . $array->idref . '      ' . $array->folder_name . '<br>';




        //  JFactory::getApplication()->close();
    }

    function scann_klientbaser()
    {
        $db = Factory::getDbo();
        //     $db = Factory::getContainer()->get('DatabaseDriver');

        $sql = $db->getQuery(true);
        $sql = 'SHOW DATABASES LIKE "reg%";';
        $db->setQuery((string) $sql);

        $databases = $db->loadColumn();
        return $databases;
        // 4. Output the list
        // if (!empty($databases)) {
        //     echo "<ul>";
        //     foreach ($databases as $dbName) {
        //         echo "<li>" . htmlspecialchars($dbName) . "</li>";
        //     }
        //     echo "</ul>";
        // }









        // o();
        // $sql = $db->getQuery(true);
        // $sql = 'SHOW DATABASES LIKE "reg%";';
        // try {
        //     $databaser = $db->loadColumn();
        // } catch (Exception $e) {
        //     echo "Error loading object list: " . $e->getMessage();
        // }
    }

    public function ar()
    {
        $database = $this->get_database();
        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObject();
            return  $res->regnskapsar;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    function oppdater_klienter($databaser)
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        foreach ($databaser as $klient) {
            $sql = $db->getQuery(true);
            $sql = 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $klient . '" AND table_name = "qo7sn_regn_firma"';
            $db->setQuery($sql);
            $res = $db->loadresult();
            if ($res == 0)
                continue;


            $sql = $db->getQuery(true);
            $sql = 'select * from ' . $klient . '.qo7sn_regn_firma;';
            $db->setQuery($sql);
            $result = $db->loadObject();
            if ($result) {





                $sql = 'select * from qo7sn_regn_klienter where firma="' . $result->Firmanavn . '";';
                $db->setQuery($sql);
                $res = $db->loadObject();
                if (!$res) {
                    $sql = $db->getQuery(true);
                    $sql = 'insert into qo7sn_regn_klienter (firma,telefon,epost,kontaktperson,folder_name,brukernavn)' .
                        ' values("' . $result->Firmanavn . '","' . $result->telefon . '","' . $result->epost . '","' . $result->kontaktperson . '","' . $klient . '","' . $result->Firmanavn . '");';
                    $db->setQuery($sql);
                    try {
                        $res = $db->execute(true);
                        return $res;
                    } catch (Exception $e) {
                        echo "Error loading object list: " . $e->getMessage() . '<br>';
                    };
                }
            }
        }
    }


    function scann_klienterA() // her hentes maler
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'TRUNCATE TABLE qo7sn_regn_klienter;';
        $db->setQuery((string) $sql);
        try {

            $firma = $db->execute();
        } catch (Exception $e) {
            echo "Error loading object list: " . $e->getMessage();
        }


        include './components/com_regn/import.php';
        $baseDir = $importfolder;
        // Path to scan (change to your database folder path)
        //    $baseDir = "E:\\xampp\\mysql\\data";

        // Scan directory for subfolders starting with "reg"
        $folders = scandir($baseDir);
        foreach ($folders as $folder) {
            $fullPath = $baseDir . DIRECTORY_SEPARATOR . $folder;

            // Only directories, starting with "reg", and not "." or ".."
            if (is_dir($fullPath) && preg_match('/^reg/i', $folder) && $folder !== '.' && $folder !== '..') {

                // Prepare insert to avoid duplicates (optional)
                // $stmt = $conn->prepare("INSERT IGNORE INTO folders (folder_name) VALUES (?)");
                // $stmt->bind_param("s", $folder);
                // $stmt->execute();

                $sql = "INSERT IGNORE INTO qo7sn_regn_klienter (folder_name) VALUES ('" . $folder . "');";
                $db->setQuery((string) $sql);
                try {
                    $ret = $db->execute();
                } catch (Exception $e) {
                    echo "Error loading object list: " . $e->getMessage() . '<br>';
                };

                // $sql = $db->getQuery(true);
                // $sql = "USE " . $folder . "; GRANT ALL ON * TO 'admin'@'%' IDENTIFIED BY '230751';";
                // $db->setQuery((string) $sql);
                // try {
                //     $ret = $db->execute();
                // } catch (Exception $e) {
                //     echo "Error loading object list: " . $e->getMessage();
                // }
                // ;

                // $sql = $db->getQuery(true);
                // $sql = "GRANT ALL PRIVILEGES ON  " . $folder . ".* TO 'admin'@'%' identified by '230751';"; //FLUSH PRIVILEGES;;";
                // $db->setQuery((string) $sql);
                // try {
                //     $firma = $db->execute();
                // } catch (Exception $e) {
                //     echo "Error loading object list: " . $e->getMessage().'<br>';
                // }





                $sql = $db->getQuery(true);
                $sql = "select * from  " . $folder . ".qo7sn_regn_firma;";
                $db->setQuery((string) $sql);
                try {
                    $firma = $db->loadObject();
                } catch (Exception $e) {
                    echo "Error loading object list: " . $e->getMessage() . '<br>';
                }
                echo $firma->Firmanavn . '<br>';
                $sql = $db->getQuery(true);
                $sql = 'update qo7sn_regn_klienter set firma="' . $firma->Firmanavn . '", telefon="' . $firma->telefon . '" , epost="' . $firma->epost . '" where folder_name="' . $folder . '";';  //.$folder.'"';
                $db->setQuery((string) $sql);
                try {
                    $ret = $db->execute();
                } catch (Exception $e) {
                    echo "Error loading object list: " . $e->getMessage() . '<br>';
                }


                // $r = $db->close();
                // if ($r) {
                //     echo "Database connection closed successfully.<br>";
                // } else {
                //     echo "Error closing database connection.<br>";
                // }


                // $stmt = $conn->prepare('update folders set navn="hh" where folder_name="reg00011"');
                // //$stmt->bind_param("s", $folder);
                // $stmt->execute();
                // $stmt->close();
            }
        }
    }

    function opprett_klient_klient($user)
    {

        //$model = new RegnModelKlienter;
        $database = $this->get_database();

        //   return null;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_firma;'; // henter fra databasen til klienten
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }

        $sql = $db->getQuery(true);
        $sql = 'insert into qo7sn_regn_klienter (brukernavn, firma, epost, telefon, folder_name) values ("' . $user->username . '","' . $ret['Firmanavn'] . '","' . $ret['epost'] . '","' . $ret['Telefon'] . '","' . $database . '");';
        $db->setQuery((string) $sql);
        try {
            $db->execute();
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage() . '<br>';
        }
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_klienter where brukernavn="' . $user->username . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
            return $ret;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function firma()
    {

        $db = Factory::getDbo();
        $database = $this->get_database();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery($query);
        $firma = $db->loadObject();
        return $firma;
    }

    function hent_firma()
    {
        //$model = new RegnModelKlienter;
        $database = $this->get_database();


        // $db = Factory::getContainer()->get('DatabaseDriver');
        // $query = $db->getQuery(true)
        //     ->select('SCHEMA_NAME')
        //     ->from('INFORMATION_SCHEMA.SCHEMATA')
        //     ->where('SCHEMA_NAME = ' . $db->quote($database));

        // $db->setQuery($query);

        // $exists = (bool) $db->loadResult();

        // if ($exists) {
        //     echo 'Database exists';
        // } else {
        //     echo 'Database does NOT exist';
        //     return;
        // }



        if (!$database)
            return null;
        //   return null;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssoc();
            return $ret;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }
    function oppdater_firma($firma)
    {
        // $model = new RegnModelKlienter;
        $database = $this->get_database();
        //   return null;
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_firma set Firmanavn="' . $firma->firmanavn . '",'
            . ' Postnr="' . $firma->postnr . '", Poststed="' . $firma->poststed . '", regnskapsar="' . $firma->regnskapsar . '",'
            . ' epost="' . $firma->epost . '", Telefon="' . $firma->telefon . '", Adresse="' . $firma->adresse . '", '
            . ' kontaktperson="' . $firma->kontaktperson . '";';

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
        $sql = 'update qo7sn_users set name="' . $firma->firmanavn . '", email="' . $firma->epost . '" where username="' . $firma->brukernavn . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute();
        } catch (Exception $e) {
            echo 'Error oppdater firmareg: ' . $e->getMessage() . '<br>';
        }
    }
    function kontoer($mode)
    {
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if ($database[0] == "X")
            $database = substr($database, 1);
        else if ($database[0] == "$")
            $database = substr($database, 1);
        $database = $database . '.';
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_kto where ResBal="B" order by Ktonr;';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadAssocList();
            if ($ret)
                return $ret;
            else
                return null;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function kontomal($kto)
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $sql = $db->getQuery(true);
        //  $sql = 'select * from ' . $database . 'qo7sn_regn_kto where ResBal="B" order by Ktonr;';
        $sql = 'select saldo from ' . $database . 'qo7sn_regn_ktomal where kto=' . $kto . ';';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->loadResult();
            return $ret;
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function saldo($mode, $ar, $kontoer) // $mode alle,resultat,aktiva
    {
        $db = Factory::getDbo();
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if ($database[0] == "X")
            $database = substr($database, 1);
        else if ($database[0] == "$")
            $database = substr($database, 1);
        $database = $database . '.';
        // $db = Factory::getDbo(); 
        $sql = $db->getQuery(true);
        //  $sql = 'select * from ' . $database . 'qo7sn_regn_kto where ResBal="B" order by Ktonr;';
        //    $sql = 'select * from ' . $database . 'qo7sn_regn_saldo a inner join  ' . $database . 'qo7sn_regn_kto b where a.ar=' . $ar . ' order by a.kto;';
        $sql = 'SELECT b.Navn, a.* from reg100001.qo7sn_regn_saldo a inner join  reg100001.qo7sn_regn_kto b ON a.kto=b.Ktonr where a.ar="' . $ar . '" and periode=0 order by a.kto;';

        $db->setQuery((string) $sql);
        try {
            $saldoliste = $db->loadAssocList();
            // if ($saldoliste)
            //     return $saldoliste;
            // else
            //     return null;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }

        $bel = $this->kontomal(1000);

        foreach ($kontoer as $konto) {
            for ($per = 0; $per < 13; $per++) {
                $sql = $db->getQuery(true);
                if ($per == 0)
                    $sql = ' INSERT INTO ' . $database . 'qo7sn_regn_saldo (kto, ar, periode,belop,saldo) SELECT ' . $konto["Ktonr"] . ', ' . $ar . ', ' . $per . ' , ' . $konto["belop"] . ',' . $konto["saldo"]
                        . ' WHERE NOT EXISTS (SELECT 1 FROM ' . $database . 'qo7sn_regn_saldo WHERE kto = ' . $konto["Ktonr"] . ' and ar=' . $ar . ' and periode=' . $per . ');';
                else
                    $sql = ' INSERT INTO ' . $database . 'qo7sn_regn_saldo (kto, ar, periode,belop,saldo) SELECT ' . $konto["Ktonr"] . ', ' . $ar . ', ' . $per . ' , ' . $konto["belop"] . ',' . $konto["saldo"]
                        . ' WHERE NOT EXISTS (SELECT 1 FROM ' . $database . 'qo7sn_regn_saldo WHERE kto = ' . $konto["Ktonr"] . ' and ar=' . $ar . ' and periode=' . $per . ');';
                $db->setQuery((string) $sql);
                $ret = $db->execute();
            }
        }

        $sql = $db->getQuery(true);
        //  $sql = 'select * from ' . $database . 'qo7sn_regn_kto where ResBal="B" order by Ktonr;';
        $sql = 'select * from ' . $database . 'qo7sn_regn_saldo where ar=' . $ar . ' order by kto;';
        $db->setQuery((string) $sql);
        try {
            $saldoliste = $db->loadObjectList();
            return $saldoliste;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function oppdater_user($user) // oppdaterer firma for klient med info fra user reg i joomla
    {
        $db = JFactory::getDbo();
        $database = $user->authProvider;
        //$model->oppdater_user($user);
        if ($database[0] != "r")
            $datab = substr($database, 1);
        else
            $datab = $database;

        // sjekker om datatabeller er lagt inn, ved å sjekke regn_firma eksisterer
        $sql = $db->getQuery(true);
        $sql = 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '" AND table_name = "qo7sn_regn_firma"';
        $db->setQuery($sql);
        $files = $db->loadresult();
        //   if ($files) return $files; // returnerer databasenavnet hvis finnes (katalognavnet i basen)
        // fortsettter hvis ikke firmatabellen finnes


        // $sql = $db->getQuery(true);
        // $sql = 'update qo7sn_users  set authProvider="' . $user->authProvider . '" where username="' . $user->username . '";';
        // $db->setQuery((string) $sql);
        // try {
        //     $ret = $db->execute(true);
        // } catch (Exception $e) {
        //     echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        // }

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
        $sql = 'SELECT * FROM qo7sn_regn_klienter WHERE folder_name like "%' . $datab . '%";';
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
            $sql = 'update qo7sn_regn_klienter a INNER JOIN  ' . $datab . '.qo7sn_regn_firma b set a.firma="' . $user->name .
                '", a.epost="' . $user->email . '", a.telefon= b.telefon,folder_name= "' . $database . '" where folder_name like "%' . $datab . '%";';
            $db->setQuery((string) $sql);
            if ($files) {
                try {
                    $ret = $db->execute();
                } catch (Exception $e) {
                    echo 'Error fetching row: ' . $e->getMessage() . '<br>';
                }
            }
        }
        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_users set authProvider="' . $database . '" where name="' . $user->name . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }

    function hent_database($user)
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select authProvider from qo7sn_users where Name="' . $user . '";';
        $db->setQuery((string) $sql);
        try {
            return $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }


    function lag_balansesaldo($ar)
    {
        $model = new RegnModelKlienter;
        $database = $model->get_database();

        // henter henter transer for saldo
        $db = Factory::getDbo();
        //Henter transer for saldo 

        $sql = $db->getQuery(true);
        $sql = 'SELECT * FROM  ' . $database . 'qo7sn_regn_trans WHERE Buntnr=0 AND bilagsart=0 AND Dato LIKE "' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $transer = $db->loadAssocList();
        } catch (Exception $e) {
            echo 'Error fetching transer: ' . $e->getMessage() . '<br>';
        }
        if ($transer)
            return;

        //henter transer fra hist historikken

        $sql = $db->getQuery(true);
        $sql = 'SELECT * FROM  ' . $database . 'qo7sn_regn_hist WHERE  bilagsart=0 AND Dato LIKE "' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $histtranser = $db->loadAssocList();
        } catch (Exception $e) {
            echo 'Error fetching ref: ' . $e->getMessage() . '<br>';
        }

        if (!$histtranser)
            return;

        //henter neste refnr fra trans
        $sql = 'SELECT ref FROM  ' . $database . 'qo7sn_regn_trans order by ref desc limit 1;';
        $db->setQuery((string) $sql);
        try {
            $ref = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching refnr: ' . $e->getMessage() . '<br>';
        }

        if (!$ref)
            $ref = 0;

        //Setter in nye banaseposter fra historikken i trans
        foreach ($histtranser as $trans) {
            $ref++;
            //  $buntnr++;

            $sql = $db->getQuery(true);
            $sql = 'insert into ' . $database . 'qo7sn_regn_trans (Ref,Buntnr,Bilagsart,Dato,debet,kredit,belop,Tekst) values ('
                . $ref . ',0,0,"' . $trans['Dato'] . '",' . $trans['debet'] . ',' . $trans['kredit'] . ',' . $trans['belop'] . ',"' . $trans['Tekst'] . '");';
            $db->setQuery((string) $sql);
            try {
                $res = $db->execute();
            } catch (Exception $e) {
                echo 'Error fetching insert hist: ' . $e->getMessage() . '<br>';
            }
        }
        $sql = $db->getQuery(true);
        $sql = 'delete from ' . $database . 'qo7sn_regn_hist WHERE  bilagsart=0 AND Dato LIKE "' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $result = $db->execute();
        } catch (Exception $e) {
            echo 'Error delete trans: ' . $e->getMessage() . '<br>';
        }

        //Sletter gamle saldoposter i historikken for årstallet
        $sql = $db->getQuery(true);
        $sql = 'delete  from ' . $database . 'qo7sn_regn_hist where bilagsart=0 AND Dato LIKE "' . $ar . '-01-01";';
        $db->setQuery((string) $sql);
        try {
            $res = $db->execute();
        } catch (Exception $e) {
            echo 'Error fetching slett hist balanse: ' . $e->getMessage() . '<br>';
        }


        // echo 'ferdig';
    }

    function hent_felt($fil)
    {
        $database = $this->get_database();

        // sjekke om kontoplanen eksisterer. Returner dersom det ikke er tilfelle
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);

        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_ktomal"';


        $db->setQuery((string) $query);
        $ret = $db->loadResult();
        if ($ret == 0) return null; //"Ingen kontomal er opprettet";

        // leser feltnavn:
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' limit 1;';
        $db->setQuery((string) $query);
        $ret = $db->loadObject();
        if (!$ret) return null; //"Ingen kontomal er opprettet";
        $fields = implode(';', array_keys(get_object_vars($ret)));
        $words = explode(";", $fields);
        return $words;
    }

    function hent_poster($fil, $mode, $funk) // $mode er klasse
    {

        $database = $this->get_database();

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
            if ($mode == 'nykonto')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  order by Ktonr ;';
            else if ($mode == 'kontoplan')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ;';
            else  if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  order by kto ;';
            // else  if ($mode == 'Nye poster')
            //     $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where konfig="ny"  order by kto ';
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
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by Ktonr;';
            else if ($mode == 'kontoplan')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ;';
            else  if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where chk=1 order by kto ;';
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
        } else if ($funk == 'Nye poster') {
            if ($mode == 'nykonto')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where konfig="ny" order by Ktonr; ';
            else if ($mode == 'kontoplan')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where konfig="ny" order by kto ;';
            else  if ($mode == 'Alle')
                $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where konfig="ny"order by kto; ';
            else {
                if ($mode == 'Resultat')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . ' where substring(kto,1,5)>=3000  and konfig="ny"order by kto ;';
                else  if ($mode == 'Balanse')
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil . '  where substring(kto,1,5)<3000 and konfig="ny" order by kto ;';
                else
                    $query = 'select * from ' . $database . 'qo7sn_regn_' . $fil .
                        ' where substring(Kontoklasse,1,5) IN (SUBSTRING("' . $mode . '",1,5)) and konfig="ny"  order by kto ;';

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

            $user = Factory::getUser();

            $database = $user->authProvider;
            while ($database[0] != "r")
                $database = substr($database, 1);
            $user->authProvider = $database;
            $this->oppdater_user($user); //oppdaterer firma i klient og userinfo i user (admin)
            return $ret;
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
                return $destination;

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
            return '
        <html lang="nb">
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

        $endpost = end($llines);
        if (substr($endpost, 0, 4) != "9000")
            $llines[] = '9000;Egenkapital;Finans';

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
        $sql .= 'chk BINARY,konfig varchar(150),kto varchar(50), saldo varchar(50),';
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

        $sql = 'select * from  ' . $database . 'qo7sn_regn_' . $base . ' a inner join ' . $database . 'qo7sn_regn_kto b on a.kto = b.Ktonr order by kto';
        $db->setQuery((string) $sql);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {

            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    function antall_poster()
    {
        $db = Factory::getDBO();
        $database = $this->get_database();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);

        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_ktomal"';
        $db->setQuery((string) $query);
        try {
            $ret = $db->loadResult();
            if (!$ret) return 0;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }

        $db = Factory::getDBO();
        $query = $db->getQuery(true);
        $query = 'SELECT COUNT(*) FROM ' . $database . 'qo7sn_regn_ktomal;';
        $db->setQuery((string) $query);
        try {
            $ret = $db->loadResult();
            if (!$ret) return 0;
            else
                return $ret;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    function hent_poster1($fil, $mode, $funk) // $mode er klasse
    {

        $database = $this->get_database();

        // sjekke om kontoplanen eksisterer. Returner dersom det ikke er tilfelle
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $query = $db->getQuery(true);
        $query = ' SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = "' . $datab . '"  AND table_name = "qo7sn_regn_ktomal"';
        $db->setQuery((string) $query);
        $ret = $db->loadResult();
        if ($ret == 0) return null; //"Ingen kontomal er opprettet";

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

    function opprett_trans($poster)
    {
        $regnskapsar =   $this->ar(); // date("Y");
        $database = $this->get_database();
        $db = Factory::getDBO();
        $datab = $str = rtrim($database, ".");
        $sum = (int) 0.0;
        $ref = 1;

        // slett tidligere saldoposter
        $query = $db->getQuery(true);
        $query = 'delete from ' . $database . 'qo7sn_regn_trans where bilagsart=0 and Dato="' . $regnskapsar . '-01-01";';
        $db->setQuery((string) $query);
        $ret = $db->execute();


        foreach ($poster as $post) {
            $sum = $sum + (int) $post->saldo;
            $query = $db->getQuery(true);
            if ($post->saldo)
                if ($post->saldo != 0) {

                    if ($post->saldo > 0)
                        $query = 'insert into ' . $database . 'qo7sn_regn_trans ( Ref,Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato)'
                            . 'value (' . $ref++ . ',1,0,"Januar",1,"' . $regnskapsar . '-01-01",' . $post->kto . ',null,' . abs($post->saldo) . ',"Saldo","","' . date("Y-m-d") . '");';
                    else
                        $query = 'insert into ' . $database . 'qo7sn_regn_trans ( Ref,Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato)'
                            . 'value (' . $ref++ . ',1,0,"Januar",1,"' . $regnskapsar . '-01-01",null,' . $post->kto . ',' . abs($post->saldo) . ',"Saldo","","' . date("Y-m-d") . '");';
                    $db->setQuery((string) $query);
                    $ret = $db->execute();
                }
        }
        $egenkap = 9000;
        $sum = -$sum;

        if ($sum > 0)
            $query = 'insert into ' . $database . 'qo7sn_regn_trans ( Ref,Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato)'
                . 'value (' . $ref++ . ',1,0,"Januar",1,"' . $regnskapsar . '-01-01",' . $egenkap . ',null,' . abs($sum) . ',"Saldo","","' . date("Y-m-d") . '");';
        else
            $query = 'insert into ' . $database . 'qo7sn_regn_trans ( Ref,Buntnr,Bilagsart,periode,bilag,Dato,debet,kredit,belop,tekst,kontoinfo,Regdato)'
                . 'value (' . $ref++ . ',1,0,"Januar",1,"' . $regnskapsar . '-01-01",null,' . $egenkap . ',' . abs($sum) . ',"Saldo","","' . date("Y-m-d") . '");';
        $db->setQuery((string) $query);
        $ret = $db->execute();




        if ($ret == 0) return null; //"Ingen kontomal er opprettet";

    }



function lag_saldoliste($poster, $regnskapsar){

        $egenkap = 9000;
        $database = $this->get_database();
        $db = Factory::getDBO();

        // slett alle  saldoposter for valg år
        $query = $db->getQuery(true);
        $query = 'select b.Navn, a.* from ' . $database . 'qo7sn_regn_saldo a inner join ' . $database . 'qo7sn_regn_kto b on a.kto=b.Ktonr where ar="' . $regnskapsar . '" ; ';
        $db->setQuery((string) $query);
        $ret = $db->loadObjectList();
    return $ret;




}


    function opprett_saldoliste($poster, $ar)
    {
        $egenkap = 9000;
        $database = $this->get_database();
        $db = Factory::getDBO();

        // slett alle  saldoposter for valg år
        $query = $db->getQuery(true);
        //       $query = 'delete from ' . $database . 'qo7sn_regn_saldo where ar="' . $ar . '" and periode=0;';
        $query = 'delete from ' . $database . 'qo7sn_regn_saldo where ar="' . $ar . '" ; ';
        $db->setQuery((string) $query);
        $ret = $db->execute();

        $query = 'select * from ' . $database . 'qo7sn_regn_kto where Ktonr=9000; ';
        $db->setQuery((string) $query);
        $egenkap = $db->loadResult();

        if (!$egenkap) {
            $query = 'insert into ' . $database . 'qo7sn_regn_kto (Ktonr,Navn,ResBal)'
                . 'value (9000,"Egekapital","B");';
            $db->setQuery((string) $query);
            $ret = $db->execute();
        }


        $query = 'select Ktonr from ' . $database . 'qo7sn_regn_kto order by Ktonr';
        $db->setQuery((string) $query);
        $konti = $db->loadColumn();

        foreach ($konti as $konto) {
            for ($i = 0; $i < 13; $i++) {
                $query = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,saldo)'
                    . 'value (' . $ar . ',' . $i . ',' . $konto . ',null,null);';
                $db->setQuery((string) $query);
                $ret = $db->execute();
            }
        };




        $sum = 0;
        foreach ($poster as $post) {
            if ($post->saldo) {
                $t = $post->saldo;
                if ($t != 0) {
                    $sum = $sum + $post->saldo;
                    $query = 'update ' . $database . 'qo7sn_regn_saldo set '
                        . 'belop=' . $post->saldo
                        . ',saldo=' . $post->saldo
                        . ' where periode=0 and kto=' . $post->kto . ' and ar=' . $ar . ';';
                    $db->setQuery((string) $query);
                    $ret = $db->execute();
                }
            }
        };
        $sum = -$sum;
        $query = 'update ' . $database . 'qo7sn_regn_saldo set '
            . 'belop=' . $sum
            . ',saldo=' . $sum
            . ' where periode=0 and kto=' . $post->kto . ' and ar=' . $ar . ';';

        $db->setQuery((string) $query);
        $ret = $db->execute();



        $query = 'select b.Navn, a.* from ' . $database . 'qo7sn_regn_saldo a inner join  ' . $database . 'qo7sn_regn_kto b on a.kto=b.Ktonr where ar=' . $ar . '   order by kto,periode;';
        $db->setQuery((string) $query);
        $ret = $db->loadObjectList();
        return $ret;
    }
}
