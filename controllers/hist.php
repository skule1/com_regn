<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
// use Joomla\CMS\Log\Log;

            // $logOptions = ['text_file' => 'com_regn_installer.log.php' // Name of the file  ];

            // 2. Register the logger. 
            // We assign a "category" tag ('installer-errors') to filter our messages later.
            // Log::addLogger($logOptions, Log::ALL, ['installer-errors']);

//class AbcController extends BaseController
class RegnControllerHist extends BaseController
{


    function get_database()
    {
        //
        $user = JFactory::getUser();
        $username = $user->username;
        $database = $user->authProvider;
        if ($database) {
            if (($database[0] == "X") || ($database[0] == "$"))
                $database = substr($database, 1);
            $database = $database . '.';
        }
        return $database;
        //  $model->oppdater_user($user);
    }
    public function periode()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $periode = $input->getString('periode', '');
        if ($periode != "Alle") {
            $query = $db->getQuery(true);
            $query = 'update ' . $database . 'qo7sn_regn_firma set periode="' . $periode . '";';
            $db->setQuery((string) $query);
            try {
                return $db->Execute(); // Returns 
            } catch (RuntimeException $e) {
                return []; // Handle database errors gracefully
            }
        }
    }

    function histoppdat()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $debet = $input->getString('debet', '');
        $kredit = $input->getString('kredit', '');
        $belop = $input->getString('belop', '');
        $date = $input->getString('date', '');
        $bilagsart = $input->getString('bilagsart', '');
        $ref = $input->getString('ref', '');


        $query = $db->getQuery(true);
        $query = 'select * from  ' . $database . 'qo7sn_regn_hist where ref=' . $ref;
        $db->setQuery((string) $query);
        try {
            $fh = $db->loadObject(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }

        $query = $db->getQuery(true);
        $query = 'update  ' . $database . 'qo7sn_regn_hist set '
            . 'debet="' . $debet . '", kredit="' . $kredit . '", belop="' . $belop . '",bilagsart="' . $bilagsart . '", dato="' . $date . '"'
            . 'where ref=' . $ref;
        $db->setQuery((string) $query);
        try {
            $http_response_header = $db->execute(); // Returns 
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }

            // 1. Define the configuration for your log file

   
// Logging a standard piece of information
// Log::add('Historikk endret: ref:'.$ref.' forrige post: ('.$fh->bilagsart.',"'.$fh->date.','.$fh->debet.','.$fh->$kredit.') endret til  ('.$bilagsart.',"'.$date.','.$debet.','.$kredit.')' Log::INFO, 'installer-errors');







// // Logging an error or warning
// $failedExtension = 'com_broken_plugin';
// Log::add("Failed to process the installer package for: " . $failedExtension, Log::ERROR, 'installer-errors');
    }

    function sort()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $sort = $input->getString('sort', '');
        $id_valg_ar = $input->getString('id_valg_ar', '');
        $id_periode = $input->getString('id_periode', '');
        $desc = $input->getString('desc', '');
        $count = $input->getString('count', '');
        $filter = $input->getString('filter', '');
        // $bount = $input->getString('bount', '');
        $dato = $input->getString('dato', '');
        // $saldo = $input->getString('saldo', '');



        $query = $db->getQuery(true);
        $query = 'select * from  ' . $database . 'qo7sn_regn_firma;';
        $db->setQuery((string) $query);
        try {
            $firma = $db->loadObject(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefull

        }

        $konfigA = $firma->konfig;
        $konfig = json_decode($konfigA);
        $konfig->ar = $id_valg_ar;
        $konfig->periode = $id_periode;
        $konfig->ant_post = $count;
        $konfig->sort = $sort;
        $konfig->retn = $desc;
        $konfig1 = json_encode($konfig);



        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_firma set periode="' . $id_periode  . '",regnskapsar="' . $id_valg_ar . '", konfig=\'' . $konfig1 . '\';';
        $db->setQuery((string) $query);
        try {
             $db->Execute(); // Returns 
            echo "pass";
            JFactory::getApplication()->close();             
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }


    function saldovisning()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $saldovisning = Factory::getApplication()->input->getString('saldovisning', '');
        $query = $db->getQuery(true);
        $query = 'select * from  ' . $database . 'qo7sn_regn_firma ';
        $db->setQuery((string) $query);
        try {
            $firma = $db->loadObject();;
        } catch (Exception $e) {
            echo 'Error fetching row: ' . $e->getMessage() . '<br>';
        }
        $kon = json_decode($firma->konfig, true);
        $kon["saldovisning"] = $saldovisning;
        $firma->konfig = json_encode($kon);
        $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\'; ';
        $db->setQuery((string) $query);
        $res = $db->execute();
        return $firma->konfig;



        // if ($firma->periode != "Alle")
        //     $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\', regnskapsar=' . $firma->regnskapsar . ', periode="' . $firma->periode . '"; ';
        // else
        //     $query = 'update ' . $database . 'qo7sn_regn_firma set konfig=\'' . $firma->konfig . '\', regnskapsar=' . $firma->regnskapsar . '; ';
        // $db->setQuery((string) $query);
        // $res = $db->execute();
        // //  return $message;
    }
    public function ar()
    {
        $database = $this->get_database();
        $db = Factory::getDbo();
        $input = Factory::getApplication()->input;
        $ar = $input->getString('ar', '');
        $query = $db->getQuery(true);
        $query = 'update ' . $database . 'qo7sn_regn_firma set regnskapsar="' . $ar . '";';
        $db->setQuery((string) $query);
        try {
            return $db->Execute(); // Returns 
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }
}
