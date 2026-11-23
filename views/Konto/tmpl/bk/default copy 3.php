<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2019 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted access');

/*
loadResult() : single value from one resourcebundle_get_error_code
loadRow() : Single record use index id   (returns an indexed array from a single record in the table:)
loadAssoc() : Single record  use fieldname      (returns an associated array from a single record in the table:)
loadObject() : php object (loadObject returns a PHP object from a single record in the table:)
loadColumn() : all records from a singel coloumn (returns an indexed array from a single column in the table:)
loadColumn($index)  : all records from multiple records (returns an indexed array from a single column in the table:)
loadRowList() :     (returns an indexed array of indexed arrays from the table records returned by the query:)
loadAssocList()  :  (returns an indexed array of associated arrays from the table records returned by the query:)
loadAssocList($key) :  (returns an associated array - indexed on 'key' - of associated arrays from the table records returned by the query:)
loadAssocList($key, $column) :  ( returns an associative array, indexed on 'key', of values from the column named 'column' returned by the query:)
loadObjectList()  :  (returns an indexed array of PHP objects from the table records returned by the query:)
loadObjectList($key) :  (returns an associated array - indexed on 'key' - of objects from the table records returned by the query:)
https://docs.joomla.org/Special:MyLanguage/Selecting_data_using_JDatabase 
*/


?>


<h1>
  <?php echo $this->msg; ?>
</h1>

<?php


//use Joomla\CMS\Factory;
//  Factory::getApplication();

use Joomla\CMS\Factory as JFactory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;

// Oppsett  for style og javascripts:

$wa = JFactory::getApplication()
  ->getDocument()
  ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/konto.css'
);
$wa->registerAndUseScript(
  'com_regn.script',
  'components/com_regn/js/konto.js',
  [],
  ['defer' => true]
);



defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;












// if (session_status() === PHP_SESSION_ACTIVE) {
//   echo "Session is started<br>";
//   echo "ktonr: " . $_SESSION['ktonr'] . "<br>";
// } else {
//   echo "Session is not started<br>";
// }



if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

foreach ($_SESSION as $key => $value)
  if ($key != 'joomla') {
    echo $key . " = ";
    print_r($value);
    echo "<br>";
  }

$session = JFactory::getSession();
$session->set('startpnt', '-1');


$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;











$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

if ($username)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

$value = $session->get('klient');
$model = $this->getModel('konto');
$kontoer = $model->kontoer();
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;

$regnskapsar = $firma->regnskapsar;
$konfig = json_decode($firma->konfig);
//$antall = 20;

// if (isset($_SESSION['ktonr']))
//   $ktonr = $_SESSION['ktonr'];

// if (isset($_SESSION['regnskapsar']))
//   $regnskapsar = $_SESSION['regnskapsar'];

// if (isset($_SESSION['periode']))
//   $periode = $_SESSION['periode'];

// if (isset($_SESSION['antall']))
//   $antall = $_SESSION['antall'];








// if (isset($_GET['ktonr'])) {
//   $ktonr = $_GET['ktonr'];
//   $_SESSION['ktonr'] = $ktonr;
// }
// if (isset($_GET['regnskapsar'])) {
//   $regnskapsar = $_GET['regnskapsar'];
//   $_SESSION['regnskapsar'] = $regnskapsar;
// }
// if (isset($_GET['periode'])) {
//   $periode = $_GET['periode'];
//   $_SESSION['periode'] = $periode;
// }
// if (isset($_GET['antall'])) {
//   $antall = $_GET['antall'];
//   $_SESSION['antall'] = $antall;
// }



?>
<form action="">
  <table class="table1">
    <tr>
      <td>

        <select class="select" name="kto" id="kto" onchange="select2()">
          <?php foreach ($kontoer as $konto) { ?>
            <option
              <?php {
                if (!property_exists($konfig,"konto"))
                  $konfig->konto = $konto->Ktonr;
                if ($konto->Ktonr == $konfig->konto)
                  echo 'selected';
              } ?>
              value="<?php echo $konto->Ktonr; ?>"><?php echo $konto->Ktonr . ' ' . $konto->Navn; ?></option>
          <?php } ?>
        </select>
      </td>
      <td>
        &nbsp;&nbsp;Regnskapsar:
        <select name="arselect" id="ar" onchange="select2()">
          <?php foreach ($regnskapsars as $ar) { ?>
            <option <?php
                    if ($ar == $konfig->ar)
                      echo 'selected';  ?>
              value="<?php echo $ar; ?>"><?php echo $ar; ?></option>
          <?php } ?>
      </td>
      <td>
        &nbsp;&nbsp; Periode:
        <select name="perselect" id="periode" onchange="select2()">
          <?php foreach ($perioder as $per) { ?>
            <option <?php
                    if ($per->Periodenavn == $konfig->periode)
                      echo 'selected';  ?>
              value="<?php echo $per->Periodenavn; ?>"><?php echo $per->Periodenavn; ?></option>
          <?php } ?>
      </td>

      <td>
        &nbsp;&nbsp; Antall:
        <!-- <input type="number" style="width: 60px;" id="antall" name="antall" value="< ?php echo $konfig->ant_post; ?>" onchange="antallselect()"> -->
        <input type="number" style="width: 60px;" id="antall" name="antall" value="<?php echo $konfig->ant_post;  ?>" onchange="select2()">
      </td>

      <td>&nbsp;&nbsp;
        <input type="button" value="|<">&nbsp;
        <input type="button" value="<<">&nbsp;
        <!-- <input type="button" value="<">&nbsp;
      <input type="button" value=">">&nbsp; -->
        <input type="button" value=">>">&nbsp;
        <input type="button" value=">|">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;.
      </td>
    </tr>
  </table>
</form>
<br>


<div class="tab">
  <button class="tablinks1" onclick="altemp('bevegelser')">Bevegelser</button>
<button class="tablinks" onclick="altemp('Kontoinfo')">Kontoinfo</button>
  <!-- <button class="tablinks1" onclick="altemp('bevegelser')">Bevegelser</button>
  <button class="tablinks2" onclick="altemp('sok')">Søk</button>
  <button class="tablinks3" onclick="altemp('Kontoliste')">Rapportlinjer</button>
  <button class="tablinks" onclick="altemp('Kontoinfo')">Kontoinfo</button>
  <button class="tablinks" onclick="altemp( 'Saldoliste')">Saldoliste</button>
  <button class="tablinks" onclick="altemp('Sporring')">Kunder</button>
  <button class="tablinks" onclick="altemp('Rapporter')">Leverandører</button> -->
  <!-- <button class="tablinks" onclick="openCity(event, 'import1')">Import/eksport</button> -->
</div>
<!--  
<style>
    .tab {
    overflow: hidden;
 /*   border: 1px solid #751111;*/
    background-color: #f1f1f1;

  }

  .tab button {
    background-color: inherit;
    float: left;

 /*   outline: 10px;*/
    cursor: pointer;
    padding: 14px 16px;
    transition: 0.3s;
    /*     border-radius: 30px 0px 0px 0px;*/
    clip-path: polygon(10% 0%, 100% 0%, 100% 100%, 0% 100%);
  /*  border: 1px solid #a85f5f;*/
  }

  .tab button:hover {
    background-color: #b35555;
  }

  .tab button.active {
    background-color: #ccc;
  }

  .tabcontent {
    display: none;
    padding: 6px 12px;
 /*   border: 1px solid #ccc;
    border-top: none;*/
  }


  table,select {
   /* width: 100px;*/
    padding: 12px 20px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
   /* margin-top: 6px;
    margin-bottom: 16px;*/
    resize: vertical;
    background-color: bisque;
  }
  

</style> -->