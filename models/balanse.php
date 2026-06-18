<?php
defined('_JEXEC') or die;

use Dom\Element;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;


class RegnModelBalanse extends ListModel
{
    public function __construct($config = array())
    {
        parent::__construct($config);

        //     // Set the default sorting order and column
        //     $this->setState('list.ordering', 'id');
        //     $this->setState('list.direction', 'ASC');
    }

    function get_database()
    {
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
    function perioder1($mode)
    {

        $database = $this->get_database();

        // $db = $this->getDbo();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        if ($database > '') {
            if ($mode == '0')
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder order by nr ';
            else if ($mode == '1')
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder order by Periodenavn ';
            else
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where Periodenavn="' . $mode . '";';
        } else {
            if ($mode == '0')
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder order by nr ';
            else if ($mode == '1')
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder order by Periodenavn ';
            else
                $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where Periodenavn="' . $mode . '";';
        }

        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        return $messages;
    }

    function startvariable()
    {

        $database = get_database();

        $db = Factory::getDbo();
        $query = 'select *  from ' . $database . 'qo7sn_regn_hist order by ref desc limit 1;';
        $query = $db->getQuery(true);
        $db->setQuery((string) $sql);
        $messages = $db->loadObject();
        if ($messages)
            $histref = $messages->ref;
        else
            $histref = 0;

        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_hist order by Buntnr desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $histbuntnr = $messages->Buntnr;
        else
            $histbuntnr = 0;

        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_hist order by bilag desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $histbilag = $messages->Bilag;
        else
            $histbilag = 0;


        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_trans order by Ref desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transref = $messages->Ref;
        else
            $transref = 0;


        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_trans order by bilag desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transbilag = $messages->bilag;
        else
            $transbilag = 0;

        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_trans order by Buntnr desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transbuntnr = $messages->Buntnr;
        else
            $transbuntnr = 0;

        if ($transbuntnr > $histbuntnr)
            $buntnr = $transbuntnr;
        else
            $buntnr = $histbuntnr;

        if ($transbilag > $histbilag)
            $bilag = $transbilag;
        else
            $bilag = $histbilag;

        if ($histref > $transref)
            $ref = $histref;
        else
            $ref = $transref;

        // Neste sett med varable:
        $obj = [];
        //    $obj = new stdClass();
        $obj['buntnr'] = $buntnr + 1;
        $obj['bilagnr'] = $bilag + 1;
        $obj['ref'] = $ref + 1;

        return $obj;

        //      return json_encode($obj);
    }
    public function hentmal($mode)
    {
        $database = get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_resmal where BR="' . $mode . '" order by nr;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }

    public function sumkto($kto, $per, $ar, $mode)
    {
        $database = get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *   from ' . $database . 'qo7sn_regn_saldo where  kto=' . $kto . ' and periode=' . $per . ' and  ar=' . $ar . '  LIMIT 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadAssoc();
        return $messages;
    }

    public function saldoliste1($mode, $ar, $periode)
    {

        $database = get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_saldo WHERE ar="' . $ar
            . '"  and periode="' . $periode . '"    and resbal="' . $mode . '" order by raplinje;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }

    public function periodenr($periodenavn)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select nr  from ' . $database . 'qo7sn_regn_perioder where Periodenavn="' . $periodenavn . '";';
        $db->setQuery((string) $query);
        $message = $db->loadresult();
        return $message;
    }

    public function firma()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        $message = $db->loadObject();
        return $message;
    }

    public function oppdater_firma($firma)
    {


        $database = $this->get_database();
        $db = $this->getDbo();

        //     $fields = [];
        //     $values = [];

        //     foreach ($firma as $key => $value) {
        //         $fields[] = "$key = ?";
        //         $values[] = $value;
        //     }


        //     $Firmanavn = "Meg";


        //     $db = Factory::getDbo();
        //     $query = $db->getQuery(true);
        //     // ->select('*')
        //     // ->from($db->quoteName('reg100001.qo7sn_regn_firma'))
        //     // ->where($db->quoteName('Firmanavn') . ' = :Firmanavn')
        //     // ->bind(':id', $Firmanavn, \PDO::PARAM_INT);

        //    $query = "select * from reg100001.qo7sn_regn_firma where Firmanavn='Meg' bind(':Firmanavn', 'Meg', \PDO::PARAM_INT);";
        //     // $query = $db->getQuery(true)->select(*)->from(reg100001.qo7sn_regn_firma)->where(Firmanavn='Meg'););
        //     // $query->bind(':param', $value, \PDO::PARAM_STR);
        //     $db->setQuery($query);
        //     $result = $db->loadObject();



        //     $id = 'rr';
        //    // $query = $db->getQuery(true);
        //     $query = " select(' * ') ";
        //     $query += " from($db->quoteName('reg100001.qo7sn_regn_firma'))";
        //     $query += " where($db->quoteName('id') . ' = :id')";
        //     $query += " bind(':id', $id, \PDO::PARAM_INT);";

        //     $db->setQuery($query);


        // $sql = "UPDATE ' . $database . 'qo7sn_regn_firma SET " . implode(", ", $fields) . " WHERE Firmanavn = :Firmanavn";
        // $stmt = $db->prepare($sql);

        // $types = str_repeat("s", count($values)) . "i"; // s = string, i = integer
        // $values[] = $firma->Firmanavn;

        // $stmt->bind_param($types, ...$values);

        // $stmt->execute();








        // $database = $this->get_database();
        // $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar=' . $firma->regnskapsar . ', periode="' . $firma->periode . '"; ';
        $db->setQuery((string) $query);
        $res = $db->execute();
        //  return $message;
    }

    public function historikk($ar)
    {
        $database = get_database();

        //   $db = $this->getDbo();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_hist WHERE YEAR(Dato)=' . $ar;
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }

    public function regnskapsar()
    {
        $database = get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }
    public function perioder($mode, $navn)
    {
        $database = $this->get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        if ($mode == '0')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where nr>0 and nr<13 order by nr ';
        else if ($mode == '1')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder nr>0 and nr<13 order by nr ';
        else if ($mode == '2')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where nr=' . $navn . ';';
        else if ($mode == '3')
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder ;';
        else
            $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where nr>0 and nr<13 and Periodenavn="' . $mode . '";';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectList();
        return $messages;
    }

    public function hentkto()
    {

        $database = $this->get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_kto order by Ktonr;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectlist();
        return $messages;
    }

    public function getListQuery1($h)
    {
        $database = get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select *  from ' . $database . 'qo7sn_regn_hist where belop=' . $h . ' limit 10;';
        $db->setQuery((string) $query);
        $message1 = $db->loadObjectList();
        return $message1;
    }

    public function akkbelop($ar, $periode)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);


        $query = '
            SELECT
            t1.belop,
            t1.saldo,
            t1.periode,
            t1.kto,
            t3.Navn,
            t1.hittil,
            t1.resbal,
            (
   --           SELECT if (t2.belop,SUM(t2.belop),SUM(t2.saldo))
              SELECT sum(t2.saldo)+SUM(t2.belop)
                FROM  ' . $database . 'qo7sn_regn_saldo AS t2
                WHERE t2.periode <= t1.periode AND t2.kto=t1.kto and t1.resbal="B"  and t1.ar=' . $ar . '
            ) AS hittil
            FROM  ' . $database . 'qo7sn_regn_saldo AS t1 
            inner join ' . $database . 'qo7sn_regn_kto t3 on t1.kto=t3.Ktonr  where t3.resbal="B"  order BY t3.Ktonr,t1.periode;';


        /*
                 $query = '
                    SELECT
                    t1.belop,
                    t1.saldo,
                    t1.periode,
                    t1.kto,
                    t3.Navn,
                    t1.hittil,
                    (
                        SELECT (t2.belop+SUM(t2.saldo))
                        FROM  ' . $database . 'qo7sn_regn_saldo AS t2
                        WHERE t2.periode <= t1.periode AND t2.kto=t1.kto and t1.resbal="B"  and t1.ar=' . $ar . '
                    ) AS hittil
                    FROM  ' . $database . 'qo7sn_regn_saldo AS t1 
                    inner join ' . $database . 'qo7sn_regn_kto t3 on t1.kto=t3.Ktonr  where t3.resbal="B"  ORDER BY t3.Ktonr,t1.periode;';
        */

        $db->setQuery((string) $query);
        try {
            $akkliste = $db->loadObjectList();
            //   return $svar;
        } catch (Exception $e) {
            echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
        }





        if ($akkliste)
            foreach ($akkliste as $akk) {

                // $belop = 0;
                // $query = $db->getQuery(true);
                // $query = 'select belop from  ' . $database . 'qo7sn_regn_saldo  where  kto=' . $akk->kto . ' and ar=' . $ar . ' and periode=0;';
                // $db->setQuery((string) $query);
                // try {
                //     $belop = $db->loadresult();
                // } catch (Exception $e) {
                //     echo 'Error get belop ' . $e->getMessage() . '<br>';
                // }

                // if ($akk->periode == 0) {
                //     $akk->hittil = $akk->belop;
                //     $akk->belop = null;
                // }
                $query = $db->getQuery(true);
                if ($akk->hittil) {
                    if ($akk->hittil) {
                        $query = 'update ' . $database . 'qo7sn_regn_saldo set hittil=' . $akk->hittil;

                        if ($akk->periode == 0) {
                            if ($akk->belop)
                                $query .= ', saldo=' . $akk->belop . ' ,hittil=' . $akk->belop . ' belop=null';

                        } else {
                            if ($akk->belop)
                                $query .= ', belop=' . $akk->belop;
                            else
                                $query .= ', saldo=null ';
                            if ($akk->saldo)
                                $query .= ', saldo=' . $akk->saldo;
                            else
                                $query .= ',  saldo=null  ';
                        }



                        $query .= ' where periode=' . $akk->periode . ' and kto=' . $akk->kto . ' and ar=' . $ar . ';';
                        $db->setQuery((string) $query);
                        try {
                            $res = $db->execute();
                        } catch (Exception $e) {
                            echo 'Error oppdat hittil ' . $e->getMessage() . '<br>';
                        }
                    }
                }

                // if ($akk->periode == 0) {
                //     $query = $db->getQuery(true);
                //     $query = 'update ' . $database . 'qo7sn_regn_saldo set saldo=' . $akk->belop
                //         . ' where kto=' . $akk->kto . ' and ar=' . $ar . ' and periode=0' . $akk->periode . ';';
                //     $db->setQuery((string) $query);
                //     try {
                //         $res = $db->execute();
                //     } catch (Exception $e) {
                //         echo 'Error oppdat saldo ' . $e->getMessage() . '<br>';
                //     }

                // }

            }

        return $akkliste;




    }
    public function saldoliste($mode, $ar, $periode)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();

        $query = $db->getQuery(true);
        $query = 'select ar,periode,kto,belop,navn,c.ResBal,a.hittil from ' . $database . 'qo7sn_regn_saldo a '
            . ' INNER join ' . $database . 'qo7sn_regn_regnskapsar b '
            . ' INNER JOIN ' . $database . 'qo7sn_regn_kto c  '
            . ' INNER JOIN  ' . $database . 'qo7sn_regn_perioder d '
            . ' ON a.periode=d.nr and  a.ar=b.regnskapsar AND   a.kto =c.Ktonr '
            . '  WHERE c.ResBal="B"  and a.ar=' . $ar . ' and (a.periode=0 or a.periode=' . $periode . ')'
            . ' ORDER BY b.regnskapsar,c.Ktonr,d.nr ;';

        $db->setQuery((string) $query);
        try {
            $svar = $db->loadAssoclist();
            return $svar;
        } catch (Exception $e) {
            echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
        }




    }


    function regnskapsarlistee()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select regnskapsar from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
        $db->setQuery((string) $query);
        $retur = $db->loadRow(); // Returns 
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

    function regnskapsarliste()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select regnskapsar  from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
        $db->setQuery((string) $query);
        $retur = $db->loadColumn(); // Returns 
        if ($retur) {
            if (count($retur) > 0)
                return $retur;
        } else {
            $year = date("Y");
            //   $this->leggtil_regnskapsar($year);
            $query = 'insert into ' . $database . 'qo7sn_regn_regnskapsar set Regnskapsar=' . $year . ';';
            $db->setQuery((string) $query);
            try {
                $db->execute();
                $query = $db->getQuery(true);
                $query = 'select * from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
                $db->setQuery((string) $query);
                return $db->loadRow(); // Returns 

            } catch (Exception $e) {
                echo 'Error inserting regnskapsar: ' . $e->getMessage();
            }
        }
    }

}