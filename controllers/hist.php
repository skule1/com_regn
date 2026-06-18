<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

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
        $query = 'update ' . $database . 'qo7sn_regn_firma set periode="' . $id_periode  . '",regnskapsar="'. $id_valg_ar.'", konfig=\'' . $konfig1 . '\';';
        $db->setQuery((string) $query);
        try {
            return $db->Execute(); // Returns 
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
