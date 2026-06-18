<?php
defined('_JEXEC') or die;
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

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;


class RegnControllerKtoimport extends BaseController
{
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


    function ar()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $ar = $input->get('ar', 0);
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar="' . $ar . '";';
        $db->setQuery((string) $sql);
        return $db->execute();
    }


    function oppdater()
    {

        $database = $this-> get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $chk = $input->get('chk', 0);
        // $kto = $input->get('kto', 0);
        // $kto1 = $input->get('kto1', 0);
        // $saldo = $input->get('saldo', 0);
        // $navn = $input->get('navn', 0);
        // $klasse = $input->get('klasse', 0);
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
        $sql = 'SHOW COLUMNS FROM '. $database .'qo7sn_regn_ktomal;';
        $db->setQuery((string) $sql);
        $results = $db->loadAssocList();
        if ($results) {
            $felts = [];
            foreach ($results as $result)
                $felts[] = $result["Field"];
            //       $kto1 = substr($kto, 0, 4);
            $sql = 'update ' . $database . 'qo7sn_regn_ktomal set ';
            //         $sql .= 'chk=' . $chk . ',  kto="' . $kto1 . '", saldo="' . $saldo . '"';
            for ($i = 0; $i < count($felts); $i++)
                if ($i == 0)
                    $sql .= $felts[$i] . ' = "' . $word[$i] . '"';
                else
                    $sql .= ', ' . $felts[$i] . ' = "' . $word[$i] . '"';


            $sql .= ' where ' . $felts[1] . ' = "' . $word[1] . '";';
            $db->setQuery((string) $sql);
            $db->execute();
        }
        echo 'Opdatert konto: '; // . $kto . ' med saldo: ' . $saldo;
        JFactory::getApplication()->close();
    }
}
    // $obj = (object) [
    //     '.$felt[0].'   => $kto,
    //      '.$felt[1].'   => $kto,
    //      '.$felt[2].'   => $kto,
    //     ''
    //     'name' => 'Updated name'
    // ];

    // $db->updateObject('#__mytable', $obj, 'id');




    //             try {
    //                 $result = $db->loadResult();
    //                 $sql = 'update ' . $database . 'qo7sn_regn_ktomal set 
    //             $db->setQuery((string) $sql);
    //             $result = $db->loadResult();
    //             } catch (Exception $e) {
    //                 echo 'Error inserting row: ' . $e->getMessage();
    //             }
    //         }
    //         //     JFactory::getApplication()->close();
    //         // }


    //         // function nypost()
    //         // {
    //         //     $database = get_database();
    //         //     $db = Factory::getDbo();
    //         //     $input = Factory::getApplication()->input;
    //         //     $kto = $input->get('kto', 0);
    //         //     $navn = $input->get('navn', 0);
    //         //     $klasse = $input->get('klasse', 0);
    //         //     // $app = Factory::getApplication();
    //         //     // echo "ktoimport controller; ".$kto.'|'.$navn.'|'.$klasse;
    //         //     // $app->close(); // IMPORTANT for AJAX


    //         //     $sql = $db->getQuery(true);
    //         //     $sql = 'select * from  ' . $database . 'qo7sn_regn_saldo where kto=' . $kto;
    //         //     $db->setQuery((string) $sql);
    //         //     try {
    //         //         $result = $db->loadObject();
    //         //         return $result;
    //         //     } catch (Exception $e) {
    //         //         echo 'Error inserting row: ' . $e->getMessage();
    //         //     }
    //         //     JFactory::getApplication()->close();
    //     }
