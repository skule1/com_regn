<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

//class AbcController extends BaseController
class RegnControllerAbc extends BaseController
{


    function get_database()
    {
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        while ($database[0] != "r")
            $database = substr($database, 1);
        $database = $database . '.';

        return $database;
    }

    // public function display($cachable = false, $urlparams = array())
    // {
    //     // Logic for the subcontroller
    //     // Default view
    //     $viewName = $this->input->get('view', 'defaultviewname');
    //     $this->input->set('view', $viewName);
    //     echo 'display controllers ';
    //     parent::display($cachable, $urlparams);
    // }

    public function budsj()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $kto = $input->get('kto', 0);
        $ar = $input->get('ar', 0);
        $p = [];
        for ($i = 1; $i < 13; $i++)
            $p[] = $input->get("p" . $i, 0);

        $p1 = $input->get('p1', 0);
        $p2 = $input->get('p2', 0);
        $p3 = $input->get('p3', 0);
        $p4 = $input->get('p4', 0);
        $p5 = $input->get('p5', 0);
        $p6 = $input->get('p6', 0);
        $p7 = $input->get('p7', 0);
        $p8 = $input->get('p8', 0);
        $p9 = $input->get('p9', 0);
        $p10 = $input->get('p10', 0);
        $p11 = $input->get('p11', 0);
        $p12 = $input->get('p12', 0);

        // les hele recorden for å hente feltnavn
        $sql = $db->getQuery(true);
        $sql = 'select * from  ' . $database . 'qo7sn_regn_saldo where kto="' . $kto . '" and ar="' . $ar . '";';
        $db->setQuery((string) $sql);
        $rec = $db->loadObjectList();


        $sql = $db->getQuery(true);

        //     $sql = 'update ' . $database . 'qo7sn_regn_saldo ';
        //     if (is_null($rec[0]->belop))
        //         $sql .= ' set belop=0 ';
        //     else
        //         $sql .= 'set belop=belop+"' . $p1 . '"';
        //     $sql .= ' where kto="' . $kto . '" and ar="' . $ar . '" and periode=1;';
        //     $db->setQuery($sql)->execute();


        //    $sql = 'update ' . $database . 'qo7sn_regn_saldo ';
        //     if (is_null($rec[1]->belop))
        //         $sql .= ' set belop=0 ';
        //     else
        //         $sql .= 'set belop=belop+"' . $p2 . '"';
        //     $sql .= ' where kto="' . $kto . '" and ar="' . $ar . '" and periode=2;';
        //     $db->setQuery($sql)->execute();



        for ($i = 0; $i < 13; $i++) {
            $sql = 'update ' . $database . 'qo7sn_regn_saldo ';
            // if ($p[$i] == "")
            //     $sql .= ' set budsjett=0 ';
            // else {
            $sql .= 'set budsjett="' . $p[$i] . '"';
            // }
            $j = $i + 1;
            $sql .= ' where kto="' . $kto . '" and ar="' . $ar . '" and periode=' . $j . ';';
            $db->setQuery($sql)->execute();
        }









        $sql = 'update ' . $database . 'qo7sn_regn_saldo set budsjett="' . $p1 . '" where kto="' . $p2 . '" and periode=1;';
        $db->setQuery((string) $sql);
        $db->execute();


        $chk = $input->get('chk', 0);
    }


    public function display($cachable = false, $urlparams = [])
    {
        echo 'display views/abc<bt>';
        // $this->input->set('view', 'abc');
        // parent::display($cachable, $urlparams);
    }

    public function add()
    {
        // Logic to add an item
        echo 'add   subcontroller abc ';
        $responseData = 'add   subcontroller abc ';
        echo new JsonResponse($responseData);
        Factory::getApplication()->close();
        //   $this->setRedirect('index.php?option=com_regn&view=abc&layout=edit');
    }

    // Method to save an item
    public function save()
    {
        // Logic to save the item (interact with a model, for example)
        $this->setRedirect('index.php?option=com_regn&view=abc', 'Item saved!');
    }


    public function handleAjax()
    {
        // Get the input from the AJAX request
        $input = Factory::getApplication()->input;
        $param1 = $input->getString('param1', '');
        $param2 = $input->getString('param2', '');

        // Process the data as necessary
        $processedData = 'Received param1 CONTROLLERS: ' . $param1 . ', param2: ' . $param2;

        // Prepare the response data
        $responseData = array(
            'data' => $processedData
        );

        // Send a JSON response back to the client
        echo new JsonResponse($responseData);
        //  echo json_encode($responseData);
        // Stop further execution to prevent Joomla from rendering the full page
        Factory::getApplication()->close();
    }

    public function getData()
    {
        $responseData = 'getData   subcontroller abc ';
        echo new JsonResponse($responseData);
        Factory::getApplication()->close();
        //     echo 'getData in subcontrollers abc';
        Factory::getApplication()->close();
        // return;
        return;


        $db = Factory::getDbo();
        $query = $db->getQuery(true);

        // $columns = ['id', 'beskrivelse', 'dato'];
        // $values = [$db->quote('20'), $db->quote('test'), $db->quote('2022-05-05')];

        // $query
        //     ->insert($db->quoteName('#__regn_bilagsarter'))
        //     ->columns($db->quoteName($columns))
        //     ->values(implode(',', $values));



















        $input = Factory::getApplication()->input;

        // $db = Factory::getDbo();

        $art = $input->getString('art', '');
        $beskrivelse = $input->getString('beskrivelse', '');
        $dato = $input->getString('dato', '');
        $debet = $input->getString('debet', '');
        $kredit = $input->getString('kredit', '');
        $belop = $input->getString('belop', '');
        $tekst = $input->getString('tekst', '');
        //      if ($dato='')  
        //  $dato = '0000-00-00';

        $query = $db->getQuery(true);
        $query = 'select count(*) from #__regn_bilagsarter where id=' . $art . ';';
        // $query = $db
        //     ->getQuery(true)
        //     ->select('COUNT(*)')
        //     ->from($db->quoteName('#__regn_bilagsarter'));
        //     ->where($db->quoteName('name') . " = " . $db->quote($value));
        $db->setQuery($query);
        $res = $db->execute();
        echo '$query1  ' . $query . '<br>res: ' . $res . '<br>';
        // // Reset the query using our newly populated query object.
        // $query = 'insert into  #__regn_bilagsarter ( id,beskrivelse,dato,debet,kredit,belop,tekst) ' .
        //     ' value ("' . $art . '","' . $beskrivelse . '","' . $dato . '","' . $debet . '","' . $kredit . '","' . $belop . '","' . $tekst . '");';
        // // // $query = 'select * from   #__regn_bilagsarter';
        // // $query = 'insert into  #__regn_bilagsarter ( id,beskrivelse,dato) ' .
        // //     ' value ("' . $art . '","' . $beskrivelse . '","' . $dato . '");';

        // echo '$query' . $query . '<br>';


        // $db->setQuery($query);

        // try {
        //     $db->execute();
        //     echo 'Row inserted successfully!';
        // } catch (Exception $e) {
        //     echo 'Error inserting row: ' . $e->getMessage();
        // }



















        // echo 'query: ' . $query . '<br>';
        // $db->setQuery($query);
        // $db->execute();
        //     $db->setQuery($query);
        //     $messages = $db->execute(); //loadObjectList();
        // //    echo json_encode($messages);
        // Check for errors
        // if ($db->getErrorNum()) {
        //     echo 'Error: ' . $db->getErrorMsg();
        // } else {
        //     echo 'Record inserted successfully';
        // }

        // echo 'count: '.$count.'<br>';
        // Set the view format to JSON
        // $this->input->set('view', 'example');
        // $this->input->set('format', 'json');

        // // Call the parent display method to render the view
        // parent::display();
        //      return 'test';
        JFactory::getApplication()->close();
    }

    public function f_art()
    {

        $db    = JFactory::getDBO();
        $sql = $db->getQuery(true);
        // $query = 'select * from #__regn_bilagsarter';
        // $db->setQuery((string) $query);
        // $messages = $db->loadObjectList();
        // echo json_encode($messages);
        //    $result = $conn->query($sql);
        // $temparray1 = array();
        // while ($row = mysqli_fetch_assoc($messages))
        // $temparray1 = $row;
        // echo json_encode($temparray1);

        // $message = json_encode($db->loadObject());
        // $obj3 = json_decode($message);

        //     echo 'count: ' . count($messages).'<br>';
        //     $options  = array();

        //   $result = $db-> loadObjectList();// loadAssocList() 
        //         $row = $result->fetch_array(MYSQLI_ASSOC);
        //     echo json_encode($row);

        // $sql = 'select * from qo7sn_regn_bilagsarter';
        // $db->setQuery((string) $sql);
        // $temparray1 = array();
        //       $result = $db-> loadObjectList(); 
        // while ($row = mysqli_fetch_assoc($result))
        // $temparray1 = $row;
        // echo json_encode($temparray1);


        // $sql = 'select * from #__regn_bilagsarter';
        // $db->setQuery((string) $sql);
        // // echo 'sql: ' . $sql . '<br>';
        // $messages = $db->loadObjectList();
        // echo 'count: ' . count($messages);
        // $row = $messages->fetch_array(MYSQLI_ASSOC);
        // echo json_encode($row);

        // foreach ($messages as $message) {
        //     //                    $options[] = ('select.option', $message->id, $message->beskrivelse);
        //     echo 'id: ' . $message->id . '  ' . $message->beskrivelse . '<br>';
        // }


        //    $options = array_merge(parent::getOptions(), $options);

        //     return $options;







        $input = JFactory::getApplication()->input;
        //  echo 'input passed<br>';
        //  global $hash, $conn;
        // $mode = $input->get('mode',0); 
        $art = $input->get('art', 0);
        $task = $input->get('task', 0);
        $module = $input->get('module', 0);
        $option = $input->get('option', 0);
        $beskrivelse = $input->get('beskrivelse', 0);
        $dato = $input->get('dato', 0);
        $debet = $input->get('debet', 0);
        $kredit = $input->get('kredit', 0);
        $belop = $input->get('belop', 0);
        $tekst = $input->get('tekst', 0);
        echo '$art: ' . $art . '<br>';
        // echo '$task: ' . $task . '<br>';
        // echo '$module: ' . $module . '<br>';
        // echo '$option: ' . $option . '<br>';
        // echo '$dato: ' . $dato . '<br>';
        // echo '$beskrivelse: ' . $beskrivelse . '<br>';
        // echo '$belop: ' . $belop . '<br>';

        //  $sql = $db->getQuery(true);
        // // $query->select('h.greeting, h.params, h.image as image, c.title as category, h.latitude as latitude, h.longitude as longitude')
        // // ->from('#__helloworld as h')
        // // ->leftJoin('#__categories as c ON h.catid=c.id')
        // // ->where('h.id=' . (int)$id);
        // // $db->setQuery((string)$query);
        //   $sql = $db->getQuery(true);
        $sql = 'select * from #__regn_bilagsarter where id="' . $art . '";';
        //  $db->setQuery((string)$sql);
        //  echo 'sql: ' . $sql . '<br>';
        $db->setQuery((string) $sql);
        $messages = $db->loadObjectList();

        //  $result->free_result();        
        //     echo 'count: ' . count($messages) . '<br>';

        // if (count($messages) > 0) {
        //     $sql = 'update #__regn_bilagsarter  set id="' . $art . '",beskrivelse="' . $beskrivelse . '",dato="'
        //         . $dato . '",debet="' . $debet . '",kredit="' . $kredit . '",belop="' . $belop . '",tekst="' . $tekst . '" where id="' . $art . '";';
        //       $db->setQuery((string) $sql);
        //     //    echo 'sql: ' . $sql . '<br>';
        //     /  $result = $conn->query($sql);
        //     $result = $db->execute();     //               loadObjectList(); // loadAssocList() 
        //     //  $row = $result->fetch_array(MYSQLI_ASSOC);
        //     //     echo json_encode($row);
        //     //   $result->free_result();
        //     echo 'Oppdatert';
        // } else {
        //     // $sql = 'insert into  #__regn_bilagsarter  set id=' . $art . ',beskrivelse="' . $beskrivelse . '",dato="'
        //     // . $dato . '",debet="' . $debet . '",kredit="' . $kredit . '",belop="' . $belop . '",tekst="' . $tekst . '";';
        //     $sql = 'insert into  #__regn_bilagsarter ( id,beskrivelse,dato,debet,kredit,belop,tekst) ' .
        //         ' value ("' . $art . '","' . $beskrivelse . '","' . $dato . '","' . $debet . '","' . $kredit . '","' . $belop . '","' . $tekst . '");';
        //     //     echo 'sql: ' . $sql . '<br>';
        //     //    $db->setQuery((string) $sql);
        //     $messages = $db->loadResult();
        //     //     $db->execute(); //            loadObjectList(); 
        //     //     $row = $result->fetch_array(MYSQLI_ASSOC);
        //     //     echo json_encode($row);
        //     //     $result->free_result();
        //     //    echo 'Insert';
        // }
        // JFactory::getApplication()->close();
    }

    function xchk()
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

    function oppdater()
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
        $kto = $input->get('k3', 0);
        $k2 = $input->get('k2', 0);
        $k3 = $input->get('k3', 0);
        $saldo = $input->get('saldo', 0);
        $k4 = $input->get('k4', 0);
        $k5 = $input->get('k5', 0);

        $word = [];


        // if ($chk == 'on')
        //     $chk = 1;
        // else
        //     $chk = 0;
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


            $sql .= ' where ' . $felts[4] . ' = "' . $word[3] . '";';
            $db->setQuery((string) $sql);
            $db->execute();
        }
        echo 'Opdatert konto: '; // . $kto . ' med saldo: ' . $saldo;
        JFactory::getApplication()->close();
    }
}
