<style>
  .table-container {
    width: 100%;
    height: 650px;
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #888;
  }

  table.mytable {
    width: 100%;
    border-collapse: collapse;
  }

  input {
    background-color: transparent;
  }

  .mytable th {
    position: sticky;
    top: 0;
    background-color: #24476b;
    color: white;
    padding: 10px;
    text-align: left;
    border: 1px solid #aaa;
    z-index: 2;
  }

  .mytable td {
    padding: 1px;
    border: 1px solid #ccc;
    background-color: transparent;
  }

  .mytable tr:nth-child(even) {
    background-color: #e8e8e8;

  }

  .mytable tr:nth-child(odd) {
    background-color: white;
  }

  select {
    border: none;
    outline: none;
    box-shadow: none;
    background-color: transparent;
  }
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
if (isset($_GET["linje"]))
  $tabheight = $_GET["linje"];
else
     $tabheight = 30;



$session = JFactory::getSession();
$session->set('startpnt', '-1');

$value = $session->get('klient');
$model = $this->getModel('konto');
$kontoer = $model->kontoer('R');
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;
$rapmal = $model->rapmal();

?>
<form action="">
  <table>
    <tr>
      <td style="width: 200px;">Rapport:<select name="" id="">
          <option value="R">Resultat</option>
          <option value="B">Balanse</option>
          <option value="L">Likvid</option>
        </select>
      </td>
      <td style="width: 150px;">Linjer:<input onchange="oppdat()" type="text" name="" id="linjer" value=" <?php echo  $tabheight; ?>"></td>
    </tr>
  </table>
</form>

<form action="" id="hovedform">
  <div class="table-container"
    style="height: <?= $tabheight * 32 ?>px;">
    <table class="mytable" ;">
      <tr>
        <th>ktonr</th>
        <th>navn</th>
        <th>rapportlinje</th>
        <th>resbal</th>
        <th>avdeling</th>
        <th>prosjekt</th>
        <th>rapport1</th>
        <th>rapport2</th>
        <th>rapport3</th>
        <!-- <th>likvid</th>
   <th>option_dll</th>
   <th>importfilformat</th>
   <th>synlig</th>
   <th>skannet</th>
   <th>kontotype</th>
   <th>ktomal</th>
   <th>konfig</th> -->
      </tr>
      <?php




      foreach ($kontoer as $konto) {


        echo '<tr> <td><input type="text" id="' . $konto->ktonr . 'ktonr" value="' . $konto->ktonr . '"></td>
      <td><input type="text"  style="  text-align: left;width:300px;" id="' . $konto->ktonr . 'navn" value="' . $konto->navn . '" onchange="oppdater()"></td>';

        echo '   <td><select name="" id="" style="  text-align: left;width:150px;">';
        foreach ($rapmal as $rap) {
          echo ' <option value="' . $rap->nr . '"';

          if ($konto->rapportlinje == $rap->nr)
            echo ' selected ';
          echo '>' . $rap->nr . '  ' . $rap->tekst . '</option>';
        }
        echo '  </select></td>';

        echo '   <td><input type="text" id="' . $konto->ktonr . 'navn" value="' . $konto->resbal . '" onchange="oppdater()"></td>  
      <td><input type="text"      id="' . $konto->ktonr . 'navn" value="' . $konto->avdeling . '" onchange="oppdater()"></td>
          <td><input type="text" id="' . $konto->ktonr . 'navn" value="' . $konto->prosjekt . '" onchange="oppdater()"></td>
          <td><input type="text"  id="' . $konto->ktonr . 'navn" value="' . $konto->rapport1 . '" onchange="oppdater()"></td></tr>';
        //  echo '      <td><input type="text" id="' . $konto->ktonr . 'navn" value="' . $konto->rapport2 . '" onchange="oppdater()"></td>
        //        <td><input type="text" id="' . $konto->ktonr . 'navn" value="' . $konto->rapport3 . '" onchange="oppdater()"></td>
        //         <td><input type="text"  id="' . $konto->ktonr . 'navn" value="' . $konto->likvid . '" onchange="oppdater()"></td>
        //         <td><input type="text"  id="' . $konto->ktonr . 'navn" value="' . $konto->option_directory . '" onchange="oppdater()"></td>
        //         <td><input type="text" id="' . $konto->ktonr . 'navn" value="' . $konto->option_dll . '" onchange="oppdater()"></td>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->importfilformat . '" onchange="oppdater()"></td></tr>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->nettbank . '" onchange="oppdater()"></td></tr>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->synlig . '" onchange="oppdater()"></td></tr>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->skannet . '" onchange="oppdater()"></td></tr>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->kontotype . '" onchange="oppdater()"></td></tr>
        //         <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->ktomal . '" onchange="oppdater()"></td></tr>
        //        <td><input type="text"id="' . $konto->ktonr . 'navn"value="' . $konto->konfig . '" onchange="oppdater()"></td></tr>';
      }

      echo ' </table>
    </div>
</form>';

      ?>
      <style>
        input {
          width: 50px;
          ;
          text-align: right;
        }
      </style>

      <script>
        function oppdat() {

          console.log("oppdat");
          // Update a form field
          const lin = document.getElementById("linjer").value;
          document.getElementById("linjer").value = lin;

          let url = window.location.href;
          url += "&linje="+lin;
          console.log("url:",url);
          // alert(url);
         window.location.href = url;
          // Submit the form
          // document.getElementById("hovedform").submit();
        }
      </script>