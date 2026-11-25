<?php
// namespace Regn\Component\Regn\Site\Model;
defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;

class RegnModelRegistrering extends ListModel
{

    /*
loadResult() : single value from one resourcebundle_get_error_code
loadRow() : Single record use index id   (returns an indexed array from a single record in the table:)
() : Single record  use fieldname      (returns an associated array from a single record in the table:)
loadObject() : php object (loadObject returns a PHP object from a single record in the table:)
loadColumn() : all records from a singel coloumn (returns an indexed array from a single column in the table:)
loadColumn($index)  : all records from multiple records (returns an indexed array from a single column in the table:)
loadRowList() : (returns an indexed array of indexed arrays from the table records returned by the query:)
loadAssocList()  :  ( returns an indexed array of associated arrays from the table records returned by the query:)
loadAssocList($key) :  (returns an associated array - indexed on 'key' - of associated arrays from the table records returned by the query:)
loadAssocList($key, $column) :  ( returns an associative array, indexed on 'key', of values from the column named 'column' returned by the query:)
loadObjectList()  :  (returns an indexed array of PHP objects from the table records returned by the query:)
loadObjectList($key) :  (returns an associated array - indexed on 'key' - of objects from the table records returned by the query:)
https://docs.joomla.org/Special:MyLanguage/Selecting_data_using_JDatabase 
*/

    function get_database()
    {
        global $model;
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


    public function firma()
    {
        $session = Factory::getSession();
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
    public function oppdater_firmakonfig($firmakonfig)
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . json_encode($firmakonfig) . '\';';
        $db->setQuery((string) $query);
        try {
            $db->execute(true); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function startvariable($ar)
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist order by ref desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $histref = $messages->ref;
        else
            $histref = 0;

        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist order by Buntnr desc limit 1;';
        $db->setQuery((string) $query);

        $messages = $db->loadObject();
        if ($messages)
            $histbuntnr = $messages->buntnr;
        else
            $histbuntnr = 0;

        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist where YEAR(dato)=' . $ar . ' order by bilag desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $histbilag = $messages->bilag;
        else
            $histbilag = 0;


        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_trans order by ref desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transref = $messages->ref;
        else
            $transref = 0;


        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_trans order by ref desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transbilag = $messages->bilag;
        else
            $transbilag = 0;


        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_trans order by Buntnr desc limit 1;';
        $db->setQuery((string) $query);
        $messages = $db->loadObject();
        if ($messages)
            $transbuntnr = $messages->buntnr;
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


    public function __construct($config = array())
    {
        parent::__construct($config);

        //     // Set the default sorting order and column
        //     $this->setState('list.ordering', 'id');
        //     $this->setState('list.direction', 'ASC');
    }
    function sistepost()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_trans order by ref desc limit 1;';
        $db->setQuery((string) $query);
        $message1 = $db->loadObject();
        if (!$message1) {
            $firma = $this->firma();
            $ar = $firma->regnskapsar;
            if ($ar == 'Alle') {
                $firma->regnskapsar = date("Y");
                $this->oppdater_regnskapsar($firma->regnskapsar);
                $ar = $firma->regnskapsar;
            }
            $query = $db->getQuery(true);
            $query = 'select * from ' . $database . 'qo7sn_regn_hist where YEAR(dato)=' . $ar . ' order by ref desc limit 1;';
            $db->setQuery((string) $query);
            $message1 = $db->loadObject();
        }

        //        return $message1;
        return json_encode($message1);
    }

    // function regnskapsar()
    // {
    //     $db = $this->getDbo();
    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_firma;';
    //     $db->setQuery((string) $query);
    //     $message = $db->loadObject();
    //     // return 'GGGGGGGGGGGGG';//$message->ref;
    //     // echo 'GGGGGGGGGGGGG';//$message->ref;
    //     // //      return json_encode($message);
    //    return $message;
    // }
    // function oppstartvar()
    // {
    //     $obj = [];

    //     $db = $this->getDbo();

    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_trans order by bilag desc limit 1;';
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject();
    //     if ($res)
    //         $transbilag = $db->loadObject()->bilag;
    //     else
    //         $transbilag = 0;

    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_hist order by bilag desc limit 1;';
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject();
    //     if ($res)
    //         $histbilag = $db->loadObject()->bilag;
    //     else
    //         $histbilag = 0;

    //     if ($transbilag > $histbilag)
    //         $sistebilag = $transbilag;
    //     else
    //         $sistebilag = $transbilag;


    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_trans order by ref desc limit 1;';  //Buntnr
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject()->ref;
    //     if ($res)
    //         $transref = $db->loadObject()->ref;
    //     else
    //         $transref = 0;

    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_hist order by ref desc limit 1;';//Buntnr
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject();
    //     if ($res)
    //         $histref = $db->loadObject()->ref;
    //     else
    //         $histref = 0;

    //     if ($transref > $histref)
    //         $sisteref = $transref;
    //     else
    //         $sisteref = $histref;

    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_trans order by Buntnr desc limit 1;';
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject();
    //     if ($res)
    //         $transbuntnr = $db->loadObject()->Buntnr;
    //     else
    //         $transbuntnr = 0;

    //     $query = $db->getQuery(true);
    //     $query = 'select *  from qo7sn_regn_hist order by Buntnr desc limit 1;';
    //     $db->setQuery((string) $query);
    //     $res = $db->loadObject();
    //     if ($res)
    //         $histbuntnr = $db->loadObject()->Buntnr;
    //     else
    //         $histbuntnr = 0;

    //     if ($transbuntnr > $histbuntnr)
    //         $sistebunt = $transbuntnr;
    //     else
    //         $sistebunt = $transbuntnr;

    //     $obj['bilag'] = $sistebilag;
    //     $obj['bunt'] = $sistebunt;
    //     $obj['ref'] = $sisteref;

    //     return $obj;
    //     //    return json_encode($obj);
    // }


    function transer($regnskapsar)
    {
        // $db = $this->getDbo();
        // $query = $db->getQuery(true);
        // $query = 'select ref as ref from qo7sn_regn_hist where YEAR(dato) ='.$regnskapsar.' order by ref desc limit 1;';
        // $db->setQuery((string) $query);
        // try {
        //     return $db->loadObject(); // Returns 
        // } catch (RuntimeException $e) {
        //     return []; // Handle database errors gracefully
        // };







        // $query = 'select *  from qo7sn_regn_trans order by ref;';
        // $db->setQuery((string) $query);
        // try {
        //     $liste = $db->loadObjectlist(); // Returns 
        // } catch (RuntimeException $e) {
        //     return []; // Handle database errors gracefully
        // }


        // foreach ($liste as $list){
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_trans order by ref;';
        $db->setQuery((string) $query);

        try {
            return $db->loadObjectlist(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function regnskapsarliste()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_regnskapsar order by regnskapsar desc;';
        $db->setQuery((string) $query);
        try {
            return $db->loadColumn(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function kontoer()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_kto order by Ktonr;';
        $db->setQuery((string) $query);
        try {
            return $db->loadObjectlist(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function oppdater_regnskapsar($ar)
    {
        //  $session = Factory::getSession();
        $database = $this->get_database();

        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            $firma = $db->loadObject(); // Returns 
            $firma->regnskapsar = $ar;
            $konfig = json_decode($firma->konfig);
            $konfig->ar = $ar;
            $firma->konfig = json_encode($konfig);

            $query = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar="' . $ar . '" , konfig=\'' . $firma->konfig . '\';';
            try {
                $firma = $db->execute(true); // Returns 

            } catch (RuntimeException $e) {
                return 'feil oppdatering firmareg';
            }
        } catch (RuntimeException $e) {
            return  'feil oppdatering firmareg';
        }
    }

    function regnskapsar()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select regnskapsar from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            return $db->loadObject(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }
    public function getListQuery1($h)
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_hist where belop=' . $h . ' limit 10;';
        $query = 'select * from qo7sn_regn_hist where belop=' . $h . ' limit 10;';
        $db->setQuery((string) $query);
        $message1 = $db->loadObjectList();
        return $message1;
    }

    function f_ktoinfo()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        global $hash, $conn;
        $kto = $_POST['kto'];
        $dato = $_POST['dato'];
        // echo 'kto ' . $kto . '  dato ' . $dato . '<br>';
        /*
                                                                    //   echo $kto.'  '.$dato.'  '.$periode.'<br>';;
                                                                       if ($dato=='' and $kto=='')
                                                                       exit("Ugyldig dato og konto");
                                                                       if ($dato=='')
                                                                       exit("Ugyldig dato");
                                                                       if ($kto=='')
                                                                       exit("Ugyldig  konto");     
                                                                       */

        if (!$dato == '') {
            $i = strpos($dato, '-',);
            $j = strpos($dato, '-', $i + 1);
            $periode = substr($dato, $i + 1, $j - $i - 1);
            //	echo 'periode1: '.$periode.'<br>';
            //echo 'feil';
            //	else

            //	echo 'kto: '.$kto.'  dato: '.$dato.'<br>';
            $i = strpos($dato, "-");
            $j = strpos($dato, "-", $i + 1);
            //		echo '$i: '.$i.' $j: '.$j.'<br>';
            if ($i == 4) {
                $periode = substr($dato, $i + 1, 2);
                $arstall = substr($dato, 0, 4);
            } else {
                $periode = substr($dato, $i + 1, $j - $i - 1);
                $arstall = substr($dato, $j + 1, 4);
            };
            $query = 'select * from ' . $database . 'qo7sn_regn_saldo WHERE ar=' . $arstall . ' AND periode=' . $periode . ' AND kto=' . $kto . ';';
            $result = $conn->query($query);

            if ($result->num_rows != 0) {
                //	echo 'dato: '.$dato.'  kto: '.$kto.' Årstall: '.$arstall.' Periode: '.$periode.' $i: '.$i.' $j: '.$j.'<br>';
                $sql = 'SELECT SUM(a.belop) as hittil,SUM(a.budsjett) as sumbudsj,c.Ktonr,b.budsjett,c.Navn,b.belop,a.resbal,a.periode, proc_periode(a.periode) ' .
                    'FROM ' . $database . 'regn_saldo AS a INNER JOIN ' . $database . 'regn_saldo AS b,' . $database . 'regn_kto AS c ' .
                    ' WHERE c.Ktonr=' . $kto . ' and a.ar=' . $arstall . ' AND a.kto=' . $kto . ' AND a.periode<=' . $periode . ' and b.ar=' . $arstall . ' AND b.kto=' . $kto . ' AND b.periode=' . $periode . ';';
                //$sql = 'SELECT SUM(belop) as a FROM ' . $database . 'regn_saldo WHERE ar='.$arstall.' AND kto='.$kto.' AND periode<'.$periode.';';
                //	echo 'sql2: ' . $sql . '<br>';
                // }}
                // function dddf()
                // {		{	
                /*
                                                                                                                                                $sql = 'select * from 	' . $hash . 'regn_kto_hittil_budsjett AS info INNER JOIN ' . $hash . 'regn_kto AS kto ON kto.Ktonr=info.Ktonr  where info.Ktonr=' . $kto . ' and info.arstall=' . substr($dato, $j + 1, 4) . ' and info.periode=' . $periode . ';';
                                                                                                                                                //$sql= 'select * from 	'.$hash.'regn_kto_hittil_budsjett AS info INNER JOIN '.$hash.'regn_kto AS kto ON kto.Ktonr=info.Ktonr  where info.Ktonr='.$kto.' and info.arstall=2015 and info.periode='.$periode.';';
                                                                                                                                                //	echo 'sql1: '.$sql.'<br>';
                                                                                                                                        echo '*****************'.$sql.'<br>';
                                                                                                                                        */
                $result = $conn->query($sql);
                /*	if ($result->num_rows == 0) {
                                                                                                                                                               $sql = 'select * from 	' . $hash . 'regn_kto AS info  where info.Ktonr=' . $kto . ';';
                                                                                                                                                               $result = $conn->query($sql);

                                                                                                                                                               //	echo '    sql: '.$sql.'<br>';
                                                                                                                                                           }
                                                                                                                                                           ;
                                                                                                                                                       */
            } else {
                $query = 'select * from ' . $database . 'qo7sn_regn_kto AS info  where info.Ktonr=' . $kto . ';';
                $result = $conn->query($query);
            }
        } else {
            $query = 'select * from ' . $database . 'qo7sn_regn_kto AS info  where info.Ktonr=' . $kto . ';';
            $result = $conn->query($query);
        }
        $row = $result->fetch_array(MYSQLI_ASSOC);
        echo json_encode($row);
        //$result->free_result();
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
        $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_perioder where Periodenavn="' . $periodenavn . '";';
        $db->setQuery((string) $query);
        $messages = $db->loadAssoc();
        return $messages;
    }

    function hent_bilagsart($art)
    {
        $database = $this->get_database();
        $db = $this->getDbo();
        $query = $db->getQuery(true);
        $query = ' SELECT * FROM ' . $database . 'qo7sn_regn_bilagsarter;';
        $db->setQuery((string) $query);
        $messages = $db->loadObjectList();
        return $messages;
    }

    
function convertToNok(float $amount, string $from): float
{
    $from = strtoupper($from);
    if ($from === 'NOK') {
        return round($amount, 2);
    }

    $url = "https://api.frankfurter.dev/v1/latest?base={$from}&symbols=NOK";

    $ctx = stream_context_create(['http' => ['timeout' => 5]]);
    $json = @file_get_contents($url, false, $ctx);
    if ($json === false) {
        throw new RuntimeException('Could not fetch exchange rate');
    }

    $data = json_decode($json, true);
    if (!isset($data['rates']['NOK'])) {
        throw new RuntimeException('NOK rate not found');
    }

    return round($amount * $data['rates']['NOK'], 2);
}
}
