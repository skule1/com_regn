











<style>
    dialog {
        border: 2px solid #6e2828;
        border-radius: 5px;
        padding: 20px;
        box-shadow: 10px 20px 30px rgba(0, 0, 0, 0.8);
        background-color: lightcyan;
        width: 500px;
    }

    button {
        background-color: blue;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    dialog::backdrop {
        background: rgba(0, 0, 0, 0.5);
    }
</style>








<!DOCTYPE html>
<html lang="nb">

<head>
    <meta charset="UTF-8">
    <title>Min Registrering</title>
</head>

<script>
    function xchkrr() {

        console.log("xchk");
    }
</script>
<?php
/*

Programmet henter psoster fra en fil med tekststrenger.
Postene er ord skilt med semicolon
Filenimporteres som en liste (array of strings);
Den modifieres direkte i listen.
Nye poster blir lagt til uten sortering.
*/

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;

// Oppsett  for style og javascripts:

$wa = JFactory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/klienter.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/klienter.js',
    [],
    ['defer' => true]
);


echo 'default_kto<br>';
$model = $this->getModel('klienter');
$regnskapsar =   $model->ar(); // date("Y");
?>
<form method="GET" action="" )
    <table>
    <!-- <h1>
        <?php echo $this->msg; ?></h1> -->
    <h6>
        <button type="submit" name="reg">Hent ny regnskapsmal</button>
        <!-- <button type="submit" name="csv">Hent ny kontosmal</button> -->
        <button type="submit" name="kontoplan">Lag kontoplan</button>
        Regnskapsar:<input type="text" name="ar" value="<?php echo $regnskapsar ?>" id="ar" onchange="ar1()">

    </h6>
    </table>
</form>
<?php




$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

//$firma = $model->hent_firma(); //henter fra firmaregisteret på klientdatabasen
// if (!$firma)
// 	$$user->authProvider = $model->opprett_klient($username);  // oppretter firmaregisteret hvis det ikke finnes	
// else
// 	// må sjekke om klienten virkelig finnes i klientregistert og database:
//$klient = $model->hent_klient1($user->authProvider);   // henter klientdata  fra klientdatabase hvis klienten finnes
// $klienter = $model->klienter();
// if (!$klient)  // slette databasedef hvis klienten ikke finnes
// 	$klient = $model->opprett_klient_klient($user);
// //	$user->authProvider = null;
// // sjekke om firmaregistert finnes i databasen//





if ($name)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';
// else {
// 	$model->scann_klienter();
// 	echo '<a href="https://example.com"><button>Go to Example</button></a>';
// }


if (isset($_GET['ny'])) {
    echo $this->loadTemplate('ny');
}

if (isset($_GET['reg'])) {
    echo $this->loadTemplate('reg');
    return;
}

if (isset($_GET['csv'])) {
    echo $this->loadTemplate('csv');
} elseif (isset($_GET['kontoplan']))
    echo $this->loadTemplate('kontoplan');
else {

    // $app = Factory::getApplication();oppd
    // // Force template (style name, not folder)
    // $app->setTemplate('kontoplan');

    // $link = Route::_('index.php?option=com_regn&view=ktoimport&Kontoplan=' . $app->input->'Kontoplan');
    if (isset($_GET['achk'])) {

        $xchk = $_GET['achk'];
        echo 'xchk ' . $xchk . '<br>';
    }
    if (isset($_GET['hent'])) {
        echo 'hent<br>';
    }
    if (isset($_GET['funk'])) {
        echo 'funk<br>';
        $funk = $_GET['funk'];
    }

    $klasse = "Alle";
    if (isset($_GET["klasse"]))
        $klasse = $_GET["klasse"];
    //echo 'klasse: ' . $klasse . '<br>';


    $funk = "Alle";
    if (isset($_GET["funksjon"]))
        $funk = $_GET["funksjon"];

    if (!$funk)
        $funk = "Alle";

    // $filnavn=$model->hent_filnavn();
    // $lines = file("data2.csv");  // henter hele csv-filen som en array
    //   $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
    $words = $model->hent_felt('folder_name');
  //  if (!$words) {
        // $filnavn = $model->hent_filnavn();
        // if (str_contains($filnavn, "html")) {
        //     echo $filnavn;
        //     return;
        //     //          $this->LoadTemplate('csv');
        //     //          $this->setLayout('default');
        //     //           echo $this->loadTemplate('csv');
        //     // } elseif (!$filnavn) {
        //     //     echo 'Ingen kontomal er opprettet.<br>';
        //     //     echo 'Last opp en csv-fil med kontoplanen og prøv igjen.<br>';
        //     // } else {
        //     //     $filnavn = "./components/com_regn/uploads/" . $filnavn;
        // } else {
        //     $lines = file($filnavn);  // henter hele csv-filen som en array
        //     $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
        //     //    $words = $model->hent_felt('Kontotype');
        //     if ($user->authProvider != 'r') {
        //         $user->authProvider = substr($user->authProvider, 1);
        //         $model->oppdater_user($user);
        //     }
        // }
    // }

    // henter poster fra ktomal-tabellen. Dersom den eksisterere, er kontoplan lagt inn
    $poster = $model->hent_poster('ktomal', $klasse, $funk);
    if ($poster) {
        if ($user->authProvider[0] != 'r') {
            $user->authProvider = substr($user->authProvider, 1);
            $model->oppdater_user($user);
        }
        $fields = implode(';', array_keys(get_object_vars($poster[0])));
        // $firstItem = array_shift($lines);
        // $forstitem = trim($firstItem);
        $words = explode(";", $fields);
        if (count($words) > 5)
            $kontotyper = $model->kontotyper($poster, $words);

        //    $antall_poster = $model->antall_poster('ktomal');
        $antall_poster = $model->antall_poster('ktomal');
        //   if (($poster == null) || ($poster == "Ingen kontomal er opprettet")) {
        if ((int)$antall_poster == 0) {
            echo 'Ingen kontomal er opprettet.<br>';
            //      echo $this->loadTemplate('csv');

            $filnavn = $model->hent_filnavn();

            if ($filnavn) {
                $filnavn = "./components/com_regn/uploads/" . $filnavn;
                $lines = file(filename: $filnavn);
                if ($lines)
                    $poster = $model->opprett_impkto($lines, 'ktomal');
                //    $poster = $model->hent_poster('ktomal', $klasse, $funk);
                //$filnavn=$model->hent_filnavn();
                // $lines = file("data2.csv");  // henter hele csv-filen som en array
                // $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
                // $tt = 4;
                else {
                    echo 'Filen ' . $filnavn . ' finnes ikke.<br>';
                    echo 'Last opp en csv-fil med kontoplanen og prøv igjen.<br>';
                }
            }






            //      return;
        }
        // if (!$poster)
        //     return;
        // $fields = implode(';', array_keys(get_object_vars($poster[0])));
        // // $firstItem = array_shift($lines);
        // // $forstitem = trim($firstItem);
        // $words = explode(";", $fields);
        // if (count($words) > 5)
        //     $kontotyper = $model->kontotyper($poster, $words);
    }
    $p = [100, 100,  200, 150, 150, 150, 150];
    $i = 0;
    $saldo = 0;
    $resultat = ['Inntekter', 'Kostnader', 'Finans'];
    $balanse = ['Eiendeler', 'Egenkapital', 'Gjeld'];
    if (!$funk)
        $funk = "Alle";
    $r = 3;

?><br>
    <form action="" id="myForm" name="myForm" method="GET" style="margin-left:120px;">
        <table>
            <tr>

                <td colspan="5">
                    <input type="checkbox" name="xchk" id="xchk" <?php if (isset($_GET['achk']) && $_GET['achk'] == 1) echo 'checked'; ?> onchange="achk()">
                    <label for="funksjon">Velg en funksjon:</label>
                    <select name="funksjon" id="funksjon" onchange="funksjonsubmit()">
                        <option value="Alle" <?php if ($funk == "Alle") echo 'selected'; ?>>Alle</option>
                        <option value="Valgte" <?php if ($funk == "Valgte") echo 'selected'; ?>>Valgte</option>
                        <option value="Nye poster" <?php if ($funk == "Nye poster") echo 'selected'; ?>>Nye poster</option>
                        <option value="cc" <?php if ($funk == "cc") echo 'selected'; ?>>cc</option>
                    </select>

                    <label for="klasse">Filtrer klasse:</label>
                    <select name="klasse" class="nykto" onchange="klassesubmit()">
                        <option value="Alle" <?php if ($klasse == "Alle") echo 'selected'; ?>>Alle</option>
                        <option value="Balanse" <?php if ($klasse == "Balanse") echo 'selected'; ?>>Balanse</option>
                        <option value="Resultat" <?php if ($klasse == "Resultat") echo 'selected'; ?>>Resultat</option>
                        <?php
                        if ($words)
                            if (sizeof($words) > 5) {
                                foreach ($kontotyper as $type) {
                                    echo ' <option value="' . $type . '"';
                                    if ($klasse == $type)
                                        echo 'selected';
                                    echo '>' . $type . '</option>';
                                }
                            }

                        ?>
                    </select>
                </td>
                <!-- <td>
                <select name="gruppe" class="nykto">
                    <option value="Alle" <?php if ($gruppe == "Alle") echo 'selected'; ?>>Alle</option>
                    <option value="Balanse" <?php if ($gruppe == "Balanse") echo 'selected'; ?>>Balanse</option>
                    <option value="Resultat" <?php if ($gruppe == "Resultat") echo 'selected'; ?>>Resultat</option>

                </select>
            </td> -->
            </tr>
            <tr>
                <th>Valg</th>
                <?php
                // // foreach ($words as $word)
                if ($words)
                    for ($i = 4; $i < count($words); $i++)
                        echo '<th style="width:'  . $p[$i] . 'px">' . $words[$i] . '</th>' ?>

                <th>Saldo</th>
            </tr>

        <?php
        $chk = 0;
        //       foreach ($lines as $line) {
        foreach ($poster as $post) {
            // $values = array_values((array) $post);
            $items1 = implode(';', get_object_vars($post));
            $items1 = trim($items1);
            $items = explode(";", $items1);
            $field = implode(';', array_keys(get_object_vars($post)));
            $fields = explode(";", $field);

            // $items = [];
            // for ($i = 0; $i < sizeof($values); $i++)
            //     $items[] = $values[$i];
            // $items = explode(";", $values);
            if (isset($_GET[$items[0] . "chk"])) {
                $chk = $_GET[$items[0] . "0"];
                $items[3] = $_GET[$items[0] . "0"];
                $items[4] = $_GET[$items[0] . "1"];
                $items[5] = $_GET[$items[0] . "2"];
                $saldo = $_GET[$items[0] . "saldo"];
            }
            $i = 0;

            // if (((in_array(trim($items[2]), $balanse)) && $klasse === "Balanse")
            //     ||
            //     ((in_array(trim($items[2]), $resultat) && ($klasse == "Resultat")))
            //     ||
            //     ($klasse == "Alle")
            //     ||
            //     (!(in_array($klasse, ['Resultat', 'Balanse']))
            //         &&
            //         ((trim($items[2]) == $klasse) || ($klasse == "Alle")))
            // ) {  // velge gruppe
            //     echo '<tr>';

            $rr = $items[2] . "chk";

            //     echo ' <td><input type="checkbox"  id="' . $rr.'"   name="' . $rr.'" value=' . $chk . '></td>';
            if ($items[0] == 1)
                echo '<td><input id="' . $rr . '" type="checkbox" onclick=" oppd(' . $items[2] . ')"    id="' . $items[2] . 'chk' . '"  checked';
            else
                echo '<td><input id="' . $rr . '" type="checkbox" onclick=" oppd(' . $items[2] . ')"    id="' . $items[2] . 'chk' . '" unchcecked';
            if (isset($_GET[$rr])) echo "checked"; //else echo "unchecked";
            echo '/></td>';
            //     echo '<td><input name="ff" type="checkbox" value="ee" /></td>';
            // foreach ($items as $item) {

            $im = ' <td hidden>     <input  onchange="oppd(' . $items[2] . ')"type="text" hidden
                    id="' . $items[2] . 2 . '"   
                     name="kto" 
                     value="' . $items[2] . '">       </td>';
            echo  $im;

            for ($i = 4; $i < sizeof($items); $i++) {
                //   $item=$items[$i];
                //          echo ' <td>   '.$i.'|'. $items[$i] .'   </td>';
                $im = ' <td>     <input  onchange="oppd(' . $items[2] . ')" style="width:'  . $p[$i - 1] . 'px" type="text" 
                    id="' . $items[2] . $i  . '"   
                     name="' . $fields[$i] . '" 
                     value="' . $items[$i] . '">       </td>';
                echo $im;
            }

            // $bb = ['Eiend', 'Egenk', 'Gjeld'];
            $b = $items[2];
            // //   $b='Eiend';
            //   if (in_array(substr($b, 0, 5), $bb)) {
            if (substr($b, 0, 5) < 3000)
                echo  ' <td><input type="text"  onchange="oppd(' . $items[2] . ')" id="' . $items[2] . 'saldo" name="' . $items[2] . 'saldo"  value="' . $items[3] . '"></td>';

            // 

            // echo ' <td>' . $item . '</td>';
            echo '</tr>';
        }
    }
    // if ($funk == "Nye poster")
    //     for ($i = 1; $i < 6; $i++)
    //         echo  ' <td><input type="text"  ></td>';

        ?>
        </table>
    </form>
    <script>
        function achk1() {
            const checkbox = document.getElementById('xchk');
            console.log("achk1" + checkbox);
            alert("achk1" + checkbox.checked);
        }
    </script>