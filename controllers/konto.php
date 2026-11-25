<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

 ROUND(a.budsjett, -2)class RegnControllerKonto extends BaseController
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


    function oppdater_budsjett()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $input = Factory::getApplication()->input;
        $faktor = $input->get('faktor', 0);
        $ar = $input->get('ar', 0);
        if (is_numeric($faktor))
            $faktor = 1 + $faktor / 100;
        $sql = $db->getQuery(true);
        // if ($kategori == "frisok")
        $sql = 'update    ' . $database . 'qo7sn_regn_saldo a inner   ' . $database . 'join qo7sn_regn_saldo b '
            . 'ON a.kto=b.kto AND a.periode=b.periode and a.periode=b.periode and a.ar=b.ar-1  SET a.budsjett= ROUND(b.belop, -2) WHERE a.ar=' . $ar . ';';
        $db->setQuery($sql);
        try {
            $svar = $db->execute(); // Returns an array of associative arrays
            // JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            $this->setError($e->getMessage());
        }
    }

    function oppdater_budsjettfelt()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $input = Factory::getApplication()->input;
        $ar = $input->get('ar', 0);
        $kto = $input->get('kto', 0);
        $periode = $input->get('periode', 0);
        $felt = $input->get('felt', 0);


        $sql = $db->getQuery(true);
        $sql = 'update  ' . $database . 'qo7sn_regn_saldo set budsjett=' . $felt . ' where ar=' . $ar . ' and periode=' . $periode . ' and kto=' . $kto . ';';
        $db->setQuery($sql);
        try {
            $svar = $db->execute(); // Returns an array of associative arrays
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            $this->setError($e->getMessage());
        }
    }




    function oppdater_ktobudsjettfelt()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $input = Factory::getApplication()->input;
        $ar = $input->get('ar', 0);
        $kto = $input->get('kto', 0);
        $sum = $input->get('sum', 0) / 12;


        $sql = $db->getQuery(true);
        for ($i = 1; $i < 13; $i++) {
            $sql = 'update  ' . $database . 'qo7sn_regn_saldo set budsjett=' . $sum . ' where ar=' . $ar . ' and periode=' . $i . ' and kto=' . $kto . ';';
            $db->setQuery($sql);
            try {
                $svar = $db->execute(); // Returns an array of associative arrays
            } catch (RuntimeException $e) {
                $this->setError($e->getMessage());
            }
        }
    }
}
