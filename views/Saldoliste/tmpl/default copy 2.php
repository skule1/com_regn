<style>
  td {
    text-align: "right";
    padding-right: 10px;
    width: 300px;
  }
</style>


<?php
echo 'start<br>';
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
<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
  function f_valg() {
    console.log("f_valg");
    document.getElementById("myForm").submit();
  }
</script>

<h1>
  <?php echo $this->msg; ?>
</h1>

<?php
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

if (isset($_GET['arstall'])) {
  $regnskapsar = $_GET['arstall'];
  //   $periodenavn = $_GET['periodenavn'];
  $firma->regnskapsar = $regnskapsar;
  //   $firma->periode = $periodenavn; 
  $model->oppdater_firma($firma);
}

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
      $ar = $ar['regnskapsar'];
      if ($ar == $regnskapsar)
        echo '<option value=' . $ar . ' selected>' . $ar . '</option>';
      else
        echo '<option value=' . $ar . '>' . $ar . '</option>';
    }

    ?>

  </select>
  <!-- <input type="submit" name="submit" value="Oppdater1">
  <input type="submit" name="imp" onclick="importer_budsjett(2011)" value="Importer budsjett">
  <input type="submit" name="submit" value="Eksporter budsjett"> -->

  <?php
  //echo 'årstall1: '.$arstall.'<br>';
  
  $saldoliste = $model->saldoliste($regnskapsar);
  //echo 'årstall2: '.$arstall.'<br>';
  

  echo '<form><table>'; ?>

  <?php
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
    echo '<br>';
    //echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';
  
     $i = 1;
    foreach ($saldoliste as $saldo) {

      //   echo '<tr><td style="width:100px;">' . $saldo->kto . '</td><td>' . $saldo->navn . '</td><td class="t">' . number_format($saldo->saldo, 0, ',', '.') . '</td><td>' . $saldo->belop . '</td></tr>';
  

      if ($regnskapsar == $saldo->ar) {
        // foreach ($message->ar as $ar)
        //     echo '</tr><tr><td>' . $message->ar . '</td><br><br>';
        {
          if (($saldo->periode == 1) || ($saldo->periode < $i))
            $i = 1;
          if ($i == 1)
            echo '</tr><tr><td style="width: 100px;  text-align: right;">' . $saldo->kto . '</td><td style="width: 300px; padding-left:10px;  text-align:left;">' . substr($saldo->navn, 0, 20) . ' <div class="resizer"></div></td>';
          //  foreach ($message->kto as $kto)
          //     echo '</tr><tr>'.$kto;
          //     foreach ($message->periode as $periode) {
  
          // $obj4 = json_decode($message->konfig);
          // if ($obj4 > '')
          //     $h = 'v';
          // else
          //     $h = 'x';
          //     echo '<td align ="right" style=" padding-right: 20px;">' . $message->nr . "</td>";
          //<td  align ="right">'. $message->ar.'</td>
          if ($i == $saldo->periode) {
            if ($i == 0)
              echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($saldo->saldo, 0, ',', '.') . '</td>';//<td align ="right"> '.$message->periode.'</td>';
            else
              echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($saldo->belop, 0, ',', '.') . '</td>';//<td align ="right"> '.$message->periode.'</td>';
            $i++;
          } else {
            while ($i++ < $saldo->periode)
              echo '<td></td>';
            if ($i == 0)
              echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($saldo->saldo, 0, ',', '.') . '</td>';//<td align ="right"> '.$message->periode.'</td>';
            else
              echo '<td  align ="right" style=" padding-right: 10px;">' . number_format($saldo->belop, 0, ',', '.') . '</td>';//<td align ="right"> '.$message->periode.'</td>';
          }
        }
        echo '<td  align ="left">' . substr($message->Navn, 0, 11) . '</td>' //<td align ="right"> '.$message->periode.'</td>'
          . '<td  align ="right">' . $nf->format($message->belop) . '</td>'
          . '<td  align ="right">' . substr($message->konfig, 14, 10) . '</td>'
          . '</td></tr>';

      }
    }
  }




  echo '</table></form>';






  ?>