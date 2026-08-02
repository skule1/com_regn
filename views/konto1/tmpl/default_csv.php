<?php
defined('_JEXEC') or die;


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
$model = $this->getModel('konto');
$kontoer = $model->kontoer();
$kontotyper = $model->kontotyper();
$feltnavn = $model->feltnavn();
?>
<form action="">
  <table width="100%">
    <tr>
      <td width="50%" style="vertical-align: top;">
        <div id="venstre"></div>
      </td>
      <td width="50%" style="vertical-align: top;">
        <div id="hoyre"></div>
      </td>
    </tr>
    <?php
    $img = '<B>Velg hvilke felt som skal inkluderes i CSV-filen:</B><br><table style=" margin-left: 30px;">';

    // foreach ($feltnavn as $konto) {
    //       $img=$img. '<tr><td   style="width: 2px;border:1px"><input type="checkbox" name="" id="" ></td><td><input type="text"  style=" text-align: right;width: 100px;" name="" id="" value="' . $konto->Field . '"></td><td><input  type="text" name="" id="" value="' . $konto->Type . '"> </td></tr>';
    //     }

    foreach ($feltnavn as $konto) {
      $img = $img . '<td><td><input type="checkbox" id="chk"' . $konto->Field;
      if (($konto->Field == "Ktonr") || ($konto->Field == "Navn") || ($konto->Field == "kontotype"))
        $img = $img . ' checked ';

      $img = $img . '" ></td><td><input type="text"  style="width: 100px;" name="" id="field-' . $konto->Field . '" value="' . $konto->Field . '"></td><td><input type="text"  style=" width: 100px;" name="" id="type-' . $konto->Field . '" value="' . $konto->Type . '"></td></tr>';
    }
    $img .= '</table>';
    //echo $img;
    ?>
    <script>
      document.getElementById("hoyre").innerHTML = `<?= $img ?>`;
    </script>
    <?php

    $img = '<B>Velg kontoer som skal inkluderes i CSV-filen:</B><br><table style=" margin-left: 30px;"><tr>';
    foreach ($kontoer as $konto) {
      $img .= '<td><input type="checkbox" name="" id="" checked ></td>';
      $img .= '<td><input type="text"  style=" text-align: center;width: 50px;" name=""  id="" value="' . $konto->Ktonr . '"></td><td><input  type="text" name=""  id="" value="' . $konto->Navn . '">  </td>';
      $img .= '<td><select class="sel2"  name="kontotype" id="kontotype">';
      for ($i = 0; $i < count($kontotyper); $i++)
        $img .= ' <option   class="sel2"  value=2' . $kontotyper[$i]->kontotype . '">"' . $kontotyper[$i]->kontotype . '"</option>  ';
  //      $img .= ' <option  class="sel1" value="dddddddddd">dddddddddd</option>  ';
      //   $img .= ' <option value="ny">Ny</option>   
      $img .= '</select></td></tr>';
    }
    $img .= '</table>';
    ?>
    <script>
      document.getElementById("venstre").innerHTML = `<?= $img ?>`;
    </script>


    <!-- <td><input type="checkbox" name="" id=""><input type="text" name="" id=""></input></td> -->

</form>


<?php

//$model->kto_to_csv();
?>

<style>
  .chk {
    width: 5px;
  }

  .tt {
    border: 1px solid black;
    background-color: lightslategrey;
    text-align: right;
  }


  input,sel2 {
    border: none;
    outline: none;
    padding-left: 10px;
        background-color: white;
  }
</style>