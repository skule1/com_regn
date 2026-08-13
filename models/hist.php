<?php

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
//global $db;$db = Factory::getDbo();

// use Joomla\CMS\Factory;
// use Joomla\CMS\MVC\Controller\BaseController;
// use Joomla\CMS\Response\JsonResponse;

class RegnModelHist extends ListModel
{

    function get_database()
    {
        //  $model = new RegnModelHist;
        $user = JFactory::getUser();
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

    function oppdater_user($user)
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update qo7sn_users qo7sn_users set authProvider="' . $user->authProvider . '" where username="' . $user->username . '";';
        $db->setQuery((string) $sql);
        try {
            $ret = $db->execute(true);
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
    }
    function hist($regnskapsar, $periode, $sort, $desc, $count, $bnt, $antall, $filter, $buntnr)
    {
        $database = $this->get_database();
        $pernr = $this->periode($periode);
        $bnt1 = $bnt;
        if ($bnt == -1)
            $bnt = intdiv($antall, $count);
        else
            $bnt = $bnt * $count;
        if ($desc != "desc")
            $desc = "";
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        //53770

        //53501
        //3600
        if ($periode == "Alle") {
            if ($regnskapsar != 'Alle')
                $sql = 'select * from ' . $database . 'qo7sn_regn_hist where year(Dato)="' . $regnskapsar .
                    '" and ((Tekst like "%' . $filter . '%") or (Kontoinfo like "%' . $filter . '%"))  ';
            else {
                $sql = 'select * from ' . $database . 'qo7sn_regn_hist where ((Tekst like "%' . $filter . '%") or (Kontoinfo like "%' . $filter . '%")) ';
            }
        } else {
            if ($regnskapsar == 'Alle')
                $sql = 'select * from ' . $database . 'qo7sn_regn_hist where '
                    . ' ((Tekst like "%' . $filter . '%") or (Kontoinfo like "%' . $filter . '%")) and '
                    . '  MONTH(Dato)="' . $pernr["nr"] . '" ';
            else
                $sql = 'select * from ' . $database . 'qo7sn_regn_hist where year(Dato)="' . $regnskapsar
                    . '" and ((Tekst like "%' . $filter . '%") or (Kontoinfo like "%' . $filter . '%")) and '
                    . ' MONTH(Dato)="' . $pernr["nr"] . '" ';
        }
        if ($buntnr != "Alle")
            $sql = 'select * from ' . $database . 'qo7sn_regn_hist where  buntnr="' . $buntnr . '"';

        //     $sql .= ' order by ' . $sort . ' ' . $desc . ' limit ' . $bnt . ',' . $count . ';';
        $sql .= ' order by ' . $sort . ' ' . $desc.';';

        // if ($bnt == 0) {
        //     $sql1 = str_replace("*", " count(*) ", $sql);
        //     $db->setQuery((string) $sql1);
        //     try {
        //         $cnt = $db->loadResult();
        //     } catch (Exception $e) {
        //         echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        //     }
        //     $k = strpos($sql, "limit");
        //     $sql2 = substr($sql, 0, $k);
        //     $sql = $sql2 . 'limit ' . $cnt - $count . ',' . $count . ';';
        // }
        $db->setQuery((string) $sql);
        try {
            return $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function getsaldodata()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select ar,periode,kto,belop,budsjett from ' . $database . 'qo7sn_regn_saldo;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadAssoclist();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    public function oppdater_firma($firma)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        if ($firma->periode != "Alle") {
            if ($firma->regnskapsar != "Alle")
                $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\', regnskapsar=' . $firma->regnskapsar . ', periode="' . $firma->periode . '"; ';
            else
                $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\',  periode="' . $firma->periode . '"; ';
        } else {
            if ($firma->regnskapsar != "Alle")
                $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\', regnskapsar=' . $firma->regnskapsar . '; ';
            else
                $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\';';
        }
        $db->setQuery((string) $query);
        $res = $db->execute();
        //  return $message;
    }

    function firma()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $sql);
        try {
            return $db->loadObject();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }

    function regnskapsarliste()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select regnskapsar from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
        $db->setQuery((string) $query);
        $retur = $db->loadColumn(); // Returns 
        if (count($retur) > 0)
            return $retur;
        else {
            $year = date("Y");
            //   $this->leggtil_regnskapsar($year);
            $query = 'insert into ' . $database . 'qo7sn_regn_regnskapsar set Regnskapsar=' . $year . ';';
            $db->setQuery((string) $query);
            try {
                $db->execute();
            } catch (Exception $e) {
                echo 'Error inserting regnskapsar: ' . $e->getMessage();
            }
        }
    }

    public function regnskapsar()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }
    public function bunt($bunt)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        if ($bunt == "Alle")
            $query = 'select *  from ' . $database . 'qo7sn_regn_hist order by Buntnr,Dato;';
        else
            $query = 'select *  from ' . $database . 'qo7sn_regn_hist where Buntnr=' . $bunt . ' order by Bilag;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }
    public function dag($dato)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query =  'select *  from ' . $database . 'qo7sn_regn_hist where Dato="' . $dato . '" order by Dato';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }
    public function regnskapsa1r()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }


    public function bunter($regnskapsar, $periode)
    {

        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = ' SELECT Buntnr,Dato,COUNT(Buntnr) as cnt FROM qo7sn_regn_hist';
        if ($regnskapsar)
            if ($regnskapsar != "Alle") {
                $query .= ' where  YEAR(Dato)=' . $regnskapsar;

                if ($periode)
                    if ($periode == "Alle")
                        $query = 'and  MONTH(Dato)=' . $periode;
            } else
            if (!$periode)
                if ($periode != 'Alle')
                    $query .= ' where  MONTH(Dato)=' . $periode;
        $query .= '  GROUP BY Buntnr ORDER BY Buntnr DESC;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectList();
        return $messages;
    }

    public function perioder($mode)
    {
        $database = $this->get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        if ($mode == '0')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder  order by nr ';
        else if ($mode == '1')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder  order by Periodenavn ';
        else
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder  and Periodenavn="' . $mode . '";';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectList();
        return $messages;
    }
    function periode($periodenavn)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        if ($periodenavn == "Alle")
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder order by nr;';
        else
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where Periodenavn="' . $periodenavn . '";';
        $db->setQuery((string) $query);
        $messages = $db->loadAssoc();
        return $messages;
    }


    function antall($regnskapsar, $periode, $sort, $desc, $count, $bnt)
    {
        $database = $this->get_database();
        $pernr = $this->periode($periode);
        $bnt1 = $bnt;
        $bnt = $bnt * $count;
        if ($desc != "desc")
            $desc = "";
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        //53770

        //53501
        //3600
        if ($periode == "Alle") {
            if ($regnskapsar != 'Alle')
                $sql = 'select count(*) from ' . $database . 'qo7sn_regn_hist where year(Dato)="' . $regnskapsar .
                    '" order by ' . $sort . ' ;';
            else {
                $sql = 'select count(*) from ' . $database . 'qo7sn_regn_hist ' .
                    ' order by ' . $sort . ' ' . $desc . ';';
            }
        } else {
            if ($regnskapsar == 'Alle')
                $sql = 'select count(*) from ' . $database . 'qo7sn_regn_hist where ' .
                    '  MONTH(Dato)="' . $pernr["nr"] . '" order by ' . $sort . ' ;';
            else
                $sql = 'select count(*) from ' . $database . 'qo7sn_regn_hist where year(Dato)="' . $regnskapsar .
                    '" and MONTH(Dato)="' . $pernr["nr"] . '" order by ' . $sort . ' ;';
        }
        $db->setQuery((string) $sql);
        try {
            return $db->loadResult();
        } catch (Exception $e) {
            echo 'Error fetching database: ' . $e->getMessage() . '<br>';
        }
    }
}
