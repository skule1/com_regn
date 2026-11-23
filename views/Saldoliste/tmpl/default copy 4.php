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




<h1>
  <?php echo $this->msg; ?>
</h1>

<?php

use Joomla\CMS\Factory;

/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */


$wa = Factory::getApplication()
  ->getDocument()
  ->getWebAssetManager();

$wa->useScript('jquery');

$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/saldoliste.css'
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
  $bobj->setsaldo = $gsetsaldo;
// }




// // Oppdaterer fra get
// if (isset($_GET["saldo"]))
//   $gsetsaldo->saldo = true;
// else
//   $gsetsaldo->saldo = false;

// if (isset($_GET["valg"]))
//   $gsetsaldo->valg = $_GET["valg"];

// // Lagerer i firmaregisteret
$bobj->setsaldo = $gsetsaldo;
// $konfig = json_encode($bobj);
// $model->oppdater_firma($firma);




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
        if ($bobj->setsaldo->saldo)
          $img .= 'VisNull ';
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
            <?php if ($bobj->setsaldo->saldo == true) { ?>
            checked="checked">
        <?php } else { ?>
          >
        <?php } ?>

        Vise null-beløp
        </label>


        <label>
          <input type="radio" id="a2" name="valg" value="3"
            <?php if ($bobj->setsaldo->valg == 3) { ?>
            checked="checked">
        <?php }
            if ($bobj->setsaldo->valg == 4) { ?>
          checked="checked" >
        <?php } ?>
        Vise kun endringer
        </label>
        <label>
          <input type="radio" id="a3" name="valg" value="4">
          Vise saldo
        </label>
      </div>
    </div>

    <?php



    //echo 'årstall1: '.$arstall.'<br>';
    // if ($regnskapsar != "Alle")
    $saldoliste = $model->saldoliste($regnskapsar);
    //echo 'årstall2: '.$arstall.'<br>';



    echo '<br><br><form><table  border="1" >';


    $options = array();
    //echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';
    if ($saldoliste) {
    ?>
      <tr>
        <!--th width="50" scope="col">ar</th-->
        <th width="50" style="text-align:right" scope="col">kto <div class="resizer"></div>
        </th>
        <th width="100" style="text-align:left" scope="col">Navn<div class="resizer"></div>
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
    <?php
      $options = array();
      $nylinje = false;
      $forrigekto = '';
      //echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';


      /* Leser saldoliste og skriver ut rader i tabell 
        Dersom perioden ikke finnes, skrives en tom celle  */

      $i = 0;
      $sum = 0;

      $startsaldo = $saldoliste[0];
      $k = 0;
      foreach ($saldoliste as $index => $saldo) {
        // if (
        //   (($fnkmode == "balanse") && ($saldo->resbal == "B"))
        //   || (($fnkmode == "resultat") && ($saldo->resbal == "R"))
        //   || (($fnkmode == "alle"))
        // ) {
        //   if ($saldo->kto != $forrigekto) {
        //     $forrigekto = $saldo->kto;
        //     $persum = 0;
        //     $nylinje = true;
        //     $i = 0;
        //   }
        //   //     if ($regnskapsar == $saldo->ar) 

        //   if ($nylinje) {
        //     echo '</tr><tr><td style="width: 100px;  text-align: right;">' . $saldo->kto . '</td><td style="width: 300px; padding-left:10px;  text-align:left;">' . substr($saldo->navn, 0, 20) . ' <div class="resizer"></div></td>';
        //     $nylinje = false
        //   }
        //   while ($i <= $saldo->periode) {
        //     if ($i == $saldo->per iode) {
        //       if ($mode == "saldo") {
        //         $persum += $saldo->belop;
        //         echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($persum, 0, ',', '.') . '</td>'; //<td align ="right"> '.$message->periode.'</td>';
        //       } else
        //         echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($saldo->belop, 0, ',', '.') . '</td>'; //<td align ="right"> '.$message->periode.'</td>';
        //     } else
        //       echo '<td></td>';
        //     $i++;
        //   }
        // }

        if ($k >= count($saldoliste))
          return;
        $sum  = 0;
        $startsaldo = $saldoliste[$k];

        $valgte = [];

        while ($saldoliste[$k]->kto == $startsaldo->kto) {
          $sum = $sum + $saldoliste[$k]->belop;
          $valgte[] = $saldoliste[$k++];
          if ($k >= count($saldoliste))
            return;
        }








        if ($sum != 0) {

          foreach ($valgte as $saldo) {
            if ($saldo->kto != $forrigekto) {   // ny kto
              $forrigekto = $saldo->kto;
              // $persum = 0;
              $nylinje = true;
              $i = 0;
              echo '</tr><tr><td style="width: 100px; text-align: right;">' . $saldo->kto . '</td><td style="width: 300px; padding-left:10px;  text-align:left;">' . substr($saldo->navn, 0, 20) . ' <div class="resizer"></div></td>';
              if ($saldo->saldo == 0)
                echo '<td></td>';
              else
                echo '<td  align ="right" >' . number_format($saldo->saldo, 0, ',', '.') . '</td>'; //<td align ="right"> '.$message->periode.'</td><td></td';

            }


            if ($saldo->belop != 0)
              echo '<td  align ="right" >' . number_format($saldo->belop, 0, ',', '.') . '</td>'; //<td align ="right"> '.$message->periode.'</td><td></td';
            else
              echo '<td></td>';
          }
        }
      }
    }

    echo '</table></form>';
    ?>
    <script>
      function modevalg() {
        // console.log("modevalg");
        // document.getElementById("myForm").submit();
      }
    </script>