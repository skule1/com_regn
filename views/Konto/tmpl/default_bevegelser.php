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
$kontoer = $model->kontoer();
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;

$regnskapsar = $firma->regnskapsar;
$konfig = json_decode($firma->konfig);



$ktonr = null;
$poster = null;
if (isset($_GET['ktonr'])) {
  $ktonr = $_GET['ktonr'];
  $regnskapsar = $_GET['regnskapsar'];
  $periode = $_GET['periode'];
  $antall = $_GET['antall'];

  //   echo $this->loadTemplate('bevegelser');
  // return;
}




// if (isset($_GET['ktonr'])) {
//   $ktonr = $_GET["ktonr"];
//   $regnskapsar = $_GET["regnskapsar"];
//   $periode = $_GET["periode"];
//   $antall = $_GET["antall"];
// } else {
//   $ktonr = $kontoer[0];
//   $periode = $konfig->periode;
//   $antall = $konfig->ant_post;
// }













// if ($regnskapsar == 'Alle år')
//   $regnskapsar = 0;


if ($periode == 'Alle')
  $id = 0;
else {
  $index = array_search($periode, array_column($perioder, 'Periodenavn'));
  $id = $perioder[$index]->nr;
}

// $fmt = new NumberFormatter('nb_NO', NumberFormatter::CURRENCY);
// // foreach ($kontoer as $konto) {
// //   echo  $konto->Ktonr . ' ' . $konto->Navn . '<br>';
// // }
$nr = 1;
if (isset($_GET['ktonr'])) {
  $regnskapsar = $_GET['regnskapsar'];
  $ktonr = $_GET['ktonr'];
}
$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

if ($username)
  echo '<h5>Klient: ' . $user->name . '<br></h5>';

$value = $session->get('klient');
$model = $this->getModel('konto');
$kontoer = $model->kontoer();
$firma = $model->firma();
$regnskapsars = $model->regnskapsars();
$perioder = $model->perioder();
$periode = $firma->periode;

$regnskapsar = $firma->regnskapsar;
$konfig = json_decode($firma->konfig);
//$antall = 20;

// if (isset($_SESSION['ktonr']))
//   $ktonr = $_SESSION['ktonr'];

// if (isset($_SESSION['regnskapsar']))
//   $regnskapsar = $_SESSION['regnskapsar'];

// if (isset($_SESSION['periode']))
//   $periode = $_SESSION['periode'];

// if (isset($_SESSION['antall']))
//   $antall = $_SESSION['antall'];



// if (isset($_GET['regnskapsar'])) {
//   $regnskapsar = $_GET['regnskapsar'];
//   $_SESSION['regnskapsar'] = $regnskapsar;
// }
// if (isset($_GET['periode'])) {
//   $periode = $_GET['periode'];
//   $_SESSION['periode'] = $periode;
// }
// if (isset($_GET['antall'])) {
//   $antall = $_GET['antall'];
//   $_SESSION['antall'] = $antall;
// }
$filter = "";
$sort = "Beløp";
if (isset($_GET['ktonr'])) {
  $ktonr = $_GET["ktonr"];
  $regnskapsar = $_GET["regnskapsar"];
  $periode = $_GET["periode"];
  $antall = $_GET["antall"];
  if (isset($_GET["filter"]))
    $sort = $_GET["filter"];
  if (isset($_GET["sort"]))
    $sort = $_GET["sort"];
} else {
  $ktonr = ''; // $kontoer[0]->Ktonr;
  $periode = $konfig->periode;
  $antall = $konfig->ant_post;
}




?>
<form action="" method="get">
  <table class="table1" border="0" cellspacing="0" cellpadding="5">
    <tr>
      <td>

        <select class="select" name="kto" id="kto" onchange="select2()">
          <?php if (!$ktonr) echo '<option>Velg konto</option>'; ?>
          <?php foreach ($kontoer as $konto) { ?>
            <option
              <?php {
                if (!property_exists($konfig, "konto"))
                  //               $konfig->konto = $konto->Ktonr;
                  // if ($konto->Ktonr == $konfig->konto)
                  if ($konto->Ktonr == $ktonr)
                    echo 'selected';
              } ?>
              value="<?php echo $konto->Ktonr; ?>"><?php echo $konto->Ktonr . ' ' . $konto->Navn; ?></option>
          <?php } ?>
        </select>
      </td>
      <td>
        &nbsp;&nbsp;Regnskapsar:
        <select name="arselect" id="ar" onchange="select2()">
          <?php foreach ($regnskapsars as $ar) { ?>
            <option <?php
                    if ($ar == $regnskapsar)
                      echo 'selected';  ?>
              value="<?php echo $ar; ?>"><?php echo $ar; ?></option>
          <?php } ?>
      </td>
      <td>
        &nbsp;&nbsp; Periode:
        <select name="perselect" id="periode" onchange="select2()">
          <?php foreach ($perioder as $per) { ?>
            <option <?php
                    if ($per->Periodenavn == $konfig->periode)
                      echo 'selected';  ?>
              value="<?php echo $per->Periodenavn; ?>"><?php echo $per->Periodenavn; ?></option>
          <?php } ?>
      </td>
      <td>
        &nbsp;&nbsp; Sortert etter:
        <select name="perselect" id="periode" onchange="select2()">
          <option <?php
                  if ("Dato" == $sort)
                    echo 'selected';  ?>
            value="Dato">Dato</option>
          <option <?php
                  if ("Beløp" == $sort)
                    echo 'selected';  ?>
            value="Beløp">Beløp</option>
      </td>
      <td>&nbsp;&nbsp; Filter:
        <input class="rr" type="text" name="filter" id="filter" value="<?php echo $filter; ?>"></input>
      </td>
    </tr>
    <tr>
      <td rowspan="7"> &nbsp;&nbsp; Antall:

        <input class="rr" type="number" style="width: 60px;" id="antall" name="antall" value="<?php echo $konfig->ant_post;  ?>" onchange="select2()">
        &nbsp;&nbsp;
        <input class="ttd" type="button" value="|<">&nbsp;
        <input class="ttd" type="button" value="<<">&nbsp;
        <input class="ttd" type="button" value=">>">&nbsp;
        <input class="ttd" type="button" value=">|">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;.
        <!-- <button  type="submit" name="angre"><u>Angre</button></u></button> -->
        <!-- <button  type="submit" name="csv"><u>Lagre csv backup</u></button>
        <button  type="submit" name="ny_konto4"><u>Ny konto</u></button> -->
      </td>

    </tr>
  </table>
</form>
<br>
<?php
if (isset($_GET['csv'])) {
  $ktonr = $_GET['csv'];
  echo $this->loadTemplate('csv');
  return;
}


if (isset($_GET['ny_konto'])) {
  $ktonr = $_GET['ny_konto'];
  echo $this->loadTemplate('ny_konto');
  return;
}


if (isset($_GET['angre'])) {
  $ktonr = $_GET['angre'];
  echo $this->loadTemplate('angre');
  return;
}

// if (isset($_GET['ktonr'])) {
//   $ktonr = $_GET['ktonr'];
//   echo $this->loadTemplate('bevegelser');
//   return;
// }
?>
<script>
  function ktoselect2BA() {

    const ktonr = document.getElementById("kto").value;
    console.log('ktoselect2 ', ktonr);
    const url = new URL(window.location);
    url.searchParams.set("ktonr", document.getElementById("kto").value);
    //url.searchParams.set("sort", "name");

    window.history.replaceState({}, "", url);
    window.location.reload();
  }




  function ktoselect2B() {
    console.log("ktoselect2B");
  }







  function ktoselect2BB() {
    console.log("ktoselect2B");
    const kto = document.getElementById('kto').value;
    const ar = document.getElementById('ar').value;
    const periode = document.getElementById('periode').value;
    const antall = document.getElementById('antall').value;
    console.log("ktoselect2", kto, ar, periode, antall);
    window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
    console.log("onchange", kto, ar, periode, antall);



    const url = new URL(window.location.href);

    // 2. Set the 'layout' parameter (e.g., 'default', 'edit', 'summary')
    // If layoutName is 'default', it's often cleaner to just remove the parameter
    if ('bevegelser' === 'default') {
      url.searchParams.delete('layout');
    } else {
      url.searchParams.set('layout', 'bevegelser');
    }

    // 3. Remove 'task' to ensure we don't accidentally re-run a controller method
    url.searchParams.delete('task');

    // 4. Redirect the browser
    window.location.href = url.toString();




    function select2rr() {
      console.log("select2");
      const kto = document.getElementById('kto').value;
      const ar = document.getElementById('ar').value;
      const periode = document.getElementById('periode').value;
      const antall = document.getElementById('antall').value;
      console.log("onchange", kto, ar, periode, antall);
      window.location = `http://localhost/index.php/konto?view=Konto&layout=bevegelser&ktonr=${kto}&regnskapsar=${ar}&periode=${periode}&antall=${antall}`;
    }







  }
</script>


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
    <?PHP
    // }
    //$ktonr = $_GET["ktonr"];
    //echo $ktonr;
    // $poster = $model->bilagsposter($ktonr, $regnskapsar,$id, $konfig->ant_post, '', '', ''); // $kategori --- IGNORE ---;
    if ($ktonr) {
      $poster = $model->bilagsposter($ktonr, $regnskapsar, $id, $antall, '', '', ''); // $kategori --- IGNORE ---;
      $p = [5, 10, 5, 10, 10, 10, 10, 30, 30]
    ?>




      </tr>

      <?php if ($poster) foreach ($poster as $post) {
        $ir = '<tr><td style="width: 50px; text-align: right;">' . $nr++ .
          '</td><td style="width: 80px; text-align: right;">' . $post->ref .
          '</td><td style="width: 40px;text-align: right; ">' . $post->bilagsart .
          '</td><td style="width: 100px; text-align: right; ">' . date('d.m.Y',  strtotime($post->Dato))  .
          '</td><td style="width: 80px; text-align: right;">' . $post->debet .
          '</td><td style="width: 80px; text-align: right;">' . $post->kredit .
          '</td><td style="text-align: right;" width="100px;">' .  number_format($post->belop, 2, ',', '.') .                                          // $fmt->formatcurrency($post->belop, "NOK") .
          '</td><td style="width: 300px; padding-left: 20px;">' . $post->Tekst .
          '</td><td style="width: 500px;">' . substr($post->kontoinfo, 0,  length: 35) .
          '</td></tr>';
        echo $ir;
      } ?>
  </table>
</form>
<?php
      $info_poster = $model->info_poster($ktonr, $regnskapsar, $id,  $konfig->ant_post, '', '', '');

      echo '<br><table><tr><td class="td4">Antall:</td> <td class="td4">'
        . $info_poster->cnt  . '</td> <td class="td4">Debet:</td> <td class="td4">'
        . number_format($info_poster->debet, 2, ',', '.') . '</td><td class="td4">Kredit:</td> <td class="td4">'
        . number_format($info_poster->kredit, 2, ',', '.') . '</td></tr></table>';
    }
?>
<style>
  .td4 {
    /*padding: 5px;*/
    width: 80px;
  }
</style>