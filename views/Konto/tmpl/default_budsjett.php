<style>

</style>


<script>
  function regnar41() {
    console.log("regnar");
  }
</script>







<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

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


$session = JFactory::getSession();
$session->set('startpnt', '-1');

$value = $session->get('klient');
$model = $this->getModel('konto');
$kontoer = $model->kontoer('B');
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;

$regnskapsar = $firma->regnskapsar;
$konfig = json_decode($firma->konfig);
$retning = "ned";
$sortering = "dato";
$ktovalg = 2011;  //forrige ktovalg


if (!$konfig->setbudsjett) {
  $konfig->setbudsjett = new stdClass();
}

if (!$konfig->setbudsjett->variabel) {
  $konfig->setbudsjett->variabel = 'budsjett';
}

$variabel = $konfig->setbudsjett->variabel;
if (isset($_GET["variabel"])) {
  $variabel = $_GET["variabel"];
  $konfig->setbudsjett->variabel = $variabel;
}


$gruppe = $konfig->setbudsjett->gruppe;
if (isset($_GET["gruppe"])) {
  $gruppe = $_GET["gruppe"];
  $konfig->setbudsjett->gruppe = $gruppe;
}



if (isset($_GET["regnar"])) {
  $regnskapsar = $_GET["regnar"];
  $firma->regnskapsar = $regnskapsar;
}

$saldoliste = $model->saldoliste($regnskapsar, $gruppe);

foreach ($saldoliste as $item) {
  $key = $item->ar . '|' . $item->periode . '|' . $item->kto;

  $result[$key] = [
    'ar'      => $item->ar,
    'periode' => $item->periode,
    'kto'     => $item->kto,
    'belop' => $item->belop,
    'navn' => $item->navn,
    'saldo' => $item->saldo
  ];
}

if (isset($_GET["linje"]))
  $tabheight = $_GET["linje"];
else
  $tabheight = 30;
$visnull = false;
$visnullpost = false;

$ar = $regnskapsar;
// $per = 4;
// $kto = 4051;
// $key = "2025|4|4051";
// $key1 = "$ar|$per|$kto";
// $saldo = $result[$key];
// $saldo1 = $result[$key1];
// $saldo2 = $result["$ar|$per|$kto"];

$firma->konfig = json_encode($konfig);
$model->updateFirma($firma);
?>
<form>
  <table>
    <tr>
      <option value=""></option>
      Regnskapsår:
      <select name="" id="regnar" class="sel" style=" width:80px" onchange="regnar1()">
        <option value="">&lt;Velg regnskapsår&gt;</option>
        <?php
        foreach ($regnskapsars as $ar) {
          echo '<option value="' . $ar . '"';
          if ($ar == $regnskapsar)
            echo ' selected ';
          echo '>' . $ar . '</option>';
        }
        ?>

      </select>
      Kontogruppe:
      <select name="" id="funkgruppe" class="sel" style=" width:130px" onchange="funkgruppe1()">
        <option value="x">&lt;Velg gruppe&gt;</option>
        <option value="B"
          <?php if ($gruppe == 'B') echo ' selected' ?>>Balanser</option>
        <option value="R"
          <?php if ($gruppe == 'R') echo ' selected' ?>>Resulat</option>
        <option value="L"
          <?php if ($gruppe == 'L') echo ' selected' ?>>Likvid</option>
      </select>

      Variabel:
      <select name="" id="funkvar" class="sel" style=" width:130px"" onchange=" funkvariabel()">
        <option value="">&lt;Velg variabel&gt;</option>
        <option value="budsjett"
          <?php if ($variabel == 'budsjett') echo ' selected' ?>>Budsjett</option>
        <option value="belop"
          <?php if ($variabel == 'belop') echo ' selected' ?>>Beløp</option>
        <option value="diff"
          <?php if ($variabel == 'diff') echo ' selected' ?>>Diff</option>
      </select>

      Budsjetteringsfunksjon:
      <select name="" id="funkbudsj" class="sel" style="  width:130px" onchange="funkvalg()">
        <option value="">&lt;Velg funksjon&gt;</option>
        <option value="fjorar">kopi fjorår</option>
        <option value="fordel">Fordel årssum</option>
      </select>
      <input type="text" name="" id="utfor1" style="width:120px" placeholder=" +/- % økning" hidden>
      <button id="utfor2"+ style=" color: white;   background-color:blue;  padding: 5px" onclick="utfor(<?php echo $regnskapsar; ?>)" hidden>Utfor</button>

    </tr>
  </table><br>
</form>
<form action="" id="hovedform">
  <div class="table-container"
    style="height: <?= $tabheight * 32 ?>px;">
    <table class="mytable" ;">

      <th>Konto</th>
      <th>Navn</th>
      <th>Saldo</th>
      <th>1</th>
      <th>2</th>
      <th>3</th>
      <th>4</th>
      <th>5</th>
      <th>6</th>
      <th>7</th>
      <th>8</th>
      <th>9</th>
      <th>10</th>
      <th>11</th>
      <th>12</th>
      <th>Årsum</th>
      <th>Oppdater</th>
      </tr>
      <input type="text" name="" id="" value="">

      <?php
      $forrigekto = $saldoliste[0];
      $forrigekto->kto=0;
      $img = '';
      $sum=0;
      foreach ($saldoliste as $konto) {
        if ($forrigekto->kto != $konto->kto) {
          if ($img != '') {
            $img .= '</td><td style="text-align:right;    color: blue;">'
            .'<input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="sum' . $forrigekto->kto .'"   value="' . number_format($sum, 0, ',', '.')  . '">  '
            .'</td><td><button hidden id="bt'. $forrigekto->kto .'" onclick="fordel1('. $forrigekto->kto .','.$regnskapsar.')" >Oppdater</button></tr>';
            echo $img;
          }
          $forrigekto = $konto;
          $sum = 0;

          $img = '<tr><td>' . $konto->kto . '</td><td style=" width:300px;text-align:left;padding-left:10px;">' . substr($konto->navn, 0, 20).'</td><td>';
              //$img .= '</td><td><input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="' . $konto->kto . $konto->periode . '" onchange="redfelt(' . $konto->kto . ',' . $konto->periode . ',' . $konto->ar . ')"  value="' . number_format($konto->budsjett, 0, ',', '.')  . '">  ';
     
        }
        $sum +=$konto->budsjett;
        if (($konto->budsjett != 0) or ($visnull)) 
        //   $img .= '</td><td><input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="' . $konto->kto . $konto->periode . '" onchange="redfelt(' . $konto->kto . ',' . $konto->periode . ',' . $konto->ar . ')"  value="' . number_format($konto->budsjett, 0, ',', '.')  . '">  ';
        // else
        //   $img .= '</td><td><input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="' . $konto->kto . $konto->periode . '" onchange="redfelt(' . $konto->kto . ',' . $konto->periode . ',' . $konto->ar . ')"  >  ';
        $img .= '</td><td><input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="' . $konto->kto . $konto->periode . '" onchange="redfelt(' . $konto->kto . ',' . $konto->periode . ',' . $konto->ar . ')"  value="' . number_format($konto->budsjett, 0, ',', '.')  . '">  ';
        else
          $img .= '</td><td><input type="text"    oninput="this.value = this.value.replace(/[^0-9.-]/g, \'\')"  name=""  id="' . $konto->kto . $konto->periode . '" onchange="redfelt(' . $konto->kto . ',' . $konto->periode . ',' . $konto->ar . ')"  >  ';
      }



      //     $sum = 0;
      //     $img = '<tr><td>' . $konto->kto . '</td><td style=" width:300px;text-align:left;padding-left:10px;">' . substr($konto->navn, 0, 20);
      //     foreach ($perioder as $per) {
      //       $key1 = "$ar|$per->nr|$konto->kto";
      //       if (isset($result[$key1])) {
      //         if ($result[$key1]["saldo"] == 0) {
      //           if ($visnull)
      //             $img .= '</td><td>0';
      //           else $img .=   '</td><td><input type="text" name="" id="" value="">';
      //         } else {
      //           $img .= '</td><td><input type="text" name="" id="" value="' . number_format($result[$key1]["saldo"], 0, ',', '.') . '"';
      //           $sum += abs($result[$key1]["saldo"]);
      //         }
      //       } else
      // if ($visnull)
      //         $img .= '</td><td><input type="text" name="" id="" value="">';
      //       else
      //         $img .= '</td><td><input type="text" name="" id="" value="' . number_format($konto->budsjett , 0, ',', '.')  . '">  ';
      //     }
      //     // if ((!$visnullpost)  and ($sum > 0))
      //     if ($forrigekto != $konto->kto) {
      //       echo $img . '</td><td style="text-align:right;    color: blue;">' . number_format($sum, 0, ',', '.') . '</td></tr>';
      //       $forrigekto = $konto->kto;
      //     }
      //     $sum = 0;
      //   }

      echo '</tr></table></div></form>';

      ?>