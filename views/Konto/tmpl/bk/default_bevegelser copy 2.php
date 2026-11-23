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
$poster = $model->bilagsposter($ktonr, $regnskapsar,$id, $antall, '', '') ;
$p = [5, 10, 5, 10, 10, 10, 10, 30, 30]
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
//$info_poster=$mode->get_info_poster($ktonr, $regnskapsar, $id, $antall);

