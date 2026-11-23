<?php
defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;

class RegnModelSaldoliste extends ListModel
{

    function firma()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            return $db->loadObject(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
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

    function regnskapsarliste()
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_regnskapsar where regnskapsar!="Alle år" order by regnskapsar desc;';
        $db->setQuery((string) $query);
        try {
            $retur = $db->loadColumn(); // Returns 
            return $retur;
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    public function kontoer()
    {

        $db = JFactory::getDBO();
        $query = $db->getQuery(true);
        //       $query = 'select * from qo7sn_regn_kto where Ktonr=' . $_GET["ktonr"] . ' order by Ktonr';
        $query = 'select * from qo7sn_regn_kto  order by Ktonr';
        $db->setQuery((string) $query);
        try {
            $res = $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }

    public function oppdater_firma4($firma)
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
        //     $query = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar=' . $firma->regnskapsar . ', periode="' . $firma->periode . '"; ';
        $query = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar="' . $firma->regnskapsar . '", konfig="' . $firma->konfig . '"; ';
        $db->setQuery((string) $query);
        try {
            $ret = $db->execute();
            return $ret;
        } catch (Exception $e) {
            echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
        }
    }





    function oppdater_firma($firma)
    {

        $database = $this->get_database();
        $db = $this->getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_firma set firmanavn="' . $firma->firmanavn . '"
            , postnr="' . $firma->postnr . '"
            , poststed="' . $firma->poststed . '"
            , regnskapsar="' . $firma->regnskapsar . '"
            , epost="' . $firma->epost . '"
            , telefon="' . $firma->telefon . '"
            , adresse="' . $firma->adresse . '"
            , regnskapsmal="' . $firma->regnskapsmal . '"
            , kontomal="' . $firma->kontomal . '"
            , kontomal="' . $firma->kontomal . '"
            , kontaktperson="' . $firma->kontaktperson . '"
            ,konfig=\''. $firma->konfig. '\';';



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







    public function saldoliste($ar)
    {


        $database = $this->get_database();
        $db = $this->getDbo();
        $query = 'SELECT  a.saldo,ar,periode,kto,a.belop,c.navn,c.resbal  FROM '.$database.'qo7sn_regn_saldo a left   join   '.$database.'qo7sn_regn_kto c  ON a.kto=c.ktonr where ar='.$ar.'  ORDER BY kto,periode;';

        $db->setQuery((string) $query);
        try {
            $ret = $db->loadObjectList();
            return $ret;
        } catch (Exception $e) {
            echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
        }
    }









    // $database = $this->get_database();
    // $db = $this->getDbo();
    // $query = 'SHOW COLUMNS FROM ' . $database . 'qo7sn_regn_saldo LIKE "saldo";';
    // $db->setQuery($query);
    // $column = $db->loadObject();

    // // If the column is null, it doesn't exist—so create it
    // if (!$column) {
    //     $alterQuery = 'ALTER TABLE ' . $database . 'qo7sn_regn_saldo ADD saldo Decimal(20,2) NULL AFTER belop;';
    //     $db->setQuery($alterQuery);
    //     $db->execute();
    //     echo "Column created!";
    // } else {
    //     echo "Column already exists.";
    // }



    //     $query = $db->getQuery(true);
    //     $query = 'select a.saldo,ar,periode,kto,a.belop,navn,c.resbal from ' . $database . 'qo7sn_regn_saldo a '
    //         //    $query = 'select * from ' . $database . 'qo7sn_regn_saldo a '
    //         . ' INNER join ' . $database . 'qo7sn_regn_regnskapsar b '
    //         . ' INNER JOIN ' . $database . 'qo7sn_regn_kto c  '
    //         . ' INNER JOIN  ' . $database . 'qo7sn_regn_perioder d '
    //         . ' ON a.periode=d.nr and  a.ar=b.regnskapsar AND   a.kto =c.Ktonr where a.ar=' . $ar
    //         . ' ORDER BY b.regnskapsar,c.Ktonr,d.nr ;';

    //     $db->setQuery((string) $query);
    //     try {
    //         $ret = $db->loadObjectList();
    //         return $ret;
    //     } catch (Exception $e) {
    //         echo 'Error generer saldoliste ' . $e->getMessage() . '<br>';
    //     }
    // }

    public function arliste()
    {
        $db = JFactory::getDBO();

        $query = $db->getQuery(true);
        $query = 'select * from qo7sn_regn_saldo WHERE ar=' . $ar . ' AND kto=' . $kto . ' ORDER BY periode;';
        $message = $db->loadObjectlist();
        try {
            return $db->loadObjectList();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        }
    }
}
