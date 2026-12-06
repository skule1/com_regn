<?php

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

// $bank_bilagsart =6;
// global $bank_bilagsart

class RegnControllerRegistrering extends BaseController
{

    /**
     * Converts an amount from one currency to another using free live exchange rates.
     *
     * @param float  $amount The value to convert.
     * @param string $from   ISO 4217 base currency code (e.g., 'USD').
     * @param string $to     ISO 4217 target currency code (e.g., 'EUR').
     * @return float|false   The converted amount or false on failure.
     */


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
    function convertCurrency()
    {


        $input = Factory::getApplication()->input;
        $amount = $input->get('belop', 0);
        $from = $input->get('inn', 0);
        $to = "NOK";


        $ret = $this->convertToNok($amount,  $from);

        // Using open.er-api.com (free, no API key required for standard usage)
        //$url = "https://open.er-api.com/v6/latest/{$from}";

        // $ch = curl_init();
        // curl_setopt_array($ch, [
        //     CURLOPT_URL            => $url,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_TIMEOUT        => 10,
        //     CURLOPT_FOLLOWLOCATION => true,
        // ]);

        // $response = curl_exec($ch);
        // $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        // curl_close($ch);

        // if ($httpCode !== 200 || !$response) {
        //     return false;
        // }

        // $data = json_decode($response, true);

        // // Verify API success status and check if target rate exists
        // if (!isset($data['result']) || $data['result'] !== 'success' || !isset($data['rates'][$to])) {
        //     return false;
        // }

        $retobj = [];
        $retobj["innbelop"] = $amount;
        // $rate = $data['rates'][$to];
        // $ret = (float)$amount * $rate;
        //   $ret=json_encode($amount * $rate);
        $retobj["belop"] = $ret;
        $retobj["valuta"] = $from;
        $r = json_encode($retobj);

        echo $r;

        JFactory::getApplication()->close();
    }

    function f_currencyA()
    {
        $input = Factory::getApplication()->input;
        $belop = $input->get('belop', 0);
        $curr = $input->get('inn', 0);
        // $inn = $_POST['inn'];
        // $ut = $_POST['ut'];
        // $belop = $_POST['belop'];
        //echo $inn.' : '.$ut.' : '.$belop;
        global $hash, $conn;
        $key = '0e47c9534f62f4c54b2ef46b';
        $from_currency =       $curr; //'DKK';
        //$my_var = file_get_contents('https://v6.exchangerate-api.com/v6/'.$key.'/latest/'.$from_currency.');
        //$url='https://v6.exchangerate-api.com/v6/'.$key.'/latest/'.$from_currency;
        //echo $url.'<br>';
        $my_var = file_get_contents('https://v6.exchangerate-api.com/v6/' . $key . '/latest/' . $from_currency);
        //echo $my_var;
        $gg = json_decode($my_var);
        //echo '<br><bt>'.$gg;
        $tt = $gg->conversion_rates;
        $hh = $tt->NOK;
        echo $hh * $belop;
    }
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

    function listart()
    {
        $session = Factory::getSession();
        //  $value = $session->get('klient');

        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $art = $input->get('art', 0);
        $sql = $db->getQuery(true);
        $sql = 'select * from 	' . $database . 'qo7sn_regn_bilagsarter;';
        $db->setQuery((string) $sql);
        try {
            $result = $db->loadObjectlist();
            echo json_encode($result);
            // echo 'Row inserted successfully!';
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }
        JFactory::getApplication()->close();
    }
    function hentart1()
    {
        $input = Factory::getApplication()->input;
        $a = $input->get('a', 0);
        $b = $input->get('b', 0);
        $a = $input->getString('a', '');
        $b = $input->getString('b', '');
        $art = $input->get('art', 0);
        $art = $input->getString('art', '');
    }

    function hentart()
    {
        $input = Factory::getApplication()->input;
        $art = $input->get('art', 0);
        // $art = $input->getString('art', '');
        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'select * from 	' . $database . 'qo7sn_regn_bilagsarter where id=' . $art;
        $db->setQuery((string) $sql);
        try {
            $result = $db->loadObject();
            echo json_encode($result);
            // echo 'Row inserted successfully!';
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }
        JFactory::getApplication()->close();
    }
    function slettpost()
    {
        $session = Factory::getSession();
        // $value = $session->get('klient');
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $nr = $input->get('nr', 0);
        $sql = $db->getQuery(true);
        if ($value > '')
            $sql = 'delete from ' . $database . '#__regn_trans where Ref=' . $nr;
        else
            $sql = 'delete from #__regn_trans where Ref=' . $nr;
        echo $sql;
        $db->setQuery((string) $sql);
        try {
            $result = $db->Execute();
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }
        JFactory::getApplication()->close();
    }

    function hent_art()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $art = $input->get('art', 0);
        $sql = $db->getQuery(true);
        $sql = 'select * from 	' . $database . 'qo7sn_regn_bilagsarter where id="' . $art . '";';
        $db->setQuery((string) $sql);
        try {
            $ret =  $db->loadObject(); // Returns 
            echo json_encode($ret);
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }


    function finn_kto()
    {
        $session = Factory::getSession();
        // $value = $session->get('klient');
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $kto = $input->get('kto', 0);
        if ($kto == "Enter")
            $kto = "";
        if ($kto == "undefined")
            $kto = "";

        $dato = $input->get('dato', 0);
        // $per = $input->get('per', 0);
        // $ar = $input->get('ar', 0);
        $sql = $db->getQuery(true);
        if (ctype_digit($kto))
            $sql = 'select Ktonr,Navn from 	' . $database . 'qo7sn_regn_kto where Ktonr like "' . $kto . '%";';
        else
            $sql = 'select Ktonr,Navn from 	' . $database . 'qo7sn_regn_kto where Ktonr like "' . $kto . '%" OR Navn LIKE "%' . $kto . '%";';


        $db->setQuery((string) $sql);
        $res = $db->loadObjectlist();
        // return $res;
        echo json_encode($res);
        JFactory::getApplication()->close();
        // try {
        //     return $db->loadObjectlist(); // Returns 
        // } catch (RuntimeException $e) {
        //     return []; // Handle database errors gracefully
        // }
    }

    function finn_ktor()
    {
        echo 'test';
        JFactory::getApplication()->close();
    }

    // function finn_ktot()
    // {


    //     // let nokpenger = new Intl.NumberFormat('no-NB', {
    //     //     style: 'currency',
    //     //     currency: 'NOK',
    //     // });
    //     $res = [];
    //     $database = $this->get_database();
    //        $db = Factory::getDbo();
    //     $input = Factory::getApplication()->input;
    //     $kto = $input->get('kto', 0);
    //     $dato =  $input->get('dato', 0);

    //    if ($dato!="") $tdato =   $this->split_dato($input->get('dato', 0));


    //     // if ($kto==' '){
    //     //     $sql = $db->getQuery(true);
    //     //     $sql='select* from qo7sn_regn_trans order by ref desc limit  1;';
    //     //     $db->setQuery((string) $sql);
    //     //     try {
    //     //         $result = $db->loadObjectList();
    //     //         return json_encode($result);
    //     //         JFactory::getApplication()->close();
    //     //     } catch (Exception $e) {
    //     //         echo 'Error inserting row: ' . $e->getMessage();
    //     //     }
    //     // }




    //     $kto = str_replace("undefined", "", $kto);

    //     $sql = $db->getQuery(true);
    //     //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;;';
    //     $intVar = (int) $kto;
    //     if (($intVar != 0) || ($kto == '0') || ($kto == '')) {  //integer-søk

    //         $sql = 'SELECT count(*) as ct FROM  	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //         //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;;';
    //         //     $sql = 'SELECT * FROM  qo7sn_regn_kto k INNER JOIN qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE k.Ktonr LIKE "' . $kto . '%" ORDER BY k.Ktonr;';
    //         $db->setQuery((string) $sql);
    //         $res1 = $db->loadObject();
    //         if ($res1->ct > 1) {
    //             $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //             $db->setQuery((string) $sql);
    //             try {
    //                 $result = $db->loadObjectList();
    //                 echo json_encode($result);
    //                 //   JFactory::getApplication()->close();
    //             } catch (Exception $e) {
    //                 echo 'Error inserting row: ' . $e->getMessage();
    //             }
    //             //   JFactory::getApplication()->close();
    //         } else {
    //             $sql = $db->getQuery(true);
    //             // $a = ($dato["ar"]);
    //             // if (($dato["ar"] == 'NaN') || ($dato["mnd"] == 'NaN') || ($dato["ar"] == '') || ($dato["mnd"] == '')) 
    //             if ($dato==""0) {
    //                 $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //                 $db->setQuery((string) $sql);

    //                 try {
    //                     $res = $db->loadObject();
    //                     $res = json_encode($res);
    //                     echo  $res;
    //                     JFactory::getApplication()->close();
    //                 } catch (Exception $e) {
    //                     echo 'Error upate row: ' . $e->getMessage();
    //                 }
    //             }
    //             //       $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //             else {
    //                 $sql = 'SELECT count(*) as cnt FROM  	' . $database . 'qo7sn_regn_kto k INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                     . '" and s.ar=' . $tdato->ar . ' and periode=' . $tdato->mnd . ';';
    //                 // $sql = ' SELECT SUM(budsjett) as r  FROM qo7sn_regn_saldo WHERE kto=' . $kto . ' AND ar=' . $ar . ' AND periode<=' . $per . ';';
    //                 $db->setQuery((string) $sql);
    //                 // $res = $db->loadObject();
    //                 // $sql = $db->getQuery(true);
    //                 // $sql = ' update  qo7sn_regn_saldo set budsjett_hittil=' . $res->r . ' WHERE kto=' . $kto . ' AND ar=' . $ar . ' AND periode=' . $per . ';';

    //                 //      $db->setQuery((string) $sql);

    //                 try {
    //                     $res = $db->loadObject();
    //                     //    echo json_encode($res);
    //                     //          JFactory::getApplication()->close();
    //                 } catch (Exception $e) {
    //                     echo 'Error upate row: ' . $e->getMessage();
    //                 };

    //                 if ($res->cnt == 1)
    //                     $sql = 'SELECT * FROM  	' . $database . 'qo7sn_regn_kto k INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                         . '" and s.ar=' . $tdato->ar . ' and periode=' . $tdato->mnd . ';';
    //                 else
    //                     $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';

    //                 $db->setQuery((string) $sql);

    //                 try {
    //                     $res = $db->loadObject();
    //                     $res = json_encode($res);
    //                     echo $res;
    //                     //          JFactory::getApplication()->close();
    //                 } catch (Exception $e) {
    //                     echo 'Error upate row: ' . $e->getMessage();
    //                 }
    //             }


    //             //   $sql = 'select * from #__regn_kto where Ktonr=' . $kto . ';';
    //             //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '" ORDER BY Ktonr;';
    //             // if (($ar == 'NaN') ||  ($per == 'NaN'))
    //             //     $sql = 'select * from qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //             // else
    //             //     $sql = 'SELECT * FROM  qo7sn_regn_kto k INNER JOIN qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //             //         . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //             // $db->setQuery((string) $sql);
    //             // $res = $db->loadObject();
    //             // if (!$res) {
    //             //     $sql = 'select * from #__regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //             //     $db->setQuery((string) $sql);
    //             //     $res = $db->loadObject();
    //             // }
    //         }
    //     } else { // bokstavsøk
    //         $sql = 'SELECT count(*) as ct FROM  	' . $database . 'qo7sn_regn_kto where Navn LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //         $db->setQuery((string) $sql);
    //         $res1 = $db->loadObject();
    //         if ($res1->ct > 1) {
    //             $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Navn LIKE "%' . $kto . '%" ORDER BY Ktonr;';
    //             $db->setQuery((string) $sql);
    //             //     $res = $db->loadObjectList();
    //             try {
    //                 $result = $db->loadObjectList();
    //                 echo json_encode($result);
    //                 JFactory::getApplication()->close();
    //                 // echo 'Row inserted successfully!';
    //             } catch (Exception $e) {
    //                 echo 'Error inserting row: ' . $e->getMessage();
    //             }
    //             JFactory::getApplication()->close();
    //         } else {
    //             if (($ar == 'NaN') || ($per == 'NaN'))
    //                 $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //             else
    //                 //   $sql = 'select * from #__regn_kto where Ktonr=' . $kto . ';';
    //                 //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '" ORDER BY Ktonr;';
    //                 $sql = 'SELECT * FROM  	' . $database . 'qo7sn_regn_kto k INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                     . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //             $db->setQuery((string) $sql);
    //             $res = $db->loadObject();
    //             if (!$res) {
    //                 $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //                 $db->setQuery((string) $sql);
    //                 $res = $db->loadObject();
    //             }
    //         }
    //     }



    //     // $sql = 'select * from #__regn_kto order by Ktonr;';
    //     // $db->setQuery((string) $sql);    
    //     // $res = $db->loadObjectList();
    //     //     echo json_encode($res);
    //     //  return $res;
    //     JFactory::getApplication()->close();
    //     // try {
    //     //     return $db->loadObjectlist(); // Returns 
    //     // } catch (RuntimeException $e) {
    //     //     return []; // Handle database errors gracefully
    //     // }



    // }

    function finn_kto4()
    {
        echo 'finn_kto  ';
    }
    //         // let nokpenger = new Intl.NumberFormat('no-NB', {
    //         //     style: 'currency',
    //         //     currency: 'NOK',
    //         // });
    //         $res = [];
    //         $database = $this->get_database();
    //         $db = Factory::getDbo();
    //         $input = Factory::getApplication()->input;
    //         $kto = $input->get('kto', 0);
    //         $ar = $input->get('ar', 0);
    //         $per = $input->get('per', 0);

    //         // if ($kto==' '){
    //         //     $sql = $db->getQuery(true);
    //         //     $sql='select* from qo7sn_regn_trans order by ref desc limit  1;';
    //         //     $db->setQuery((string) $sql);
    //         //     try {
    //         //         $result = $db->loadObjectList();
    //         //         return json_encode($result);
    //         //         JFactory::getApplication()->close();
    //         //     } catch (Exception $e) {
    //         //         echo 'Error inserting row: ' . $e->getMessage();
    //         //     }
    //         // }



    //         if ($kto == 'undefined')
    //             $kto = '';
    //         $sql = $db->getQuery(true);
    //         //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;;';
    //         $intVar = (int) $kto;
    //         if (($intVar != 0) || ($kto == '0') || ($kto == '')) {  //integer-søk

    //             $sql = 'SELECT count(*) as ct FROM  	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //             //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;;';
    //             //     $sql = 'SELECT * FROM  qo7sn_regn_kto k INNER JOIN qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE k.Ktonr LIKE "' . $kto . '%" ORDER BY k.Ktonr;';
    //             $db->setQuery((string) $sql);
    //             $res1 = $db->loadObject();
    //             if ($res1->ct > 1) {
    //                 $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //                 $db->setQuery((string) $sql);
    //                 try {
    //                     $result = $db->loadObjectList();
    //                     echo json_encode($result);
    //                     //   JFactory::getApplication()->close();
    //                 } catch (Exception $e) {
    //                     echo 'Error inserting row: ' . $e->getMessage();
    //                 }
    //                 //   JFactory::getApplication()->close();
    //             } else {
    //                 $sql = $db->getQuery(true);
    //                 $a = ($ar);
    //                 if (($ar == 'NaN') || ($per == 'NaN') || ($ar == '') || ($per == '')) {
    //                     $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //                     $db->setQuery((string) $sql);

    //                     try {
    //                         $res = $db->loadObject();
    //                         echo json_encode($res);
    //                         //          JFactory::getApplication()->close();
    //                     } catch (Exception $e) {
    //                         echo 'Error upate row: ' . $e->getMessage();
    //                     }
    //                 }
    //                 //       $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //                 else {
    //                     $sql = 'SELECT count(*) as cnt FROM  	' . $database . 'qo7sn_regn_kto  INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                         . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //                     // $sql = ' SELECT SUM(budsjett) as r  FROM qo7sn_regn_saldo WHERE kto=' . $kto . ' AND ar=' . $ar . ' AND periode<=' . $per . ';';
    //                     $db->setQuery((string) $sql);
    //                     // $res = $db->loadObject();
    //                     // $sql = $db->getQuery(true);
    //                     // $sql = ' update  qo7sn_regn_saldo set budsjett_hittil=' . $res->r . ' WHERE kto=' . $kto . ' AND ar=' . $ar . ' AND periode=' . $per . ';';

    //                     //      $db->setQuery((string) $sql);

    //                     try {
    //                         $res = $db->loadObject();
    //                         //    echo json_encode($res);
    //                         //          JFactory::getApplication()->close();
    //                     } catch (Exception $e) {
    //                         echo 'Error upate row: ' . $e->getMessage();
    //                     };

    //                     if ($res->cnt == 1)
    //                         $sql = 'SELECT * FROM  	' . $database . 'qo7sn_regn_kto k INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                             . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //                     else
    //                         $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';

    //                     $db->setQuery((string) $sql);

    //                     try {
    //                         $res = $db->loadObject();
    //                         echo json_encode($res);
    //                         //          JFactory::getApplication()->close();
    //                     } catch (Exception $e) {
    //                         echo 'Error upate row: ' . $e->getMessage();
    //                     }
    //                 }


    //                 //   $sql = 'select * from #__regn_kto where Ktonr=' . $kto . ';';
    //                 //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '" ORDER BY Ktonr;';
    //                 // if (($ar == 'NaN') ||  ($per == 'NaN'))
    //                 //     $sql = 'select * from qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //                 // else
    //                 //     $sql = 'SELECT * FROM  qo7sn_regn_kto k INNER JOIN qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                 //         . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //                 // $db->setQuery((string) $sql);
    //                 // $res = $db->loadObject();
    //                 // if (!$res) {
    //                 //     $sql = 'select * from #__regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //                 //     $db->setQuery((string) $sql);
    //                 //     $res = $db->loadObject();
    //                 // }
    //             }
    //         } else { // bokstavsøk
    //             $sql = 'SELECT count(*) as ct FROM  	' . $database . 'qo7sn_regn_kto where Navn LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //             $db->setQuery((string) $sql);
    //             $res1 = $db->loadObject();
    //             if ($res1->ct > 1) {
    //                 $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Navn LIKE "%' . $kto . '%" ORDER BY Ktonr;';
    //                 $db->setQuery((string) $sql);
    //                 //     $res = $db->loadObjectList();
    //                 try {
    //                     $result = $db->loadObjectList();
    //                     echo json_encode($result);
    //                     JFactory::getApplication()->close();
    //                     // echo 'Row inserted successfully!';
    //                 } catch (Exception $e) {
    //                     echo 'Error inserting row: ' . $e->getMessage();
    //                 }
    //                 JFactory::getApplication()->close();
    //             } else {
    //                 if (($ar == 'NaN') || ($per == 'NaN'))
    //                     $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr="' . $kto . '";';
    //                 else
    //                     //   $sql = 'select * from #__regn_kto where Ktonr=' . $kto . ';';
    //                     //     $sql = 'SELECT * FROM  qo7sn_regn_kto where Ktonr LIKE "' . $kto . '" ORDER BY Ktonr;';
    //                     $sql = 'SELECT * FROM  	' . $database . 'qo7sn_regn_kto k INNER JOIN 	' . $database . 'qo7sn_regn_saldo s ON k.Ktonr=s.kto WHERE Ktonr LIKE "' . $kto
    //                         . '" and s.ar=' . $ar . ' and periode=' . $per . ';';
    //                 $db->setQuery((string) $sql);
    //                 $res = $db->loadObject();
    //                 if (!$res) {
    //                     $sql = 'select * from 	' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '%" ORDER BY Ktonr;';
    //                     $db->setQuery((string) $sql);
    //                     $res = $db->loadObject();
    //                 }
    //             }
    //         }



    //         // $sql = 'select * from #__regn_kto order by Ktonr;';
    //         // $db->setQuery((string) $sql);    
    //         // $res = $db->loadObjectList();
    //         //     echo json_encode($res);
    //         //  return $res;
    //         JFactory::getApplication()->close();
    //         // try {
    //         //     return $db->loadObjectlist(); // Returns 
    //         // } catch (RuntimeException $e) {
    //         //     return []; // Handle database errors gracefully
    //         // }



    //     }
    //     // $query = $db->getQuery(true);
    //     // $query = 'select *  from #__regn_firma;';
    //     // $db->setQuery((string) $query);

    function oppdater_kto()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $art = $input->get('art', 0);
        $dato = $input->get('dato', 0);
        $debet = $input->get('debet', 0);
        $kredit = $input->get('kredit', 0);
        $belop = $input->get('belop', 0);
        $tekst = $input->get('tekst', 0);
        $id = $input->get('id', 0);
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . ' qo7sn_regn_trans set bilagsart=' . $art . ' ,dato="' . $this->base_dato($dato) . '" ,debet=' . $debet
            . ' , kredit=' . $kredit . ',belop=' . $belop . ' ,tekst="' . $tekst . '"  where ref=' . $id . ';';
        $db->setQuery($sql);
        try {
            $konti = $db->execute();
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo    'Error update trans ' . $e->getMessage() . '<br>';
        };
    }
    function oppdater_felt()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $felt = $input->get('felt', 0);
        $id = $input->get('dato', 0);

        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'update ' . $database . ' qo7sn_regn_trans set bilagsart=' . $art . ' ,dato="' . $this->base_dato($dato) . '" ,debet=' . $debet
            . ' , kredit=' . $kredit . ',belop=' . $belop . ' ,tekst="' . $tekst . '"  where ref=' . $id . ';';
        $db->setQuery($sql);
        try {
            $konti = $db->execute();
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo    'Error update trans ' . $e->getMessage() . '<br>';
        };
    }

    function oppdater_hist()
    {
        $bank_bilagsart = 6;
        $session = Factory::getSession();
        $database = $this->get_database();
        $db = Factory::getDbo();

        $model = $this->getModel('registrering');
        $firma = $model->firma();
        //   $regnskapsar = $firma->regnskapsar;
        // Fetch the record

        // $config = '{"oppdatert":"ff"}';
        // $configobj = json_decode($config, true);
        // $configobj={};
        // $configobj['oppdatert'] = "2022-02-02";
        // $config = json_encode($configobj, JSON_PRETTY_PRINT);
        // $configobj['oppdatert'] = date("Y-m-d-H:i:s");
        // $config = json_encode($configobj, JSON_PRETTY_PRINT);
        $config = '{"oppdatert":"' . date('Y-m-d') . '"}';
        //   $regnskapsar = 2023;
        $transer = $model->transer($regnskapsar);
        $regnskapsar = date("Y", strtotime($transer[0]->dato));
        //        $model = $this->getModel('registrering');
        //      $transer = $model->transer();

        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_regnskapsar where regnskapsar=' . $regnskapsar . ';';
        $db->setQuery((string) $query);
        try {
            $ar = $db->loadObject();
            if (!$ar) {
                $query = $db->getQuery(true);
                $query = 'insert into ' . $database . 'qo7sn_regn_regnskapsar (regnskapsar) values (' . $regnskapsar . ');';
                $db->setQuery((string) $query);
                $db->execute(true);
            }
        } catch (Exception $e) {
            $gg = 'error update saldo: ' . $e->getMessage();
        }

        $startvariable = $model->startvariable($regnskapsar);
        $b = $startvariable["buntnr"];
        //     $regnskapsar = $model->regnskapsar;
        //      $regnskapsar = $firma->regnskapsar;
        $db = Factory::getDbo();
        // $query = $db->getQuery(true);
        // $input = Factory::getApplication()->input;
        // $id = $input->get('id', 0);
        $nr = 0;
        $bank_bilagsart1 = 6;
        if ($transer) {
            foreach ($transer as $trans)
            // 40                if (($trans->debet == 'ukjent') || ($trans->kredit == 'ukjent'))
            //                     continue;
            //                 else 
            {

                $year = date("Y", strtotime($trans->dato));
                $month = date("m", strtotime($trans->dato));
                if ($trans->bank_saldo == null)
                    $trans->bank_saldo = 0;
                // oppdatere hist:
                $query = $db->getQuery(true);

                if ($trans->bank_saldo == null)
                    $trans->bank_saldo = 0;

                $query = 'insert into ' . $database . 'qo7sn_regn_hist (ref, Bilagsart,Bilag,Dato,debet,kredit,belop, tekst,kontoinfo,currency,currency_amount,currency_rate,Saldo_ktoutskr,Regdato,reskontro,Buntnr,Regnskapsar,Forfallsdato,Endret_dato,Periode) values'
                    . ' (' . $trans->ref . ',6,' . $trans->bilag . ',"' . $trans->dato . '","' . $trans->debet . '","' . $trans->kredit . '",' . $trans->belop . ',"' . $trans->tekst . '","' . $trans->kontoinfo . '","'
                    . $trans->currency . '","' . $trans->currency_amount . '","' . $trans->currency_rate . '","' . $trans->bank_saldo . '",now(),"' . $trans->reskontro . '",' . $startvariable["buntnr"] . ',' . $year . ',"0000-00-00","0000-00-00","' . $trans->periode . '");';
                // } else {

                //     $query = 'insert into ' . $database . 'qo7sn_regn_hist (ref, Bilagsart,Bilag,Dato,debet,kredit,belop, tekst,kontoinfo,currency,Saldo_ktoutskr,Regdato,reskontro,Buntnr,Regnskapsar,Forfallsdato,Endret_dato,Periode) values'
                //         . ' (' . $trans->ref . ',6,' . $trans->bilag . ',"' . $trans->dato . '","' . $trans->debet . '","' . $trans->kredit . '",' . $trans->belop . ',"' . $trans->tekst . '","' . $trans->kontoinfo . '","'
                //         . $trans->currency . '","' . $trans->bank_saldo . '",now(),"' . $trans->reskontro . '",' . $startvariable["buntnr"] . ',' . $year . ',"0000-00-00","0000-00-00","' . $trans->periode . '");';
                // }
                $db->setQuery((string) $query);

                try {
                    $res = $db->execute();
                } catch (Exception $e) {
                    $gg = 'error insert hist: ' . $e->getMessage();
                }
                // sjekker om debetkto har saldo, hvis ikke oppretter den med 0
                if ($trans->debet) {
                    $query = $db->getQuery(true);
                    $query = ' select * from  	' . $database . 'qo7sn_regn_saldo where kto=' . $trans->debet . ' and ar=' . $year . ' and periode=' . $month . ';';
                    $db->setQuery((string) $query);

                    try {
                        $res = $db->loadObject();
                    } catch (Exception $e) {
                        $gg = 'error update saldo: ' . $e->getMessage();
                    }

                    $query = $db->getQuery(true);

                    // oppdaterer hvis det finnes, hvis ikke oppretter den med beløp fra transaksjonen
                    if ($res) {
                        //       if ($trans->belop != 0) {
                        $query = ' update 	' . $database . 'qo7sn_regn_saldo set ';
                        $query .= ' belop=belop+' . $trans->belop . ',';
                        $query .= ' hittil=hittil+' . $trans->belop . ',';
                        $query .= ' avvik_hittil=avvik_hittil+' . $trans->belop . ',';
                        $query .= ' avvik_budsjett=avvik_budsjett+' . $trans->belop . ',';
                        $query .= 'where kto=' . $trans->debet . ' and ar=' . $year . ' and periode=' . $month . ';';
                        $query = str_replace(',where', ' where', $query);
                    } else {
                        $query = $db->getQuery(true);
                        if ($trans->debet > 3000) $resbal = "R";
                        else $resbal = "B";
                        $query = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,resbal,kontoer,konfig,avvik_hittil) values ('
                            . $year . ',' . $month . ',' . $trans->debet . ',' . $trans->belop . ',' . $trans->belop . ',0,' . -$trans->belop . ',"' . $resbal . '",\' ["' . $trans->debet . '"]\',\'' . $config . '\',' . -$trans->belop . ');';
                    }

                    $db->setQuery((string) $query);
                    try {
                        $result = $db->execute();
                    } catch (Exception $e) {
                        $gg = 'error update saldo: ' . $e->getMessage();
                    }
                }
                // sjekker om kreditkto har saldo, hvis ikke oppretter den med 0
                if ($trans->kredit) {
                    $trans->belop = -$trans->belop;
                    $query = $db->getQuery(true);
                    $query = ' select * from  	' . $database . 'qo7sn_regn_saldo where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                    $db->setQuery((string) $query);
                    $res = $db->loadObject();
                    if ($res) {
                        $query = ' update 	' . $database . 'qo7sn_regn_saldo set ';
                        $query .= ' belop=belop+' . $trans->belop . ',';
                        $query .= ' hittil=hittil+' . $trans->belop . ',';
                        $query .= ' avvik_hittil=avvik_hittil+' . $trans->belop . ',';
                        $query .= ' avvik_budsjett=avvik_budsjett+' . $trans->belop . ',';
                        $query .= 'where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                        $query = str_replace(',where', ' where', $query);
                    } else {
                        $query = $db->getQuery(true);
                        if ($trans->kredit > 3000) $resbal = "R";
                        else $resbal = "B";
                        $query = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,resbal,kontoer,konfig,avvik_hittil) values ('
                            . $year . ',' . $month . ',' . $trans->kredit . ',' . $trans->belop . ',' . $trans->belop . ',0,' . -$trans->belop . ',"' . $resbal . '",\' ["' . $trans->kredit . '"]\',\'' . $config . '\',' . -$trans->belop . ');';
                    }

                    $db->setQuery((string) $query);

                    try {
                        $result = $db->execute();
                    } catch (Exception $e) {
                        $gg = 'error update saldo: ' . $e->getMessage();
                    }
                }

                // //debet
                // $query = $db->getQuery(true);
                // $query = 'select count(*) from 	' . $database . 'qo7sn_regn_saldo where kto=' . $trans->debet . ' and ar=' . $year . ' and periode=' . $month . ';';
                // $db->setQuery((string) $query);
                // try {
                //     $count = $db->loadResult();
                // } catch (Exception $e) {
                //     $gg = 'Error select saldo: ' . $e->getMessage();
                // }
                // if ($count == 0) {
                //     if ($trans->debet != 0) {
                //         $query = $db->getQuery(true);
                //         $query = 'select * from ' . $database . 'qo7sn_regn_kto where Ktonr=' . $trans->debet . ';';
                //         $db->setQuery((string) $query);
                //         $kto = $db->loadObject();
                //         $ResBal = $kto->ResBal;

                //         $query = $db->getQuery(true);



                //         $query = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,fjorar,avvik_fjorar,hittil_fjor,resbal,raplinje,kontoer,konfig,avvik_hittil,fjorar_hittil,avvik_hittil_fjor) values ('
                //             . $year . ',' . $month . ',' . $trans->debet . ',' . $trans->belop . ',' . $trans->belop . ',0,' . -$trans->belop . ',0,0,0,"' . $ResBal
                //             . '",' . $kto->rapportlinje . ',\' ["' . $trans->debet . '"]\',\'' . $config . '\',0,0,0);';

                //         // $query = 'insert into qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,fjorar,avvik_fjorar,hittil_fjor,resbal,raplinje,kontoer,konfig,avvik_hittil,fjorar_hittil,avvik_hittil_fjor) values ('
                //         //     . $year . ',' . $month . ',' . $trans->debet . ',' . $trans->belop . ',' . $trans->belop . ',0,' . -$trans->belop . ',0,0,0,"' . $ResBal
                //         //     . '",' . $kto->rapportlinje . ',\' ["' . $trans->debet . '"]\',\'' . $config . '\',0,0,0);';

                //         $db->setQuery((string) $query);
                //         try {
                //             $result = $db->execute();
                //         } catch (Exception $e) {
                //             $gg = 'Errorinsert saldo: ' . $e->getMessage();
                //         }
                //     }
                // } else {
                //     $query = $db->getQuery(true);
                //     $query = 'select kontoer from ' . $database . 'qo7sn_regn_saldo where kto=' . $trans->debet . ' and ar=' . $year . ' and periode=' . $month . ';';
                //     $db->setQuery((string) $query);
                //     $kto = $db->loadObject();

                //     $array = json_decode($kto->kontoer, true);

                //     if ($array != null) {
                //         if (!(in_array($trans->debet, $array)))
                //             $array[] = $trans->debet;
                //     } else
                //         $array[] = $trans->debet;
                //     $kto->kontoer = json_encode($array);
                //     $query = $db->getQuery(true);
                //     $query = 'update  ' . $database . 'qo7sn_regn_saldo  set belop=belop+' . $trans->belop . ',hittil=hittil+' . $trans->belop . ', konfig=\'' . $config
                //         . '\', kontoer=\'' . $kto->kontoer . '\'    
                //                 , avvik_budsjett=avvik_budsjett-' . $trans->belop . ' where kto=' . $trans->debet . ' and ar=' . $year . ' and periode=' . $month . ';';

                //     $db->setQuery((string) $query);
                //     try {
                //         $result = $db->execute();
                //     } catch (Exception $e) {
                //         $gg = 'error update saldo: ' . $e->getMessage();
                //     }
                // }

                // // kredit

                // $query = $db->getQuery(true);
                // $query = 'select count(*) from  ' . $database . 'qo7sn_regn_saldo where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                // $db->setQuery((string) $query);
                // try {
                //     $count = $db->loadResult();
                // } catch (Exception $e) {
                //     $gg = 'Error select saldo: ' . $e->getMessage();
                // }
                // if ($count == 0) {
                //     $query = $db->getQuery(true);
                //     $query = 'select * from ' . $database . '   qo7sn_regn_kto where Ktonr=' . $trans->kredit . ';';
                //     $db->setQuery((string) $query);
                //     $kto = $db->loadObject();
                //     $ResBal = $kto->ResBal;

                //     $query = $db->getQuery(true);
                //     $query = 'insert into ' . $database . 'qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,fjorar,avvik_fjorar,hittil_fjor,resbal,raplinje,kontoer,konfig,avvik_hittil,fjorar_hittil,avvik_hittil_fjor) values ('
                //         . $year . ',' . $month . ',' . $trans->kredit . ',' . -$trans->belop . ',' . -$trans->belop . ',0,' . $trans->belop . ',0,0,0,"' . $ResBal
                //         . '",' . $kto->rapportlinje . ',\' ["' . $trans->kredit . '"]\',\'' . $config . '\',0,0,0);';

                //     // $query = 'insert into qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,fjorar,avvik_fjorar,hittil_fjor,resbal,raplinje,kontoer,konfig,avvik_hittil,fjorar_hittil,avvik_hittil_fjor) values ('
                //     //     . $year . ',' . $month . ',' . $trans->kredit . ',' . -$trans->belop . ',' . -$trans->belop . ',0,' . $trans->belop . ',0,0,0,"' . $ResBal
                //     //     . '",' . $kto->rapportlinje . ',\' ["' . $trans->kredit . '"]\',\'' . $config . '\',0,0,0);';

                //     $db->setQuery((string) $query);
                //     try {
                //         $result = $db->execute();
                //     } catch (Exception $e) {
                //         $gg = 'Errorinsert saldo: ' . $e->getMessage();
                //     }
                // } else {

                //     if ($trans->kredit) {
                //         $query = $db->getQuery(true);
                //         $query = 'select kontoer from qo7sn_regn_saldo where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                //         $kto = $db->loadObject();

                //         $array = json_decode($kto->kontoer, true);

                //         if ($array != null) {
                //             if (!(in_array($trans->kredit, $array)))
                //                 $array[] = $trans->kredit;
                //         } else
                //             $array[] = $trans->kredit;
                //         $kto->kontoer = json_encode($array);


                //         $query = $db->getQuery(true);

                //         $query = 'update  ' . $database . 'qo7sn_regn_saldo  set belop=belop-' . $trans->belop . ', hittil=hittil-' . $trans->belop . ', konfig=\'' . $config
                //             . '\', kontoer=\'' . $kto->kontoer . '\'
                //             , avvik_budsjett=avvik_budsjett+' . $trans->belop . ' where kto=' . ($trans->kredit) . ' and ar=' . $year . ' and periode=' . $month . ';';


                //         // $query = 'update  qo7sn_regn_saldo  set belop=belop-' . $trans->belop . ',hittil=hittil-' . $trans->belop . ', konfig=\'' . $config


                //         // $query = 'update  qo7sn_regn_saldo  set belop=belop-' . $trans->belop . ',hittil=hittil-' . $trans->belop . ', konfig=\'' . $config
                //         //     . '\', kontoer=\'' . $kto->kontoer  . '\'
                //         // , avvik_budsjett=avvik_budsjett+' . $trans->belop . ' where kto=' . ($trans->kredit) . ' and ar=' . $year . ' and periode=' . $month . ';';

                //         $db->setQuery((string) $query);
                //         try {
                //             $result = $db->execute();
                //         } catch (Exception $e) {
                //             $gg = 'error update saldo: ' . $e->getMessage();
                //         }
                //     }
                // }
                $query = $db->getQuery(true);
                $query = 'delete from ' . $database . 'qo7sn_regn_trans where Ref=' . $trans->ref . ';';
                $db->setQuery((string) $query);
                try {
                    $result = $db->execute();
                } catch (Exception $e) {
                    $gg = 'error update saldo: ' . $e->getMessage();
                }






                // $query = $db->getQuery(true);
                // $query = 'select count(*) from qo7sn_regn_saldo where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                // $db->setQuery((string) $query);
                // try {
                //     $count = $db->loadResult();
                // } catch (Exception $e) {
                //     $gg = 'Error select saldo: ' . $e->getMessage();
                // }
                // if ($count == 0) {
                //     $query = $db->getQuery(true);
                //     $query = 'select * from qo7sn_regn_kto where Ktonr=' . $trans->kredit . ';';
                //     $db->setQuery((string) $query);
                //     $kto = $db->loadObject();
                //     $ResBal = $kto->ResBal;
                //     $query = $db->getQuery(true);
                //     $query = 'insert into qo7sn_regn_saldo (ar,periode,kto,belop,hittil, budsjett,avvik_budsjett,fjorar,avvik_fjorar,hittil_fjor,resbal,raplinje,konfig) values ('
                //         . $year . ',' . $month . ',' . $trans->kredit . ',' . -$trans->belop . ',' . -$trans->belop . ',' . $trans->belop . ',' . $trans->belop . ',0,0,0,"' . $ResBal . '",' . $kto->rapportlinje . ',\'' . $config . '\');';
                //     $db->setQuery((string) $query);
                //     try {
                //         $result = $db->execute();
                //     } catch (Exception $e) {
                //         $gg = 'Errorinsert saldo: ' . $e->getMessage();
                //     }
                // } else {
                //     $query = $db->getQuery(true);
                //     $query = 'update  qo7sn_regn_saldo  set belop=belop-' . $trans->belop . ',hittil=hittil-' . $trans->belop . ', budsjett=budsjett+' . $trans->belop . ', konfig=\'' . $config
                //         . '\', avvik_budsjett=avvik_budsjett-' . -$trans->belop . ' where kto=' . $trans->kredit . ' and ar=' . $year . ' and periode=' . $month . ';';
                //     $db->setQuery((string) $query);
                //     try {
                //         $result = $db->execute();
                //     } catch (Exception $e) {
                //         $gg = 'error update saldo: ' . $e->getMessage();
                //     }
                // }
            }
        }
    }

    function endre_ar()
    {
        $session = Factory::getSession();
        $value = $session->get('klient');
        $database = $this->get_database();

        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $ar = $input->get('ar', 0);
        $query = $db->getQuery(true);
        $query = 'select * from ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            $firma = $db->loadObject();
            $konfig = json_decode($firma->konfig);
            $konfig->ar = $ar;
            $query = 'update  ' . $database . 'qo7sn_regn_firma set konfig=\'' . json_encode($konfig) . '\' , regnskapsar="' . $ar . '";';
            $db->setQuery((string) $query);
            $db->execute(true);
        } catch (Exception $e) {
            $gg = 'error update saldo: ' . $e->getMessage();
        }


        $query = 'update ' . $database . 'qp7sn_regn_firma  set regnskapsar=' . $ar . ';';

        $db->setQuery((string) $query);
        try {
            $result = $db->execute();
        } catch (Exception $e) {
            $gg = 'error update saldo: ' . $e->getMessage();
        }
    }
    function  hent_firma()
    {

        $database = $this->get_database();
        //    $db = $this->getDatabase(); // Or Factory::getContainer()->get(DatabaseInterface::class);
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'SELECT * FROM ' . $database . ' qo7sn_regn_firma';
        $db->setQuery($sql);
        try {
            $firma = $db->loadObject();
            // return  json_encode($firma);
            echo  json_encode($firma);
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo    'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        };
    }

    function kontoer()
    {
        // return 'HHHHHHHHHHHHHHHHH';

        $database = $this->get_database();
        //    $db = $this->getDatabase(); // Or Factory::getContainer()->get(DatabaseInterface::class);
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $sql = 'SELECT Ktonr,Navn FROM ' . $database . ' qo7sn_regn_kto;';
        $db->setQuery($sql);
        try {
            $konti = $db->loadObjectlist();
            // return json_encode($konti);
            // echo 'test3';
            // JFactory::getApplication()->close();
            //    return 'test';// $konti;
            // $gg = '<table>';
            // $gg = '<table><th>Kto</th><th>Navn</th></tr>';
            // foreach ($konti as $konto)
            //     $gg .=  '<tr><td>' . $konto->Ktonr . '</td><td>' . substr($konto->Navn, 0, 20) . '</td></tr>';
            // $gg .= '</table>';
            // echo $gg;

            $ret = json_encode($konti);
            echo $ret;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo    'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        };
    }

    function ktoinfo() // kontoinfo for valgt kto, med status med eller uten datoinfo
    {

        $session = Factory::getSession();
        $database = $this->get_database();
        //    $db = $this->getDatabase(); // Or Factory::getContainer()->get(DatabaseInterface::class);
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $kto = $input->get('kto1', 0);
        $tdato = $input->get('dato', 0);
        if ($tdato)
            $dato = $this->split_dato($tdato);
        else
            $dato = '';
        $res = null;
        $sql = $db->getQuery(true);

        if (is_object($dato)) {

            $sql = 'SELECT a.*,b.Navn,b.ResBal FROM ' . $database . ' qo7sn_regn_saldo a inner join ' . $database . 'qo7sn_regn_kto b  on a.kto =b.Ktonr where a.kto=' . $kto . ' AND a.ar=' . $dato->ar . ' AND a.periode=' . $dato->mnd . ' limit 1;';
            $db->setQuery($sql);
            try {
                $res = $db->loadObject();
                if (!$res) {
                    $sql = 'select * from ' . $database . 'qo7sn_regn_kto where Ktonr=' . $kto . ';';
                    $db->setQuery($sql);
                    $res = $db->loadObject();
                }
                $res = json_encode($res);
                echo $res;
                JFactory::getApplication()->close();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            };
        }


        // $sql = $db->getQuery(true);

        // $sql->select('s.*, k.*')
        //     ->from($db->quoteName('#__regn_saldo', 's'))
        //     ->innerJoin($db->quoteName('#__regn_kto', 'k') . ' ON s.kto = k.Ktonr')
        //     ->where($db->quoteName('s.kto') . ' = 2000')
        //     ->where($db->quoteName('s.ar') . ' = 2025')
        //     ->where($db->quoteName('s.periode') . ' = ' . $db->quote('02'));

        // $db->setQuery($sql);

        // $result = $db->loadObject();





        if ($res)

            // $sql = '  SELECT * FROM ' . $database . 'qo7sn_regn_saldo INNER JOIN ' . $database . 'qo7sn_regn_kto ON ' . $database . 'qo7sn_regn_saldo.kto = ' . $database . 'qo7sn_regn_kto.Ktonr  where ' . $database . 'qo7sn_regn_kto.Ktonr = ' . $kto
            // .' AND ' . $database . 'qo7sn_regn_saldo.ar=' . $dato->ar . ' AND ' . $database . 'qo7sn_regn_saldo.periode=' . $dato->mnd .';';
            $sql = '  SELECT a.*,b.Navn,b.ResBal FROM ' . $database . 'qo7sn_regn_saldo a INNER JOIN ' . $database . 'qo7sn_regn_kto b  ON a.kto = b.Ktonr  where b.Ktonr = ' . $kto
                . ' AND a.ar=' . $dato->ar . ' AND a.periode=' . $dato->mnd . ';';


        //      $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_saldo s  WHERE s.kto=2000;';// . $kto . ';';// AND s.ar=' . $dato->ar . ' AND s. periode=' . $dato->mnd . ';';
        // $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_saldo s  INNER JOIN qo7sn_regn_kto k ON s.kto=k.Ktonr where s.kto=' . $kto . ' AND s.ar=' . $dato->ar . ' AND s. periode=' . $dato->mnd . ';';
        else if ($kto)
            $sql = 'select Ktonr,Navn,ResBal from ' . $database . 'qo7sn_regn_kto where Ktonr=' . $kto . ';';
        else
            $sql = 'select  Ktonr,Navn,ResBal   from ' . $database . 'qo7sn_regn_kto;';

        $db->setQuery($sql);
        try {
            $res = $db->loadObject();
            $ret = JSON_encode($res);
            echo $ret;
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        };
    }

    function f_listart()
    {

        $database = $this->get_database();
        $db = Factory::getDbo();
        $sql = 'select * from 	' . $database . 'qo7sn_regn_bilagsarter order by id;';
        $db->setQuery($sql);
        try {
            $res3 = $db->loadObjectList();
            echo  json_encode($res3);
            JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        };
    }

    function base_dato($dato)
    {
        $nydato = substr($dato, 6, 4) . '-' . substr($dato, 3, 2) . '-' . substr($dato, 0, 2);
        return $nydato;
    }

    function ktoinfoA() // kontoinfo for valgt kto, med status med eller uten datoinfo
    {

        $session = Factory::getSession();
        $database = $this->get_database();

        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $kto = $input->get('kto', 0);
        $tdato = $input->get('dato', 0);
        if ($tdato)
            $dato = $this->split_dato($tdato);
        else
            $dato = '';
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
        // echo 'dato ' . $dato . '<br>';
        if ($dato) {

            // if (strpos($dato, '-',)) {  //2024-01-06
            //     $periode = substr($dato, 5, 2);
            //     $arstall = substr($dato, 0, 4);
            // } else if (strpos($dato, '.',)) {  // 06.01.2026
            //     $periode = substr($dato, 3, 2);
            //     $arstall = substr($dato, 6, 4);
            // }

            $sql = $db->getQuery(true);
            if ($dato->ar != "") {
                //     $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_saldo WHERE kto=' . $kto . ';';
                // else
                $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_saldo WHERE ar=' . $dato->ar . ' AND periode=' . $dato->mnd . ' AND kto=' . $kto . ';';
                $db->setQuery($sql);
                try {
                    $res1 = $db->loadObject();
                } catch (Exception $e) {
                    echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
                }
            } else {
                $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_kto WHERE  Ktonr=' . $kto . ';';
                $db->setQuery($sql);
                try {
                    $res2 = $db->loadObject();
                    $ret = JSON_encode($res2);
                    echo $ret;
                    JFactory::getApplication()->close();
                } catch (Exception $e) {
                    echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
                }
            }
            // $sql = 'SELECT * FROM qo7sn_regn_saldo WHERE ar=' . $arstall . ' AND periode=' . $periode . ' AND kto=' . $kto . ';';

            //  echo 'result: '.$result->num_rows.'<br>';
            // if ($res->num_rows != 0)         {
            //	echo 'dato: '.$dato.'  kto: '.$kto.' Årstall: '.$arstall.' Periode: '.$periode.' $i: '.$i.' $j: '.$j.'<br>';


            // $sql = 'SELECT SUM(a.belop) as hittil,SUM(a.budsjett) as sumbudsj,c.Ktonr,b.budsjett,c.Navn,b.belop,a.resbal,a.periode, proc_periode(a.periode) ' .
            //     'FROM ' . $database . 'qo7sn_regn_saldo AS a INNER JOIN ' . $database . 'regn_saldo AS b,' . $database . 'regn_kto AS c ' .
            //     ' WHERE c.Ktonr=' . $kto . ' and a.ar=' . $arstall . ' AND a.kto=' . $kto . ' AND a.periode<=' . $periode . ' and b.ar=' . $arstall . ' AND b.kto=' . $kto . ' AND b.periode=' . $periode . ';';
            // $sql = 'SELECT  b.ar,b.fjorarstall AS fjorarstall, SUM(a.belop) as hittil,SUM(a.budsjett) as sumbudsj,c.Ktonr,b.budsjett,c.Navn,b.belop,a.resbal,a.periode ' .
            //     'FROM ' . $database . 'qo7sn_regn_saldo AS a INNER JOIN ' . $database . 'qo7sn_regn_saldo AS b,' . $database . 'qo7sn_regn_kto AS c ' .
            //     ' WHERE c.Ktonr=' . $kto . ' and a.ar=' . $dato["ar"] . ' AND a.kto=' . $kto . ' AND a.periode<=' . $dato["mnd"]  . ' and b.ar=' .  $dato["ar"] . ' AND b.kto=' . $kto . ' AND b.periode=' . $dato["mnd"]  . ';';


            $sql = 'SELECT SUM(c.belop) as hittil,a.belop,b.Ktonr , Navn, a.periode,a.budsjett, a.fjorarstall FROM ' . $database . 'qo7sn_regn_saldo a inner join ' . $database . 'qo7sn_regn_kto b ON a.kto=b.Ktonr inner join ' . $database . 'qo7sn_regn_saldo c  ON a.kto=c.kto and a.ar=c.ar  WHERE a.kto=' . $kto . ' AND a.ar=' .  $dato->ar . '  AND c.periode<=' .  $dato->mnd . '  AND a.periode=' .  $dato->mnd . '; ';
            $db->setQuery($sql);
            try {
                $res3 = $db->loadObject();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            };
            $sql = 'SELECT SUM(belop),Kto , Navn, belop,periode FROM ' . $database . 'qo7sn_regn_saldo a inner join ' . $database . 'qo7sn_regn_kto b ON a.kto=b.Ktonr WHERE a.kto=' . $kto . ' AND a.ar=' .  $dato->ar . ' AND a.periode>=' .  $dato->mnd . ';';
            $db->setQuery($sql);
            try {
                $res4 = $db->loadObject();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            };

            if (!$res4->Kto) {
                $sql = 'select * from ' . $database . 'qo7sn_regn_kto where Ktonr=' . $kto . ';';
                $db->setQuery($sql);
                try {
                    $res5 = $db->loadObject();
                    $ret = JSON_encode($res3);
                    // echo $ret;
                    // JFactory::getApplication()->close();
                } catch (Exception $e) {
                    echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
                };
            }




            // $ret = JSON_encode($res2);
            // echo $ret;
            // JFactory::getApplication()->close();
        } else {  // dato mangler, kun ktoinfo
            $sql = 'SELECT * FROM  ' . $database . 'qo7sn_regn_kto where Ktonr LIKE "' . $kto . '" ORDER BY Ktonr;';
            $db->setQuery($sql);
            try {
                $res6 = $db->loadObject();
            } catch (Exception $e) {
                echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
            }
            $ret = JSON_encode($res6);

            //     if ($res1) echo '$res1<br>';
            // if ($res2) echo '$res2<br>';
            // if ($res3) echo '$res3<br>';
            // if ($res4) echo '$res4<br>';
            // if ($res5) echo '$res5<br>';
            // if ($res6) echo '$res6<br>';







            echo $ret;
            JFactory::getApplication()->close();
        }


        // $sql = 'SELECT SUM(a.belop) as hittil,SUM(a.budsjett) as sumbudsj,c.Ktonr,b.budsjett,c.Navn,b.belop,a.resbal,a.periode, proc_periode(a.periode) ' .
        //     'FROM ' . $hash . 'regn_saldo AS a INNER JOIN ' . $hash . 'regn_saldo AS b,' . $hash . 'regn_kto AS c ' .
        //     ' WHERE c.Ktonr=' . $kto . ' and a.ar=' . $arstall . ' AND a.kto=' . $kto . ' AND a.periode<=' . $periode . ' and b.ar=' . $arstall . ' AND b.kto=' . $kto . ' AND b.periode=' . $periode . ';';
        //$sql = 'SELECT SUM(belop) as a FROM ' . $hash . 'regn_saldo WHERE ar='.$arstall.' AND kto='.$kto.' AND periode<'.$periode.';';
        //	echo 'sql2: ' . $sql . '<br>';
        // }}
        // function dddf()
        // {		{	
        /*
                                                                                                                                           $sql = 'select * from 	' . $hash . 'regn_kto_hittil_budsjett AS info INNER JOIN ' . $hash . 'regn_kto AS kto ON kto.Ktonr=info.Ktonr  where info.Ktonr=' . $kto . ' and info.arstall=' . substr($dato, $j + 1, 4) . ' and info.periode=' . $periode . ';';
                                                                                                                                           //$sql= 'select * from 	'.$hash.'regn_kto_hittil_budsjett AS info INNER JOIN '.$hash.'regn_kto AS kto ON kto.Ktonr=info.Ktonr  where info.Ktonr='.$kto.' and info.arstall=2015 and info.periode='.$periode.';';
                                                                                                                                           //	echo 'sql1: '.$sql.'<br>';

                    /*	if ($result->num_rows == 0) {
                                                                                                                                                          $sql = 'select * from 	' . $hash . 'regn_kto AS info  where info.Ktonr=' . $kto . ';';
                                                                                                                                                          $result = $conn->query($sql);

                                                                                                                                                          //	echo '    sql: '.$sql.'<br>';
                                                                                                                                                      }
                                                                                                                                                      ;
                                                                                                                                                  */
        // } else {

        //     $sql = 'select Ktonr,Navn from 	 ' . $database . 'qp7sn_regn_kto AS info  where info.Ktonr=' . $kto . ';';
        //     $result = $db->query($sql);
        // }
        // $sql = 'select Ktonr,Navn from ' . $database . 'qo7sn_regn_kto AS info  where info.Ktonr=' . $kto . ';';
        //      $db->setQuery($sql);
        // try {
        //     $res3 = $db->loadObject();
        // } catch (Exception $e) {
        //     echo 'Error insert trans i historikk: ' . $e->getMessage() . '<br>';
        // }

        // return json_encode($res2);
        //$result->free_result();

    }

    // function oppdater_firma() {}

    //  function oppd()
    // {
    //     // $session = Factory::getSession();
    //     // $value = $session->get('klient');
    //     // $database = $this->get_database();

    //     // $db = Factory::getDbo();
    //     // $query = $db->getQuery(true);
    //     // $input = Factory::getApplication()->input;
    //     // $id = $input->get('id', 0);
    //     // $navn = $input->get('navn', 0);
    //     // $val = $input->get('val', 0);
    //     // $query = 'update ' . $database . 'qp7sn_regn_bilagsarter set ' . $navn . '="' . $val . '" where id=' . $id . ';';
    //     // $db->setQuery($query);
    //     // try {
    //     //     $result = $db->execute();
    //     //     echo json_encode($result);
    //     //     echo 'Row inserted successfully!';
    //     //     JFactory::getApplication()->close();
    //     // } catch (Exception $e) {
    //     //     echo 'Error inserting row: ' . $e->getMessage();
    //     // }
    //     // JFactory::getApplication()->close();
    // }

    public function slett()
    {
        $session = Factory::getSession();
        $value = $session->get('klient');
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $id = $input->getString('id', '');
        echo '  id: ' . $id;
        $id = $input->getString('id', '');
        $sql = 'DELETE FROM ' . $database . 'qp7sn_regn_bilagsarter WHERE id=' . $id . ';';
        $db->setQuery($sql);
        try {
            $result = $db->execute();
            echo json_encode($result);
            echo 'Row inserted successfully!';
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }
        JFactory::getApplication()->close();
    }

    public function oppdater3()
    {
        $session = Factory::getSession();
        $value = $session->get('klient');
        $database = $this->get_database();
        $db = Factory::getDbo();
        $query = $db->getQuery(true);

        $input = Factory::getApplication()->input;
        $art = $input->getString('art', '');
        $beskrivelse = $input->getString('beskrivelse', '');
        $dato = $input->getString('dato', '');
        $debet = $input->getString('debet', '');
        $kredit = $input->getString('kredit', '');
        $belop = $input->getString('belop', '');
        $tekst = $input->getString('tekst', '');

        $query = $db->getQuery(true);
        $query = 'insert into ' . $database . 'qp7sn_regn_bilagsarter ( id,beskrivelse,dato,debet,kredit,belop,tekst) ' .
            ' value ("' . $art . '","' . $beskrivelse . '","' . $dato . '","' . $debet . '","' . $kredit . '","' . $belop . '","' . $tekst . '");';
        $db->setQuery($query);
        try {
            $result = $db->execute();
            return 'Row inserted successfully!';
        } catch (Exception $e) {
            return 'Error inserting row: ' . $e->getMessage();
        }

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

    public function add()
    {
        // Logic to add an item
        echo 'add   subcontroller bilagsart ';
        Factory::getApplication()->close();
        //   $this->setRedirect('index.php?option=com_regn&view=abc&layout=edit');
    }

    public function oppdater1()
    {
        echo '       bilagsart oppdater i subcontroller   ';
        Factory::getApplication()->close();
    }

    function f_ktoinfo()
    {
        $session = Factory::getSession();
        $value = $session->get('klient');

        $input = Factory::getApplication()->input;

        $kto = $input->getString('kto');
        $dato = $input->getString('dato');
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
        // echo 'dato ' . $dato . '<br>';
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
            //echo 'periode2: '.$periode.'<br>';

            $db = $this->getDbo();
            $sql = $db->getQuery(true);

            $sql = 'SELECT * FROM ' . $database . 'qo7sn_regn_saldo WHERE ar=' . $arstall . ' AND periode=' . $periode . ';';



            // $sql = 'SELECT * FROM ' . $database . ' qo7sn_regn_saldo WHERE ar=' . $arstall . ' AND periode=' . $periode . ' AND kto=' . $kto . ';';

            $db->setQuery((string) $sql);
            try {
                return $db->loadObjectlist(); // Returns 
            } catch (RuntimeException $e) {
                return []; // Handle database errors gracefully
            }
        }
    }

    function ktosok()
    {
        $session = Factory::getSession();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $kto = $input->getString('kto');
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $database = $this->get_database();

        if ($kto == 0) {
            $kto = $input->getString('ktosok1');
        } else {
            $kto = $input->getString('ktosok');
        }
        // echo 'kto ' . $kto . '  dato ' . $dato . '<br>';




        $query = 'SELECT * FROM ' . $database . 'qp7sn_regn_kto order by Ktonr;'; //}

        if (($kto == 0) || ($kto == '')) {
            $query = 'SELECT * FROM  ' . $database . 'qp7sn_regn_kto order by Ktonr;'; //}
        } else {

            if (($kto[0] >= '0') && ($kto[0] <= '9'))
                $query = 'SELECT * FROM ' . $database . 'qp7sn_regn_kto WHERE Ktonr LIKE "%' . $kto . '%";';
            else
                $query = 'SELECT * FROM  ' . $database . 'qp7sn_regn_kto WHERE Navn LIKE "%' . strtolower($kto) . '%" order by Navn;';
        }

        $db->setQuery((string) $query);
        try {
            $retur = $db->loadObjectlist(); // Returns 
            echo $retur;
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function split_dato($dato)
    {
        $p = strpos($dato, ".");
        if ($p == 1)
            $dato = "0" + $dato;
        $p = strpos($dato, ".");
        $q = strpos($dato, ".", $p + 1);
        if ($q == 4)
            $dato = substr($dato, 0, $q - $p - 1) . "0" . substr($dato, $q - $p - 1);

        $p = strpos($dato, ".");
        $q = strpos($dato, ".", $p + 1);

        $ret = new \stdClass();
        $ret->dag = substr($dato, 0, $p);
        $ret->mnd = substr($dato, $p + 1, $q - $p - 1);
        $ret->ar = substr($dato, $q + 1);

        return $ret;
    }

    function FManed($month)
    {

        // $manded='test'; 
        //      $month = date("m", strtotime($now1));
        switch ((int)$month) {
            case 1:
                $manded = 'Januar';
                break;
            case 2:
                $manded = 'Februar';
                break;
            case 3:
                $manded = 'Mars';
                break;
            case 4:
                $manded = 'April';
                break;
            case 5:
                $manded = 'Mai';
                break;
            case 6:
                $manded = 'Juni';
                break;
            case 7:
                $manded = 'Juli';
                break;
            case 8:
                $manded = 'August';
                break;
            case 9:
                $manded = 'September';
                break;
            case 10:
                $manded = 'Oktober';
                break;
            case 11:
                $manded = 'November';
                break;
            case 12:
                $manded = 'Desember';
                break;
        }
        return $manded;
    }
    function f_oppdater()
    {

        $session = Factory::getSession();
        $database = $this->get_database();
        $db = Factory::getDbo();
        $query = $db->getQuery(true);
        $input = Factory::getApplication()->input;

        $art = $input->getString('art', '');
        $ref = $input->getString('ref');
        $bilag = $input->getString('bilagsnr');
        $buntnr = $input->getString('buntnr');
        $dato = $input->getString('dato');
        $debet = $input->getString('debet');
        $kredit = $input->getString('kredit');
        $belop = $input->getString('belop');
        $valuta = $input->getString('valuta');
        $tekst = $input->getString('tekst');
        $fdato = $this->split_dato($dato);
        $bypass = $input->getString('bypass');
        // $belop = preg_replace('/\s+/', '', $belop);
        $a = '';
        $b = " $belop";
        $z = mb_strlen($b);
        for ($i = 1; $i < $z; $i++)
            if (!(($b[$i] == ' ') || (bin2hex($b[$i]) == "c2") || (bin2hex($b[$i]) == "a0")))
                $a = $a . $b[$i];
        // str_replace(' ', '', $b);
        $belop = (float)$a;
        if (!($valuta == '0')) {
            $currency = substr($valuta, 4);
            // echo '$currency: ' . $currency . '  $valuta: ' . $valuta . '  $rate: ' . $rate . '<br>';
            $valuta = substr($valuta, 0, 3);
            $currency = str_replace(",", ".", $currency);
            $rate = (float) fdiv($belop, $currency);
            // echo '$currency: ' . $currency . '  $valuta: ' . $valuta . '  $rate: ' . $rate . '<br>';
        } else {
            $currency = 0;
            $valuta = 'NOK';
            $rate = 0; //(NULL);
        }
        if ($dato[2] == '.')
            $dato = $this->base_dato($dato);
        $periode = $this->FManed($fdato->mnd);

        if ($bypass == "false") {

            //    $dato = $fdato->ar . '-' . $fdato->mnd . '-' . $fdato->dag;




            // sjekke først om poarwn er valuta
            $query = $db->getQuery(true);
            $query = 'select * from qo7sn_regn_hist where currency_amount!=' . $currency . ' and  ABS(DATEDIFF(dato, "' . $dato . '")) <= 2;';
            $db->setQuery((string) $query);
            try {
                $valutaliste = $db->loadObjectlist();
                for ($j = 0; $j < count($valutaliste); $j++) {
                    $valutaliste[$j]->base = 'valuta';
                };
            } catch (RuntimeException $e) {
                echo 'Error inserting row: ' . $e->getMessage();
            }


            //sjekke også om det matcher med norsk valuta
            // $query = 'select * from ' . $database . 'qo7sn_regn_hist where dato="' . $dato . '" and belop="' . $belop . '" and debet="' . $debet . '" and kredit="' . $kredit . '";';
            $query = 'select * from ' . $database . 'qo7sn_regn_hist where  belop=' . $belop . ' and ABS(DATEDIFF(dato, "' . $dato . '")) <= 2;';
            $db->setQuery((string) $query);

            try {
                $hist = $db->loadObjectlist(); // Returns 

                if ($hist) {
                    for ($j = 0; $j < count($hist); $j++) {
                        $hist[$j]->base = 'hist ';
                    };

                    // $hi = json_encode($hist);
                    //              echo $hi;
                    // JFactory::getApplication()->close();
                    // return;
                }
            } catch (RuntimeException $e) {
                echo 'Error inserting row: ' . $e->getMessage();
            }
            // if (($hist) || ($trans))
            // JFactory::getApplication()->close();

            $query = $db->getQuery(true);
            $query = 'select * from ' . $database . 'qo7sn_regn_trans where belop=' . $belop . ' and ABS(DATEDIFF(dato, "' . $dato . '")) <= 2;';
            $db->setQuery((string) $query);

            try {
                $trans = $db->loadObjectlist(); // Returns 
                if ($trans) {
                    for ($j = 0; $j < count($trans); $j++) {
                        $trans[$j]->base = 'trans';
                    };
                    $tr = json_encode($trans);
                    //               echo  $tr;
                    // JFactory::getApplication()->close();
                    // return;
                }
            } catch (RuntimeException $e) {
                echo 'Error inserting row: ' . $e->getMessage();
            }

            $rettrans = [];
            if (!empty($hist))
                $rettrans[] = $hist;
            if (!empty($trans))
                $rettrans[] = $trans;
            if (!empty($valutaliste))
                $rettrans[] = $valutaliste;


            // if (($hist) || ($trans))
            if (!empty($rettrans)) {
                echo json_encode($rettrans);
                JFactory::getApplication()->close();
            }
        }


        //3    echo $belop . ' : ' . $valuta . ' : ' . $currency . ' : ' . $rate . '<br>';
        // if (($dato[4] == '-') && ($dato[7] == '-')) {
        // } else {
        //     $i = strpos($dato, '-');
        //     if ($i == 1)
        //         $dato = "0" . $dato;
        //     $i = strpos($dato, '-');
        //     $j = strpos($dato, '-', ++$i);
        //     if ($j == 4)
        //         $dato = substr($dato, 0, --$j) . '0' . substr($dato, $j);
        //     $dato = substr($dato, 6, 4) . '-' . substr($dato, 3, 2) . '-' . substr($dato, 0, 2);

        //     //	echo 'dato2 '.$dato;
        // }
        // if ($belop == 0)
        //     $belop = '(NULL)';

        $query = $db->getQuery(true);
        $query = 'INSERT INTO ' . $database . 'qo7sn_regn_trans  (Ref,bilag,Dato,debet,kredit,belop,currency_amount,currency,currency_rate,tekst,Buntnr,Regdato,Bilagsart,periode)'
            . ' VALUES ("' . $ref . '","' . $bilag . '","' . $dato . '","' . $debet . '","' . $kredit . '","' . $belop . '","'
            . $currency . '","' . $valuta . '","' . $rate . '","' . $tekst . '","' . $buntnr . '","' . date("Y-m-d") . '","' . $art . '","' . $periode . '");';
        $db->setQuery($query);

        try {
            $ret = $db->Execute(); // Returns 
            echo "pass";
            JFactory::getApplication()->close();


            // return;
        } catch (RuntimeException $e) {
            $error = 'Error inserting row: ' . $e->getMessage();
        }
    }

    function testAA()
    {

        echo 'test';
    }
    function periode()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $per = $input->getString('per', '');
        $query = $db->getQuery(true);
        $query = ' SELECT Periodenavn FROM ' . $database . 'qo7sn_regn_perioder where nr="' . $per . '";';
        $db->setQuery((string) $query);
        $messages = $db->loadAssoc();
        // return $messages;
        return 'test';
    }
}
