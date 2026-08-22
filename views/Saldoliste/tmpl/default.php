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
  tabler {
    background-color: #f2f2f2;
    border: 0px solid black;
  }

  thr {
    background-color: #fa9797ff;
    /* border: 1px solid black;*/
  }

  ::-webkit-textfield-decoration-container {
    padding-right: 10px;


  }

  .dropdown {
    position: relative;
    display: inline-block;
    width: 250px;
    background: transparent;
  }

  .dropdown button {
    width: 100%;
    cursor: pointer;
    border: 1px solid #999;
    text-align: center;
  }

  .divst {

    border-width: 0ch;
  }

  .dropdown-content {
    display: none;
    position: absolute;
    background-color: gray;
    min-width: 100%;
    border: 1px solid #999;
    max-height: 500px;
    overflow-y: auto;
    z-index: 1;
  }

  .dropdown-content label {
    display: block;
    padding: 8px;
    cursor: pointer;

    background-color: white;
  }

  .dropdown-content label:hover {
    background: #f1f1f1;
  }
</style>



}
<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
  function f_valg() {
    console.log("f_valg");
    document.getElementById("myForm").submit();
  }




  function toggleDropdown10() {
    const dropdown = document.getElementById("checkboxes");
    console.log("toggleDropdown", dropdown);
    dropdown.style.display =
      dropdown.style.display === "block" ? "none" : "block";
    console.log(dropdown.style.display)
    if (dropdown.style.display === "none") {
      document.getElementById("myForm").submit();
    }
  }
</script>

<h1>
  <?php echo $this->msg; ?>
</h1>

<?php

$wa = JFactory::getApplication()
  ->getDocument()
  ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/saldo.css'
);
$wa->registerAndUseScript(
  'com_regn.script',
  'components/com_regn/js/saldo.js',
  [],
  ['defer' => true]
);
$user = JFactory::getUser();
$name = $user->name;
if ($name)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

//include 'style.css';

$model = $this->getModel('saldoliste');
$database = $model->get_database();
$regnskapsar = $model->firma()->regnskapsar;
$regnskapsarliste = $model->regnskapsarliste();
$firma = $model->firma();
$mode = 'saldo';
$fnkmode = "alle";

if (isset($_GET['arstall'])) {

  $regnskapsar = $_GET['arstall'];
  // echo 'årstall: '.$regsnkapsar,'<br>';
  // //   $periodenavn = $_GET['periodenavn'];
  // $firma->regnskapsar = $regnskapsar;
  //   $firma->periode = $periodenavn; 
  // $model->oppdater_firma($firma);
  $mode = $_GET["mode"];
  //echo 'mode: ' . $mode . '<br>';
  $fnkmode = $_GET["fnk"];
  //echo 'fnkmode:  ' . $fnkmode . '<br>';
}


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
  <select id="ar" Name="arstall" Size="Number_of_options" onchange="(f_valg())" value="<?php echo $arstall ?>"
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


    <label for="fnk">Funksjon: </label>
    <select id="fnk" name="fnk" onchange="modevalg()">
      <option value="alle" <?php if ($fnkmode == "alle")
                              echo ' selected' ?>>Alle</option>
      <option value="balanse" <?php if ($fnkmode == "balanse")
                                echo ' selected' ?>>Balanse</option>
      <option value="resultat" <?php if ($fnkmode == "resultat")
                                  echo ' selected' ?>>Resultat</option>
    </select>
    <div class="dropdown">
      <button type="button" onclick="toggleDropdown10()">
        <?php

        if (isset($_GET['items'])) {
          $items = $_GET['items'];
          if (in_array(1, $items))
            echo "Nullsaldo ";
          if (in_array(2, $items))
            echo "Endringer ";
        } else
          echo 'Velg funksjoner';
        ?>
      </button>

      <div id="checkboxes" class="dropdown-content">
        <label>
          <input type="checkbox" name="saldo" value="1">

          Vise konti uten saldobeløp
        </label>


        <label>
          <input type="radio" name="valg" value="3">
          Vise kun endringer
        </label>
        <label>
          <input type="radio" name="valg" value="4">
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