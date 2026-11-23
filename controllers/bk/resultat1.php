<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

class RegnControllerResultat1 extends BaseController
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
    function visn()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $input = Factory::getApplication()->input;
        $ktonr = $input->getString('ktonr', '');
        $visn = $input->getString('visn', '');
        $sql = 'update ' . $database . 'qo7sn_regn_kto1 set  visn="' . $visn . '"where ktonr="' . $ktonr . '";';
        $db->setQuery($sql);
        try {
            $result = $db->execute();
            return $result;
            // JFactory::getApplication()->close();
        } catch (Exception $e) {
            echo 'Error inserting row: ' . $e->getMessage();
        }
    }
}
