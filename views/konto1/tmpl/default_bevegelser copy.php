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







if (session_status() === PHP_SESSION_ACTIVE) {
  echo "Session is started<br>";
} else {
  echo "Session is not started<br>";
}
echo "ktonr: " . $_SESSION['ktonr'] . "<br>";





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



$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

if ($username)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

$value = $session->get('klient');
$model = $this->getModel('konto');
$kontoer = $model->kontoer();
$regnskapsar = $model->firma()->regnskapsar;
$regnskapsars = $model->regnskaopsars();
$perioder = $model->perioder();



if (isset($_SESSION['ktonr']))
  $ktonr = $_SESSION['ktonr'];

if (isset($_SESSION['regnskapsar']))
  $regnskapsar = $_SESSION['regnskapsar'];

if (isset($_SESSION['periode']))
  $periode = $_SESSION['periode'];

if (isset($_SESSION['antall']))
  $antall = $_SESSION['antall'];



if (isset($_GET['ktonr'])) {
  $ktonr = $_GET['ktonr'];
  $_SESSION['ktonr'] = $ktonr;
}
if (isset($_GET['regnskapsar'])) {
  $regnskapsar = $_GET['regnskapsar'];
  $_SESSION['regnskapsar'] = $regnskapsar;
}
if (isset($_GET['periode'])) {
  $periode = $_GET['periode'];
  $_SESSION['periode'] = $periode;
}
if (isset($_GET['antall'])) {
  $antall = $_GET['antall'];
  $_SESSION['antall'] = $antall;
}



?>
<form action="">
  <table class="table1">
    <tr>
      <td>

        <select name="kto" id="kto" onchange="ktoselect2()">
          <?php foreach ($kontoer as $konto) { ?>
            <option
              <?php if (isset($_SESSION['ktonr'])) {
                if ($konto->Ktonr == $_SESSION['ktonr'])
                  echo 'selected';
              } ?>
              value="<?php echo $konto->Ktonr; ?>"><?php echo $konto->Ktonr . ' ' . $konto->Navn; ?></option>
          <?php } ?>
        </select>
      </td>
      <td>
        &nbsp;&nbsp;Regnskapsar:
        <select name="arselect" id="ar" onchange="arselect2()">
          <?php foreach ($regnskapsars as $ar) { ?>
            <option <?php if (isset($_SESSION['regnskapsar']))
                      if ($ar == $_SESSION['regnskapsar'])
                        echo 'selected';  ?>
              value="<?php echo $ar; ?>"><?php echo $ar; ?></option>
          <?php } ?>
      </td>
      <td>
        &nbsp;&nbsp; Periode:
        <select name="perselect" id="periode" onchange="perselect2()">
          <?php foreach ($perioder as $per) { ?>
            <option <?php if (isset($_SESSION['periode']))
                      if ($per->Periodenavn == $_SESSION['periode'])
                        echo 'selected';  ?>
              value="<?php echo $per->Periodenavn; ?>"><?php echo $per->Periodenavn; ?></option>
          <?php } ?>
      </td>

      <td>
        &nbsp;&nbsp; Antall:
         <input type="number" style="width: 60px;" id="antall" name="antall" value="<?php echo isset($_SESSION['antall']) ? $_SESSION['antall'] : 10; ?>" onchange="antallselect()">
      </td>
    </tr>
  </table>
</form>
<br>


<div class="tab">
  <button class="tablinks" onclick="altemp('bevegelser')">Bevegelser</button>
  <button class="tablinks" onclick="altemp('sok')">Søk</button>
  <button class="tablinks" onclick="altemp('Kontoliste')">Rapportlinjer</button>
  <button class="tablinks" onclick="altemp('Kontoinfo')">Kontoinfo</button>
  <button class="tablinks" onclick="altemp( 'Saldoliste')">Saldoliste</button>
  <button class="tablinks" onclick="altemp('Sporring')">Kunder</button>
  <button class="tablinks" onclick="altemp('Rapporter')">Leverandører</button>
  <!-- <button class="tablinks" onclick="openCity(event, 'import1')">Import/eksport</button> -->
</div>



<script>
  function altemp(template) {
    console.log('altemp ' + template);
    const url = "index.php?option=com_regn&view=konto&layout=default_" + template + " &ktonr=" + document.getElementById("kto").value;
    console.log('url ', url);

    window.location.href = url;
  }
</script>
<?php

$fmt = new NumberFormatter('nb_NO', NumberFormatter::CURRENCY);
// foreach ($kontoer as $konto) {
//   echo  $konto->Ktonr . ' ' . $konto->Navn . '<br>';
// }
$nr=1;
$ktonr = $_GET["ktonr"];
//echo $ktonr;
$poster = $model->kontoposter($ktonr);
$p = [5, 10, 5, 10, 10, 10, 10, 30, 30]
?>
<form action="">
  <table>
    <tr>
      <th style="width: 5px;">nr</th>
      <th style="width: 10px;">Ref</th>
      <th style="width: 5px;">Art</th>
      <th style="width: 150;">Dato</th>
      <th style="width: 50px;">Debet</th>
      <th style="width: 50px;">Kredit</th>
      <th style="width: 50px;">Beløp</th>
      <th style="width: 300px;">Tekst</th>
      <th style="width: 300px;">Info</th>
    </tr>


    </tr>
    <?php foreach ($poster as $post) {
      $ir = '<tr><td>' .$nr++.
        '</td><td>' . $post->ref .
        '</td><td>' . $post->Bilagsart .
        '</td><td style="text-align: right; width: 80px;">' . date('d.m.Y',  strtotime($post->Dato))  .
        '</td><td>' . $post->debet .
        '</td><td>' . $post->kredit .
        '</td><td style="text-align: right;" width="100px;">' .  number_format($post->belop, 2, ',', '.').                                          // $fmt->formatcurrency($post->belop, "NOK") .
        '</td><td class="txt">' . $post->Tekst .
        '</td><td class="txt">' . $post->kontoinfo .
        '</td></tr>';
      echo $ir;
    } ?>
  </table>
</form>

echo 'ferdig<br>';
<!-- 
// $bevegelser = $model->getListQuery1($ktonr);
// foreach ($bevegelser as $bevegelse) {

$app = \Joomla\CMS\Factory::getApplication();

$app->redirect(
    'index.php?option=com_regn&view=konto&layout=default'
);
?>

bevegelse| -->