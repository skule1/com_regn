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
defined('_JEXEC') or die;
use Joomla\CMS\Factory;

//use Joomla\CMS\Factory;
//  Factory::getApplication();

// use Joomla\CMS\Factory as JFactory;
// use Joomla\CMS\WebAsset\WebAssetManager;
// use Joomla\CMS\Router\Route;

// Oppsett  for style og javascripts:









$wa = Factory::getApplication()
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










// $wa = Factory::getApplication()
//   ->getDocument()
//   ->getWebAssetManager();
// $wa->useScript('jquery');
// $wa->registerAndUseStyle(
//   'com_regn.style',
//   'components/com_regn/css/konto.css'
// );
// $wa->registerAndUseScript(
//   'com_regn.script',
//   'components/com_regn/js/konto.js',
//   [],
//   ['defer' => true]
// );





// use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;




if (isset($_GET['layout'])) {
  $ktonr = $_GET['ktonr'];
  $regnskapsar = $_GET['regnskapsar'];
  $periode = $_GET['periode'];
  $antall = $_GET['antall'];

    //   echo $this->loadTemplate('bevegelser');
    // return;
}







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



$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

// $regnskapsar = $model->firma()->regnskapsar;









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

if (isset($_GET['csv'])) {
  $ktonr = $_GET['csv'];
       echo $this->loadTemplate('csv');
    return;
}


if (isset($_GET['ny_konto'])) {
  $ktonr = $_GET['ny_konto'];
      echo $this->loadTemplate('ny_konto');
    return;
}


if (isset($_GET['angre'])) {
  $ktonr = $_GET['angre'];
       echo $this->loadTemplate('angre');
    return;
}

if (isset($_GET['ktonr'])) {
  $ktonr = $_GET['ktonr'];
      echo $this->loadTemplate('bevegelser');
    return;
}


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
<form action="" method="get">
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
                    if ($ar == $regnskapsar)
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
      <td>
        <button type="submit" name="angre"><u>Angre</button></u></button>
     </td><td>
        <button type="submit" name="csv" ><u>Lagre csv backup</u></button></button></td><td>
    </td><td>
        <button type="submit" name="ny_konto" ><u>Ny konto</u></button></td><td>
    </tr>
  </table>
</form>
<br>

<script>


function ktoselect2BA() {

  const ktonr = document.getElementById("kto").value;
  console.log('ktoselect2 ', ktonr);
  const url = new URL(window.location);
  url.searchParams.set("ktonr", document.getElementById("kto").value);
  //url.searchParams.set("sort", "name");

  window.history.replaceState({}, "", url);
  window.location.reload();
}




  function ktoselect2B() {  
    console.log("ktoselect2B");
}







  function ktoselect2BB() {  
    console.log("ktoselect2B");
    const kto = document.getElementById('kto').value;
    const ar = document.getElementById('ar').value;
    const periode = document.getElementById('periode').value;
    const antall = document.getElementById('antall').value;
    console.log("ktoselect2", kto, ar, periode, antall);
    window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
    console.log("onchange",kto, ar, periode, antall);



const url = new URL(window.location.href);

    // 2. Set the 'layout' parameter (e.g., 'default', 'edit', 'summary')
    // If layoutName is 'default', it's often cleaner to just remove the parameter
    if ('bevegelser' === 'default') {
        url.searchParams.delete('layout');
    } else {
        url.searchParams.set('layout', 'bevegelser');
    }

    // 3. Remove 'task' to ensure we don't accidentally re-run a controller method
    url.searchParams.delete('task');

    // 4. Redirect the browser
    window.location.href = url.toString();




function select2rr() {
  console.log("select2");
  const kto = document.getElementById('kto').value;
  const ar = document.getElementById('ar').value;
  const periode = document.getElementById('periode').value;
  const antall = document.getElementById('antall').value;
  console.log("onchange",kto, ar, periode, antall);
  window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
}







  }   
</script>