<?php
require_once 'default.php';


if ($regnskapsar == 'Alle år')
  $regnskapsar = 0;


if ($periode == 'Alle perioder')
  $id = 0;
else {
  $index = array_search("April", array_column($perioder, 'Periodenavn'));
  $id = $perioder[$index]->nr;
}

$fmt = new NumberFormatter('nb_NO', NumberFormatter::CURRENCY);
// foreach ($kontoer as $konto) {
//   echo  $konto->Ktonr . ' ' . $konto->Navn . '<br>';
// }
$nr = 1;
$ktonr = $_GET["ktonr"];
//echo $ktonr;
//$poster = $model->bilagsposter($ktonr, $regnskapsar, $id, $_SESSION['antall']);
$p = [5, 10, 5, 10, 10, 10, 10, 30, 30];
$kategori = '';
if (isset($_GET["kategori"]))
  $kategori = $_GET["kategori"];
echo 'kategori: ' .  $kategori. '<br>'; 
?>

<form action="" method="get" id="valg">
  <table>
    <tr>
      <td>
        <input type="text" name="search" id="search">
        <input type="button" onclick="sok1()" value="Søk">
        <label id="fra" for="kategori" hidden>Fra</label>
        <input id="fra1" type="text" name="fra1" hidden>
        <label id="til" for="kategori" hidden>Til:</label>
        <input id="til1" type="text" name="til1" hidden>

      </td> 
      <td>
        <label for="kategori">Velg søkebegrep:</label>
        <select name="kategori" id="kategori"   onchange="sok1()">
          <option value="frisok" <?php if ($kategori == "frisok") echo "selected"; ?>>Frisøk</option>
          <option value="belop" <?php if ($kategori == "belop") echo "selected"; ?>>Beløp</option>
          <option value="belop intervall" <?php if ($kategori == "belop intervall") echo "selected"; ?>>Beløp intervall</option>
          <option value="dato" <?php if ($kategori == "dato") echo "selected"; ?>>Dato</option>
          <option value="dato intervall" <?php if ($kategori == "dato intervall") echo "selected"; ?>>Dato intervall</option>
          <option value="bunt" <?php if ($kategori == "bunt") echo "selected"; ?>>Bunt</option>
        </select>
      </td>
    </tr>
  </table>
</form>


<div id="kto">This is hidden</div>

<script>
  // document.getElementById("kto").style.display = "none";
  // document.getElementById("fra").style.display = "none";
  // document.getElementById("til").style.display = "none";
  // document.getElementById("fra1").style.display = "none";
  // document.getElementById("til1").style.display = "none";
  //   document.getElementById("til1").style.display = "show";
  // document.getElementById("til").hidden = false;
  // document.getElementById("til1").hidden = false;
  // document.getElementById("fra").hidden = false;
  // document.getElementById("fra1").hidden = false;  
</script>

<?php


$search = '';
$kategori = '';


if (isset($_GET["search"]))
  $search = $_GET["search"];

if (isset($_GET["kategori"]))
  $kategori = $_GET["kategori"];


$poster = $model->bilagsposter($ktonr, $regnskapsar, $id, $antall, $search, '',$kategori);



?>


<form action="">
  <table>
    <tr>
      <th style="width: 15px;">nr</th>
      <th style="width: 60;">Ref</th>
      <th style="width: 15px;">Art</th>
      <th style="width: 150;">Dato</th>
      <th style="width: 50px;">Debet</th>
      <th style="width: 50px;">Kredit</th>
      <th style="width: 50px;">Beløp</th>
      <th style="width: 200px;">Tekst</th>
      <th style="width: 400px;">Info</th>
    </tr>


    </tr>
    <?php foreach ($poster as $post) {
      $ir = '<tr><td style="width: 50px; text-align: right;">' . $nr++ .
        '</td><td style="width: 80px; text-align: right;">' . $post->ref .
        '</td><td style="width: 40px;text-align: right; ">' . $post->Bilagsart .
        '</td><td style="width: 100px; text-align: right; ">' . date('d.m.Y',  strtotime($post->Dato))  .
        '</td><td style="width: 80px; text-align: right;">' . $post->debet .
        '</td><td style="width: 80px; text-align: right;">' . $post->kredit .
        '</td><td style="text-align: right;" width="100px;">' .  number_format($post->belop, 2, ',', '.') .                                          // $fmt->formatcurrency($post->belop, "NOK") .
        '</td><td style="width: 300px; padding-left: 20px;">' . $post->Tekst .
        '</td><td style="width: 500px;">' . substr($post->kontoinfo, 0,  length: 45) .
        '</td></tr>';
      echo $ir;
    } ?>
  </table>
</form>
<?php
$info_poster=$model->info_poster($ktonr, $regnskapsar, $id, $antall,'','','');

echo '<br><table><tr><td class="td4">Antall:</td> <td class="td4">' 
.$info_poster->cnt  . '</td> <td class="td4">Debet:</td> <td class="td4">' 
.number_format($info_poster->debet, 2, ',', '.') . '</td><td class="td4">Kredit:</td> <td class="td4">' 
. number_format($info_poster->kredit, 2, ',', '.') . '</td></tr></table>';
?>
<style>
.td4{
  /*padding: 5px;*/
  width: 80px;
}

</style>
<!-- 
// $bevegelser = $model->getListQuery1($ktonr);
// foreach ($bevegelser as $bevegelse) {

$app = \Joomla\CMS\Factory::getApplication();

$app->redirect(
    'index.php?option=com_regn&view=konto&layout=default'
);
?>

bevegelse| -->


<script>
  function soke1() {
    var search = document.getElementById("search").value;
    var kategori = document.getElementById("kategori").value;
    console.log("søk: " + search + ", Kategori: " + kategori); // Log the search parameters for debugging
    // // Send AJAX request to the server
    // var xhr = new XMLHttpRequest();
    // xhr.open("POST", "index.php?option=com_regn&task=konto.sok", true);
    // xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    // xhr.onreadystatechange = function() {
    //   if (xhr.readyState === 4 && xhr.status === 200) {
    //     // Handle the response from the server
    //     var response = JSON.parse(xhr.responseText);
    //     console.log(response); // Log the response for debugging
    //     // You can update the UI with the search results here
    //   }
    // };
    // xhr.send("sok=" + encodeURIComponent(search) + "&kategori=" + encodeURIComponent(kategori));
  }
</script>