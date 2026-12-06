<?php
defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Filesystem\File;

class RegnModelKonto extends ListModel
{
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

    function kontotyper()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();

        // oppretter tabell hvis den ikke  finnes:
        $sql = "CREATE TABLE IF NOT EXISTS " . $db->quoteName($database . "qo7sn_regn_ktotyper") . " (" . $db->quoteName('kontotype') . " VARCHAR(50) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $db->setQuery($sql);
        $db->execute();

        $columns = $db->getTableColumns($database . 'qo7sn_regn_kto');
        if (array_key_exists('kontotype', $columns)) {


            // henter kontotyper som er i kotntotype tabellen:
            $query = $db->getQuery(true);
            $query = 'select kontotype, count(*) as count from ' . $database . 'qo7sn_regn_kto group by kontotype order by kontotype';
            $db->setQuery((string) $query);
            try {
                //      $kontotyper = $db->loadAssocList();
                $kontotyper1 = $db->loadObjectList();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }

            foreach ($kontotyper1 as $kontotype) {
                $sql = "ALTER TABLE " . $db->quoteName($database . "qo7sn_regn_kto") . " ADD COLUMN IF NOT EXISTS " . $db->quoteName('kontotype') . " VARCHAR(50) DEFAULT '';";
                $db->setQuery($sql);
                try {
                    $db->execute();
                } catch (Exception $e) {
                    echo 'Error alter table: ' . $e->getMessage() . '<br>';
                }
            }
            //Henter kontotyper som er i kotntype tabellen:
            $query = $db->getQuery(true);
            $query = 'select kontotype  from ' . $database . 'qo7sn_regn_ktotyper;';
            $db->setQuery((string) $query);
            try {
                //      $kontotyper = $db->loadAssocList();
                $kontotyper = $db->loadObjectList();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }

            return $kontotyper;
        } else {
            $sql = "ALTER TABLE " . $db->quoteName($database . "qo7sn_regn_kto") . " ADD COLUMN IF NOT EXISTS " . $db->quoteName('kontotype') . " VARCHAR(50) DEFAULT '';";
            $db->setQuery($sql);
            try {
                $db->execute();
            } catch (Exception $e) {
                echo 'Error alter table: ' . $e->getMessage() . '<br>';
            }
        }
    }

    public function rapmal()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_resmal  order by nr;';
        $db->setQuery($query);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            return false;
        }
    }

    public function lagre()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $input = Factory::getApplication()->input;
        $kontotype = $input->get('kontotype', 0);
        $select = $db->getQuery(true);
        $select = 'insert into ' . $database . 'qo7sn_regn_ktotyper (navn) values ("' . $kontotype . '");';
        $db->setQuery($select);

        try {
            $db->execute();
            return true;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            return false;
        }
    }


    function kto_to_csv()
    {

        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        $path = JPATH_ROOT . '/konto.csv';
        $kontoer = $this->kontoer('');

        $linje = "";
        echo "<br>";
        // foreach ($kontoer as $konto) {
        foreach ($kontoer[0] as $key => $value)
            $linje = $linje . $key . '; ';


        echo $linje . '<br>';

        if (!File::exists($path)) {
            File::write($path, $linje . "\n");
        } else {
            // Append line to file
            file_put_contents($path, $linje . "\n", FILE_APPEND);
        };






        foreach ($kontoer as $konto) {

            $linje = "";
            foreach ($konto   as $key => $value)
                $linje = $linje . $value . '; ';


            if (!File::exists($path)) {
                File::write($path, $linje . "\n");
            } else {
                // Append line to file
                file_put_contents($path, $linje . "\n", FILE_APPEND);
            }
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

    function bilagsposter($ktonr, $regnskapsar, $periode, $antall, $search1, $search2, $kategori)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);

        if ($search1) {
            if ($kategori == "frisok") {
                //               $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") order by Dato limit ' . $antall . ';';
                $query = 'select * from ' . $database . 'qo7sn_regn_hist where  (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") order by Dato limit ' . $antall . ';';
            } else  if ($kategori == "belop")
                $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and belop=' . $search1 . ' order by Dato limit ' . $antall . ';';
            else  if ($kategori == "belop intervall")
                $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and (belop>=' . $search1 . ' and belop<=' . $search2 . ') order by Dato limit ' . $antall . ';';
        } else {


            if ($regnskapsar == 'Alle år') {
                if ($periode == 0)
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ')  order by Dato  limit ' . $antall . ';';
                else
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ')  and month(Dato)=' . $periode . ' order by Dato limit ' . $antall . ';';
            } else {
                if ($periode == 0)
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and year(Dato)=' . $regnskapsar . ' order by Dato  limit ' . $antall . ';';
                else
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and year(Dato)=' . $regnskapsar . ' and month(Dato)=' . $periode . ' order by Dato limit ' . $antall . ';';
            }
        }
        $db->setQuery((string) $query);
        try {
            $ret1 =     $db->loadObjectList();

            return $ret1;
        } catch (Exception    $e) {
            echo '<br>Error generer info_poster: ' .    $e->getMessage() . '<br>';
        }
    }

    function feltnavn()
    {
        // Get the database object
        $db = $this->getDbo();
        $database = $this->get_database();
        $query = $db->getQuery(true);
        $query = ' SHOW COLUMNS FROM ' . $database . 'qo7sn_regn_kto;';
        $db->setQuery((string) $query);
        $feltnavn = $db->loadObjectList();
        return $feltnavn;
    }

    function  info_poster($ktonr, $regnskapsar, $periode, $antall, $search1,  $search2, $kategori)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query1 = $db->getQuery(true);
        $query2 = $db->getQuery(true);

        if ($search1) {
            if ($kategori == "frisok") {
                $query = 'select count(*) as cnt from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") order by Dato limit ' . $antall . ';';
                $query1 = 'select count(belop) as debet from ' . $database . 'qo7sn_regn_hist where  debet=' . $ktonr . ' and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") ;';
                $query2 = 'select count(belop) as kredit from ' . $database . 'qo7sn_regn_hist where  kredit=' . $ktonr . ' and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") ;';
            } else  if ($kategori == "belop")
                $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and belop=' . $search . ' order by Dato limit ' . $antall . ';';
        } else {
            if ($regnskapsar == 'Alle år') {
                if ($periode == 0)
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ')  order by Dato  limit ' . $antall;
                else
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ')  and month(Dato)=' . $periode . ' order by Dato limit ' .     $antall . ';';
            } else {
                if ($periode == 0)
                    $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and year(Dato)=' . $regnskapsar . ' order by Dato  limit ' . $antall . ';';
                else
                    //           $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and year(Dato)=' . $regnskapsar . ' and month(Dato)=' . $periode . ' order by Dato limit ' . $antall;
                    $query = 'select count(*) as cnt from ' . $database . 'qo7sn_regn_hist where (debet=' . $ktonr . ' or kredit=' . $ktonr . ') and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") ;';
            }
        }
        $query1 = 'select count(belop) as debet from ' . $database . 'qo7sn_regn_hist where  debet=' . $ktonr . ' and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") ;';
        $query2 = 'select count(belop) as kredit from ' . $database . 'qo7sn_regn_hist where  kredit=' . $ktonr . ' and (Tekst like "%' . $search1 . '%"  or kontoinfo like "%' . $search1 . '%") ;';

        //         // echo '<br>'.$query.'<br>';
        //         // die();

        $db->setQuery((string) $query);
        try {
            $cnt = $db->loadresult();
        } catch (Exception $e) {
            echo 'Error generer kontoposter ' . $e->getMessage() . '<br>';
        }



        $db->setQuery((string) $query1);
        try {
            $debet = $db->loadresult();
        } catch (Exception $e) {
            echo 'Error generer kontoposter ' . $e->getMessage() . '<br>';
        }

        $db->setQuery((string) $query2);
        try {
            $kredit = $db->loadresult();
        } catch (Exception $e) {
            echo 'Error generer kontoposter ' . $e->getMessage() . '<br>';
        }
        return (object) ['debet' => $debet, 'kredit' => $kredit, 'cnt' => $cnt];
    }

    function poster($ktonr, $regnskapsar, $periode, $sort, $retning)
    {

        $database = $this->get_database();
        $db = JFactory::getDBO();

        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_perioder where periodenavn="' . $periode . '"';

        $db->setQuery((string) $query);
        try {
            $periodenr = $db->loadResult();
        } catch (Exception $e) {
            echo 'Error periodenavn: ' . $e->getMessage() . '<br>';
        }



        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist where (debet="' . $ktonr . '"  or kredit="' . $ktonr . '")';
        if (substr($regnskapsar, 0, 4) !== "Alle")
            $query .= ' and  year(dato)="' . $regnskapsar . '"';
        if (substr($periode, 0, 4) !== "Alle")
            $query .= ' and month(dato)="' . $periodenr . '"';
        $query .= ' order by ' . $sort;
        if ($retning == "opp")
            $query .= ' desc ';
        $query .= ';';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function kontoer($mode)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        if ($mode == '')
            $query = 'select * from ' . $database . 'qo7sn_regn_kto  order by Ktonr';
        else
            $query = 'select * from ' . $database . 'qo7sn_regn_kto where resbal="' . $mode . '"  order by Ktonr';

        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function firma()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma ;';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObject();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function perioder()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_perioder  order by nr;';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function regnskapsars()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadColumn();
            return $res;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function saldoliste($ar, $mode)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();

        $query = $db->getQuery(true);
        $query = 'select ar,periode,kto,belop,navn,a.saldo,budsjett,hittil,budsjett_hittil from ' . $database . 'qo7sn_regn_saldo a '
            . ' INNER join ' . $database . 'qo7sn_regn_regnskapsar b '
            . ' INNER JOIN ' . $database . 'qo7sn_regn_kto c  '
            . ' INNER JOIN  ' . $database . 'qo7sn_regn_perioder d '
            . ' ON a.periode=d.nr and  a.ar=b.regnskapsar AND   a.kto =c.Ktonr '
            . ' where a.ar=' . $ar;
        if (($mode == "B") or ($mode == "R"))
            $query .= ' and a.resbal="' . $mode . '"';
        $query .= ' ORDER BY b.regnskapsar,c.Ktonr,d.nr ;';

        $db->setQuery((string) $query);
        try {
            return $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
        }
    }

    public function arliste()
    {
        $db = JFactory::getDBO();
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


    function kontoposter($ktonr)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist where  debet=' . $ktonr . ' or  kredit=' . $ktonr . ' order by year(dato),month(dato) limit 10;';
        $db->setQuery((string) $query);
        try {
            $ret = $db->loadObjectList();
            return $ret;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }


    public function updateFirma1($firma)
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . json_encode($firma->konfig) . '\';';
        $db->setQuery((string) $query);
        try {
            $ret = $db->execute();
            return $ret;
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }




















        // $obj = (object) $firma;
        // // $db->setQuery((string) $query);
        // try {
        //     $ret =      $db->updateObject('qo7sn_regn_firma', $obj, 'id', true);

        //     return $ret;
        // } catch (Exception $e) {
        //     echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        // }
        // // $db->updateObject(
        // //     $database . 'qo7sn_regn_firma',
        // //     $firma,
        // //     1

        // // );

        // return true;
    }




    public function updateFirma($firma)
    {
        $db = $this->getDatabase();
        $database = $this->get_database();
        try {



            $db->updateObject(
                'qo7sn_regn_firma',
                $firma,
                'id',
                true
            );

            return true;
        } catch (\RuntimeException $e) {

            $this->setError($e->getMessage());

            return false;
        }
    }
}
