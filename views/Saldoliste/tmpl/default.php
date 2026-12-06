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
include 'fc.php';


?>

<style>
  /*
  td {
    text-align: right;
    padding-right: 10px;
  }*/
  /* th {

    text-align: right;
    /*background-color: rgb(231, 217, 199);* /
    background-color: #7c927d;
    color: #ffffff;
    padding: 7px 7px 7px 20px;
  } */



  body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
  }

  .container {
    max-width: 700px;
    margin: 0 auto;
    background: #fff;
    padding: 16px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, .1);
  }

  /* The scrollable area */
  .table-wrap {
    max-height: 350px;
    /* change height here */
    overflow-y: auto;
    border: 1px solid #ccc;
  }

  table {
    width: 100%;
    border-collapse: separate;
    /* keeps borders on sticky header */
    border-spacing: 0;
  }

  th,
  td {
    padding: 8px 10px;
    text-align: left;
    border-bottom: 1px solid #e3e3e3;
  }

  /* Fixed heading */
  thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #2c3e50;
    color: #fff;
  }

  tbody tr:nth-child(even) {
    background: #f9f9f9;
  }

  tbody tr:hover {
    background: #eef5ff;
  }

  input[type="number"] {
    width: 70px;
  }

  .actions {
    margin-top: 12px;
    text-align: right;
  }

  button {
    padding: 8px 18px;
    background: #2c3e50;
    color: #fff;
    border: 0;
    border-radius: 4px;
    cursor: pointer;
  }

  button:hover {
    background: #3d566e;
  }

  .result {
    margin-top: 14px;
    padding: 10px;
    background: #e8f6ea;
    border: 1px solid #b7dfbd;
  }
</style>


<h1>
  <?php echo $this->msg; ?>
</h1>

<?php

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */


$wa = Factory::getApplication()
  ->getDocument()
  ->getWebAssetManager();

$wa->useScript('jquery');

$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/registrering.css'
);

$wa->registerAndUseScript(
  'com_regn.script',
  'components/com_regn/js/saldoliste.js',
  [],
  ['defer' => true]
);

$user = JFactory::getUser();
$name = $user->name;
if ($name)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

//include 'style.css';




if (isset($_GET['gen'])) {
  $gen = $_GET['gen'];
  if (isset($_GET['ar']))
    $arstall = $_GET['ar'];
$module = ModuleHelper::getModule('mod_regnsaldo');
echo ModuleHelper::renderModule($module, ['style' => 'html5']);

}




use Joomla\CMS\Filter\InputFilter;

$app   = Factory::getApplication();
$input = $app->getInput();

// String, already filtered by Joomla's input filter
$myparam = $input->getString('myparam', '');

// Typed alternatives — same object, different coercion
$id     = $input->getInt('id', 0);
$cmd    = $input->getCmd('task', '');
$words  = $input->get('search', '', 'STRING');
$flag   = $input->getBool('debug', false);
$list   = $input->getArray(); // whole request as array




$model = $this->getModel('saldoliste');
$database = $model->get_database();
$regnskapsar = $model->firma()->regnskapsar;
$regnskapsarliste = $model->regnskapsarliste();
$firma = $model->firma();
$konfig = $firma->konfig;
$bobj = json_decode($konfig);

$mode = 'saldo';
$fnkmode = "alle";

if (isset($_GET['arstall']))
  $regnskapsar = $_GET['arstall'];
// echo 'årstall: '.$regsnkapsar,'<br>';
// //   $periodenavn = $_GET['periodenavn'];
$firma->regnskapsar = $regnskapsar;
$konfig = $firma->konfig;
$objkonfig = json_decode($konfig);

if (isset($_GET["mode"]))
  $mode = $_GET["mode"];
//echo 'mode: ' . $mode . '<br>';

$gsetsaldo = new stdClass();

$firma->kontaktperson = "";
$firma->konfig = $konfig;
$bobj = json_decode($firma->konfig);

// // if (in_array($item, $array)) 
// if (!$bobj->setsaldo) {

//   // Leser funk fra firmaregisteret

$gsetsaldo->saldo = true;
$gsetsaldo->valg = "saldo";
$gsetsaldo->nullpost = "false";
$gsetsaldo->nullbelop = "false";
$bobj->setsaldo = $gsetsaldo;
// }


if (isset($_GET["a1"]))
  $gsetsaldo->nullpost = $_GET["a1"];


if (isset($_GET["a2"]))
  $gsetsaldo->nullbelop = $_GET["a2"];


if (isset($_GET["a3"]))
  $gsetsaldo->valg = $_GET["a3"];


// if (isset($_GET["a4"]))
//   $gsetsaldo->valg = $_GET["a4"];
// else
//   $gsetsaldo->saldo = false;

// // Oppdaterer fra get
// if (isset($_GET["saldo"]))
//   $gsetsaldo->saldo = true;
// else
//   $gsetsaldo->saldo = false;

// if (isset($_GET["valg"]))
//   $gsetsaldo->valg = $_GET["valg"];

// // Lagerer i firmaregisteret
$bobj->setsaldo = $gsetsaldo;
$konfig = json_encode($bobj);
$firma->konfig = $konfig;
$model->oppdater_firma($firma);

$firma = $model->firma();
$konfig = $firma->konfig;
$bobj = json_decode($konfig);



// if (isset($GET["mode"]))
//   $mode = $_Get["mode"];
// echo 'mode: ' . $mode . '<br>';

if ((($_SERVER["REQUEST_METHOD"]) == "GET")) {
  if (isset($_GET['arstall']))
    $regnskapsar = $_GET["arstall"];
}


$nf = new \NumberFormatter('nb_NO', \NumberFormatter::CURRENCY);
$nf->setTextAttribute(\NumberFormatter::CURRENCY_CODE, 'NOK');
$nf->setSymbol(NumberFormatter::CURRENCY_SYMBOL, '');
$nf->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, 0);
// echo $nf->format(1);

//echo 'årstall: '.$arstall.'<br>';
?>

<!-- <button onclick="toggleDropdown10()">Trykk</button> -->


<form method="GET" id="myForm" action="<?php echo $_SERVER['PHP_SELF']; ?>">
  Regnskapsår:
  <!--select name="valgt_ar"-->
  <select id="ar" Name="arstall" style="width: 100px;" Size="Number_of_options" onchange="(f_valg())" value="<?php echo $arstall ?>"
    onchange="f_valg()">
    <?php
    foreach ($regnskapsarliste as $ar) {
      // $ar = $ar['regnskapsar'];
      if ($ar == $regnskapsar)
        echo '<option value=' . $ar . ' selected>' . $ar . '</option>';
      else
        echo '<option value=' . $ar . '>' . $ar . '</option>';
    }
    echo '</select>';
    ?>



    <div class="dropdown">
      <button type="button" onclick="toggleDropdown10()">
        <?php
        $img = '';
        if ($bobj->setsaldo->nullpost == "true")
          $img .= 'VisNullposter ';


        if ($bobj->setsaldo->nullbelop == "true")
          $img .= 'VisNullbeløp ';

        if ($bobj->setsaldo->valg == "endringer")
          $img .= 'VisEndringer ';

        else if ($bobj->setsaldo->valg == "saldo")
          $img .= 'VisSaldo ';
        if ($img == '') $img = 'Velg funksjoner';
        echo $img;
        ?>
      </button>

      <div id="checkboxes" class="dropdown-content">
        <label>
          <input type="checkbox" id="a1" name="saldo" value="1"
            <?php if ($bobj->setsaldo->nullpost == "true") { ?>
            checked="checked">
        <?php } else { ?>
          >
        <?php } ?>

        Vise null-poster
        </label>
        <label>
          <input type="checkbox" id="a2" name="nullbelop" value="1"
            <?php if ($bobj->setsaldo->nullbelop == "true") { ?>
            checked="checked">
        <?php } else { ?>
          >
        <?php } ?>

        Vise null-beløp
        </label>

        <label>
          <input type="radio" id="a3" name="valg" value="endringer"
            <?php if ($bobj->setsaldo->valg == "endringer") { ?>
            checked="checked">
        <?php }
            if ($bobj->setsaldo->valg == "saldo") { ?>
          checked="checked" >
        <?php } ?>
        Vise kun endringer
        </label>
        <label>
          <input type="radio" id="a4" name="valg" value="saldo">
          Vise saldo
        </label>
      </div>
    </div>

    <button type="button" onclick="gen_saldo(<?php echo $regnskapsar; ?>)">Generer regnskapsår</button>
    <?php



    //echo 'årstall1: '.$arstall.'<br>';
    // if ($regnskapsar != "Alle")
    $saldoliste = $model->saldoliste($regnskapsar);
    //echo 'årstall2: '.$arstall.'<br>';
    ?>
    <form>
      <!-- <div class=" outer-wrappperr">
      <div class="table-wrapper"> -->
      <!-- <table class="content-table  border=" 1"> -->
      <!-- <div class="outer-wrappperr"> -->

      <!-- <div class="outer-wrappperr">
      <div class="table-wrapper"> 
                <table class="content-table1"> -->

      <!-- <div class="table-container">
        <table class="mytable"> -->

      <div class="container"></div>
      <!--         
        <form method="post" action="">
        <div class="table-wrap"></div>
         <table> -->
      <div class="table-wrapper">
        <table class="content-table">
          <div class="table-wrapper">
            <thread>
              <?php
              $options = array();
              //echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';
              if ($saldoliste) {
              ?><thead>
                  <tr>
                    <!--th width="50" scope="col">ar</th-->
                    <th width="50" style="text-align:right" scope="col">kto <div class="resizer"></div>
                    </th>
                    <th width="400" style="text-align:left" scope="col">Navn<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Saldo<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Jan<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Feb<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Mar<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Apr<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Mai<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Jun<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Jul<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Aug<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Sep<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Okt<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Nov<div class="resizer"></div>
                    </th>
                    <th width="100" style="text-align:right" scope="col">Des<div class="resizer"></div>
                    </th>
                    <th width="120" style="text-align:right" scope="col">Konf</th>
                  </tr>
                </thead>
              <?php
                $options = array();
                $nylinje = false;
                $forrigekto = '';
                //echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';


                /* Leser saldoliste og skriver ut rader i tabell 
        Dersom perioden ikke finnes, skrives en tom celle  */

                $i = 0;
                $sum = 0;
                $img1 = '';
                $startsaldo = $saldoliste[0];
                $k = 0;
                // $img = '';
                //$kto = $startsaldo->kto;
                $forrige_kto = 0; //$kto;
                //echo '<tr><td>' . $startsaldo->kto . '</td><td style="width=300px;">' . substr($startsaldo->navn, 0, 20) . '</td><td>' . $startsaldo->saldo . '</td><td>';
                $sum = 0;
                foreach ($saldoliste as $saldo) {
                  //         $img .= '<td>' . $saldo->kto . '</td><td style="width=300px; text-align: left;">' . substr($saldo->navn, 0, 20) . '</td><td style="text-align: right;"  ></td><td style="text-align: right;"  >' . $saldo->saldo . '</td><td style="text-align: right;" >';
                  if ($forrige_kto != $saldo->kto) {

                    if ($bobj->setsaldo->nullpost == "true" or $sum > 0)
                      // if ($bobj->setsaldo->nullpost == "true")
                      echo $img1;
                    $sum = 0;
                    $img1 = '</td></tr><tr><td>' . $saldo->kto . '</td><td style="width=300px;">' . substr($saldo->navn, 0, 20) . '</td><td style="text-align: right;"  >';
                    if ($saldo->saldo != 0 or $bobj->setsaldo->nullbelop == "true")
                      $img1 .= number_format($saldo->saldo, 0, ',', '.');
                    else
                      $img1 .= '';
                    $img1 .= '</td><td  style="text-align: right;"> ';
                    if ($saldo->belop != 0 or $bobj->setsaldo->nullbelop == "true")
                      // if ($bobj->setsaldo->nullbelop == "true")
                      $img1 .= number_format($saldo->belop, 0, ',', '.');
                    else
                      $img1 .= '';
                    $img1 .= '</td><td  style="text-align: right;"> ';
                    $forrige_kto = $saldo->kto;
                    //   $sum =  abs($saldo->belop) + abs($saldo->saldo);
                    $sum .= abs(floatval(abs($saldo->belop))) + abs(floatval(abs($saldo->saldo)));
                  } else {  // ny linje
                    if ($saldo->belop != 0 or $bobj->setsaldo->nullbelop == "true")
                      // if ($bobj->setsaldo->nullbelop == "true")
                      $img1 .= number_format($saldo->belop, 0, ',', '.');
                    else
                      $img1 .= '';
                    $img1 .= '</td><td  style="text-align: right;">';
                    $sum .= abs(floatval($saldo->belop));
                    // lagre forrige linje, sette visningsstatus  
                    // if (($bobj->setsaldo->nullpost == "true") or ($sum > 0))
                    // //   echo $img;
                    // $sum = 0;
                    // $img = '</tr><tr><td>' . $saldo->kto . '</td><td style="width=300px; text-align: left;">' . substr($saldo->navn, 0, 20);
                    // $img .= '</td><td style="text-align: right;"  >';
                    // if ($saldo->saldo != 0)
                    //   $img .=  number_format($saldo->saldo, 0, ',', '.');
                    // $forrige_kto = $saldo->kto;
                    // $k = 0;
                  }

                  // $k = $saldo->periode;
                  // // if (($saldo->periode == 0) and ($k == 0))
                  // //   $img .= '</td><td>' . number_format($saldo->saldo, 0, ',', '.');

                  // while ($saldo->periode >= $k++)
                  //   if (($saldo->belop != 0) or  ($bobj->setsaldo->nullbelop == "true"))
                  //     $img .= '</td><td>' . number_format($saldo->belop, 0, ',', '.');
                  //   else
                  //     $img .= '</td><td>';
                  // $sum = $sum + abs($saldo->belop) + abs($saldo->saldo);
                  // echo '</td></tr>'.$img;
                }
              } ?>

          </div>
      </div>
      </table>


    </form>

    <script>
      function modevalg() {
        // console.log("modevalg");
        // document.getElementById("myForm").submit();
      }
    </script>