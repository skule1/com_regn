<style>

</style>


<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;

$wa = Factory::getApplication()
  ->getDocument()
  ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
  'com_regn.style',
  'components/com_regn/css/felles.css'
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
$kontoer = $model->kontoer("");
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;

$regnskapsar = $firma->regnskapsar;
$konfig = json_decode($firma->konfig);
$retning = "ned";
$sortering = "dato";
//$ktovalg = 2011;  //forrige ktovalg
if ($konfig->kto)
  $ktovalg = $konfig->kto;
else {
  $ktovalg = $kontoer[0];
  $konfig->kto;
}
if (isset($_GET["kto"])) {
  $ktovalg = $_GET["kto"];
  $konfig->kto =  $ktovalg;
  $firma->konfig = $konfig;
  $model->updateFirma1($firma);
};
if (isset($_GET["ar"])) {
  $regnskapsar = $_GET["ar"];
  $konfig->regnskapsar =  $regnskapsar;
  $firma->konfig = $konfig;
  $model->updateFirma1($firma);
};
if (isset($_GET["periode"]))
  $periode = $_GET["periode"];
if (isset($_GET["sort"]))
  $sortering = $_GET["sort"];
if (isset($_GET["retn"]))
  $retning = $_GET["retn"];

// $poster = $model->poster($konfig->kto, $konfig->ar, $konfig->periode, $konfig->sort, $konfig->retn);

// $regnskapsar = $firma->regnskapsar;
// $periode = $firma->periode;
// $sortering = $sortering = $konfig->sort;
// $retning = $retning = $konfig->retn;

$poster = $model->poster($ktovalg, $regnskapsar, $periode, $sortering, $retning);

$debetsum = 0;
$kreditsum = 0;
?>

<form action="" name="heading">
  <table width="100%">
    <tr>
      <td style="padding:10px  10px  10px 0px; ">Konto:<select name="" id="kto" onchange="oppdatering()" style="    border: 1px solid black;width:150px; text-align:left;">
          <?php
          $img = '';
          foreach ($kontoer as $kto) {
            $img .= '<option value="' . $kto->ktonr . '"';
            if ($kto->ktonr == $ktovalg) $img .= 'selected';
            $img .=  '>' . $kto->ktonr . ' : ' . $kto->navn . '</option>';
          }
          echo $img;
          ?>
      </td>
      <td style="padding:10px  10px  10px 0px; ">Regnskapsår:<select name="" id="ar" onchange="oppdatering()">
          <?php
          $img = '';
          foreach ($regnskapsars as $ar) {
            $img .= '<option value="' . $ar . '"';
            if ($ar == $regnskapsar) $img .= 'selected';
            $img .=  '>' . $ar . '</option>';
          }
          echo $img;
          ?>
      </td>
      <td style="padding:10px  10px  10px 0px; ">Periode:<select name="" id="periode" onchange="oppdatering()">
          <?php
          $img = '';
          foreach ($perioder as $per) {
            $img .= '<option value="' . $per->periodenavn . '"';
            if ($per->periodenavn == $periode) $img .= 'selected';
            $img .=  '>' . $per->periodenavn . '</option>';
          }
          echo $img;
          ?>
      </td>
      <td style="padding:10px  10px  10px 0px; ">Sortering:<select name="" id="sort" text-align:left; onchange="oppdatering()">
          <option value="dato"
            <?php if ($sortering == "dato") echo "selected"; ?>>Dato</option>
          <option value="bilag"
            <?php if ($sortering == "bilag") echo "selected"; ?>>Bilag</option>
          <option value="ref"
            <?php if ($sortering == "ref") echo "selected"; ?>>Referanse</option>
        </select>
      </td>
      <td style="padding:10px  10px  10px 0px; ">Retning:<select name="" id="retn" text-align:left;onchange="oppdatering()">
          <option value="opp"
            <?php if ($retning == "opp") echo "selected"; ?>>Minkende</option>
          <option value="ned"
            <?php if ($retning == "ned") echo "selected"; ?>>Økende</option>
        </select></td>

      <?php
      echo '<td > <input text-align:left; type="button" style="border:none;background-color:transparent;"   value="🖨" onclick="enable_text(0)"/>';
      // echo ' <input type="button" text-align:left;  style="border:none;background-color:transparent;" value="⚙" onclick="enable_text(1)"/></td>';
      echo '<select name="print" id="print" onchange="enable_text(2)">';
      echo '<option  >⚙</option>';
      echo '<option value="1">Import</option>';
      echo '<option value="2">Eksport</option>';
      echo '</select></td>';

      ?>
    </tr>
    </tr>
  </table>
</form>
<form action="" name="body">
  <div class="outer-wrappper">
    <div class="table-wrapper">
      <table class="content-table">
        <thead>
          <tr>
            <th>Ref</th>
            <th>Art</th>
            <th>Bilag</th>
            <th>Dato</th>
            <th>Debet</th>
            <th>Kredit</th>
            <th>Beløp</th>
            <th style="  text-align: left;">Tekst</th>
            <th style="  text-align: left;">Kontoinfo</th>
          </tr>
        </thead>
        <?php
        foreach ($poster as $post) {
          $date1  = new DateTime($post->dato);
          $date = $date1->format('d.m.Y');
          echo ' <tr>
           <td>' . $post->ref . '</td>
          <td>' . $post->bilagsart . '</td>
          <td>' . $post->bilag . '</td>
          <td>' . $date . '</td>
          <td>' . $post->debet . '</td>
          <td>' . $post->kredit . '</td>
          <td>' . number_format($post->belop, 2, ',', '.')  . '</td>
          <td style="width:300px;text-align: left;">' . substr($post->tekst, 0, 20) . '</td>
          <td style="width:300px;text-align: left;">' . substr($post->kontoinfo, 0, 20) . '</td>
          </tr>';
          if ($post->debet == $ktovalg)
            $debetsum += $post->belop;
          if ($post->kredit == $ktovalg)
            $kreditsum += $post->belop;
        }
        echo '
  </table>
   </div>
  </div>
</form>';

        echo '<br>Debetsum: ' . number_format($debetsum, 0, ',', '.') . ' &nbsp; &nbsp;  &nbsp;  Kreditsum: ' . number_format($kreditsum, 0, ',', '.') . ' &nbsp; &nbsp; &nbsp;    Netto: ' . number_format($debetsum - $kreditsum, 0, ',', '.') . '<br>';

        ?>
        <script>
          function oppdatering66() {

            var kto = document.getElementById('kto').value;
            var ar = document.getElementById('ar').value;
            var periode = document.getElementById('periode').value;
            var sort = document.getElementById('sort').value;
            var retn = document.getElementById('retn').value;

            console.log("oppdatering", kto, ar, periode, sort, retn)

            var params = new URLSearchParams({
              kto: kto,
              ar: ar,
              periode: periode,
              sort: sort,
              retn: retn
            });
            console.log(params.toString());
            window.location.search = params.toString();
          }
        </script>