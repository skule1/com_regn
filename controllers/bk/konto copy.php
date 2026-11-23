<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

class RegnControllerKonto extends BaseController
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

        $faktor = 1 + $faktor / 100;
        $sql = $db->getQuery(true);
        // if ($kategori == "frisok")
        $sql = 'update  qo7sn_regn_saldo a inner join qo7sn_regn_saldo b '
            . 'ON a.kto=b.kto AND a.periode=b.periode and a.periode=b.periode and a.ar=b.ar-1  SET a.budsjett=b.belop WHERE a.ar=' . $ar . ';';
        $db->setQuery($sql);
        try {
            $svar = $db->execute(); // Returns an array of associative arrays
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }


    function f_debet_oppdat_bev()
    {
        global $hash, $conn;
        $ar = $_POST['ar'];
        $per = $_POST['per'];
        $kto = $_POST['kto'];

        $sql = 'select sum(belop) as ss, count(belop) as cnt from ' . $hash . 'regn_hist where debet=' . $kto;
        if ($ar != 'Alle år')
            $sql = $sql . ' and Regnskapsar=' . $ar;
        if ($per != 'Alle perioder')
            $sql = $sql . ' and periode="' . $per . '"';
        $sql = $sql . ';';
        //echo $sql . '<br>';
        $result = $conn->query($sql);
        $temparray1 = array();
        while ($row = mysqli_fetch_assoc($result))
            $temparray1 = $row;

        echo json_encode($temparray1);
    }

    function sok()
    {
        $database = $this->get_database();
        $db = JFactory::getDBO();
        $input = Factory::getApplication()->input;
        $sok = $input->get('sok', 0);
        $kategori = $input->get('kategori', 0);
        $limit = $input->get('limit', 10);
        $sql = $db->getQuery(true);
        if ($kategori == "frisok")
            $sql = 'select * from ' . $database . 'qo7sn_regn_hist where Tekst like "%' . $sok . '%"  or kontoinfo like "%' . $sok . '%"  limit ' . $limit . ';';
        // elseif ($kategori == "Beløp")
        $db->setQuery($sql);
        try {
            $svar = $db->loadObjectlist(); // Returns an array of associative arrays
            $svar = json_encode($svar);
            echo $svar;
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }

    function lagre()
    {
        $db = Factory::getDbo();
        $database = $this->get_database();
        $sql = $db->getQuery(true);
        $input = Factory::getApplication()->input;
        $kontotype = $input->post->get('kontotype', '', 'string');
        $model = $this->getModel('konto');
        $kontotyper = $model->kontotyper();

        if (!in_array($kontotype, $kontotyper)) {
            $sql = $db->getQuery(true);
            $sql = 'insert into ' . $database . 'qo7sn_regn_ktotyper (kontotype) values ("' . $kontotype . '");';
            $db->setQuery($sql);
            try {
                $db->execute();
                echo json_encode(['success' => true, 'message' => 'Kontotype lagret']);
            } catch (RuntimeException $e) {
                echo json_encode(['success' => false, 'message' => 'Error inserting row: ' . $e->getMessage()]);
            }
        }
    }

    function f_kredit_oppdat_bev()
    {
        global $hash, $conn;
        $ar = $_POST['ar'];
        $per = $_POST['per'];
        $kto = $_POST['kto'];

        $sql = 'select sum(belop) as ss, count(belop) as cnt from ' . $hash . 'regn_hist where kredit=' . $kto;
        if ($ar != 'Alle år')
            $sql = $sql . ' and Regnskapsar=' . $ar;
        if ($per != 'Alle perioder')
            $sql = $sql . ' and periode="' . $per . '"';
        $sql = $sql . ';';
        //echo $sql . '<br>';
        $result = $conn->query($sql);
        $temparray1 = array();
        while ($row = mysqli_fetch_assoc($result))
            $temparray1 = $row;

        echo json_encode($temparray1);
    }

    function offs1()
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $input = JFactory::getApplication()->input;
        $kto = $input->post->get('kto', '', 'string');
        $ar = $input->post->get('ar', '', 'string');
        $per = $input->post->get('per', '', 'string');
        $sort = $input->post->get('sort', '', 'string');
        $rekke = $input->post->get('rekke', '', 'string');
        $ant = $input->post->get('ant', '', 'string');
        $offset = $input->post->get('offset', '', 'string');


        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_kto   where Ktonr=' . $kto . ';';
        //	echo $kto.'  '.	$ar.'  '. $per.'  '. $sort.'  '. $rekke.'  '. $ant;
        if ($ar == "Alle år" && $per == "Alle perioder")
            $sql = 'select * from qo7sn_regn_hist where (debet=' . $kto . ' or kredit=' . $kto . ')';
        elseif ($per == "Alle perioder")
            $sql = 'select * from qo7sn_regn_hist where (debet=' . $kto . ' or kredit=' . $kto . ') and year(Dato)=' . $ar;
        elseif ($ar == "Alle år")
            $sql = 'select * from qo7sn_regn_hist where (debet=' . $kto . ' or kredit=' . $kto . ')  and Periode="' . $per . '"';
        else
            $sql = 'select * from qo7sn_regn_hist where (debet=' . $kto . ' or kredit=' . $kto . ') and Periode="' . $per . '" and  year(Dato)=' . $ar;

        $sqld = 'select sum(belop) from qo7sn_regn_hist where (debet=' . $kto . ') and Periode="' . $per . '" and  year(Dato)=' . $ar;
        $sqlk = 'select sum(belop) from qo7sn_regn_hist where (kredit=' . $kto . ') and Periode="' . $per . '" and  year(Dato)=' . $ar;

        if ($sort == "Dato")
            $sql = $sql . ' order by Dato ';
        elseif ($sort == "Beløp")
            $sql = $sql . ' order by belop ';
        else
            $sql = $sql . ' order by ref ';

        if ($rekke == "Ned")
            $sql = $sql . ' desc ';

        $sql = $sql . ' limit ' . $ant . ' offset ' . $offset;

        $sql = $sql . ';';

        $db->setQuery($sql);
        // $result = $db->loadObject();
        // echo $result;
        // JFactory::getApplication()->close();

        try {
            $svar = $db->loadObjectlist(); // Returns an array of associative arrays
            ///echo $svar;
            $j = json_encode($svar);
            echo $j;
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }
    function hent_kto()
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $input = JFactory::getApplication()->input;
        $kto = $input->post->get('kto', '', 'string'); // Adjust type as needed
        $sql = 'select * from qo7sn_regn_kto   where Ktonr=' . $kto . ';';
        $db->setQuery($sql);
        // $result = $db->loadObject();
        // echo $result;
        // JFactory::getApplication()->close();

        try {
            $svar = $db->loadObject(); // Returns an array of associative arrays
            ///echo $svar;
            echo json_encode($svar);
            JFactory::getApplication()->close();
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }




        // try {
        //     echo $db->loadObject(); // Returns 
        // } catch (RuntimeException $e) {
        //     echo 'Error inserting row: ' . $e->getMessage();
        // }
        //
        JFactory::getApplication()->close();
    }


    function oppdfirma()
    {
        $db = Factory::getDbo();
        $sql = $db->getQuery(true);
        $input = JFactory::getApplication()->input;
        $firma = $input->post->get('firma', '', 'string'); // Adjust type as needed
        $kto = $input->post->get('kto', '', 'string');
        $ar = $input->post->get('ar', '', 'string');
        $periode = $input->post->get('periode', '', 'string');
        $sort = $input->post->get('sort', '', 'string');
        $retn = $input->post->get('retn', '', 'string');
        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_firma   ;';
        $db->setQuery($sql);
        try {
            $firma = $db->loadObject(); // Returns an array of associative arrays
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
        $konfig = json_decode($firma->konfig);
        $konfig->kto = $kto;
        $konfig->ar = $ar;
        $konfig->periode = $periode;
        $konfig->sort = $sort;
        $konfig->retn = $retn;
        $konfig = json_encode($konfig);
        $sql = 'update qo7sn_regn_firma set konfig=\'' . $konfig . '\'';
        $db->setQuery($sql);
        try {
            $db->execute();
            echo json_encode(['success' => true, 'message' => 'Firma oppdatert']);
        } catch (RuntimeException $e) {
            echo json_encode(['success' => false, 'message' => 'Error updating firma: ' . $e->getMessage()]);
        }



        $sql = $db->getQuery(true);
        $sql = 'select * from qo7sn_regn_firma   ;';
        $db->setQuery($sql);
        try {
            $firma = $db->loadObject(); // Returns an array of associative arrays
        } catch (RuntimeException $e) {
            return []; // Handle database errors gracefully
        }
    }
}
