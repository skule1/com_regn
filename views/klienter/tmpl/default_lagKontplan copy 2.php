<script>



    async function achkr() {

        var chk = document.getElementById('xchk');
        var sv = 1;
        if (chk.checked)
            sv = 1;
        else
            sv = 0;
        // alert("achk " + sv);
        console.log("achk2 ", chk);

        await $.ajax({
            type: "POST",
            url: "/index.php?option=com_regn&task=klienter.achk",
            data: ({
                chk: sv
            }),
            cache: false,
            success: function(tekst) {
                console.log("success", tekst);
                //   window.location.href = "?achk=" + tekst;
                //   console.log("Redirecting to achk=" + tekst);
                // document.getElementById('myForm').submit();
                // window.location.reload();
            }



        })
    }
</script>
<?php

if (isset($_GET['chk']))
    echo  $_GET['chk'];


echo 'LagKontopla!<br>';
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;


// $wa = JFactory::getApplication()
// 	->getDocument()
// 	->getWebAssetManager();
// $wa->useScript('jquery');
// $wa->registerAndUseStyle(
// 	'com_regn.style',
// 	'components/com_regn/css/klienter.css'
// );
// $wa->registerAndUseScript(
// 	'com_regn.script',
// 	'components/com_regn/js/klienter.js',
// 	[],
// 	['defer' => true]
// );
$wa = Factory::getApplication()
    //$wa = $this->document->getWebAssetManager()
    ->getDocument()
    ->getWebAssetManager();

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



global $model;
$model = $this->getModel('klienter');
$klasse = "Alle";
if (isset($_GET["klasse"]))
    $klasse = $_GET["klasse"];
//echo 'klasse: ' . $klasse . '<br>';


$funk = "Alle";
if (isset($_GET["funksjon"]))
    $funk = $_GET["funksjon"];

$user = JFactory::getUser();
$username = $user->username;

// if (isset($_GET['file'])) {
//     $dir='C:\\csv\\kontomaler\\';
//     $filnavn =   $_GET['file'];
//     $lines = file(filename: $dir.$filnavn);
//     $poster = $model->opprett_impkto($lines, 'ktomal');
$poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');



$r = 0;

// $firma = $model->hent_firma($database);
// $firma["kontomal"] = $filnavn;
// $model->oppdater_firma($firma);   


// henter poster fra ktomal-tabellen. Dersom den eksisterere, er kontoplan lagt inn
$poster = $model->hent_poster('ktomal', $klasse, $funk);

$chk1=1;
 foreach($poster as $p)
 if ($p->chk=="0")
   $chk1=0; 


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
<form action="">
        <table>
            <tr>
                <td></td>
                <td></td>
                <td><input type="text"  id=""></td>
                <td><button type="submit">opdater</button></td>
            </tr>
        </table>
    </form><br>
<form action="" >
    <table>
        <tr>

            <td colspan="5">
                <input type="checkbox"  id="xchk" <?php if ((isset($_GET['chk']) && $_GET['chk'] == 1) || ($chk1==1)) echo 'checked'; ?> onchange="achk()">
                <label for="funksjon">Velg en funksjon:</label>
                <select id="funksjon" onchange="funksjonsubmit()">
                    <option value="Alle" <?php if ($funk == "Alle") echo 'selected'; ?>>Alle</option>
                    <option value="Valgte" <?php if ($funk == "Valgte") echo 'selected'; ?>>Valgte</option>
                    <option value="Nye poster" <?php if ($funk == "Nye poster") echo 'selected'; ?>>Nye poster</option>
                    <option value="cc" <?php if ($funk == "cc") echo 'selected'; ?>>cc</option>
                </select>

                <label for="klasse">Filtrer klasse:</label>
                <select class="nykto" onchange="klassesubmit()">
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
                <button type="submit"></button>Generer kontoer</button>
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

            //     echo ' <td><input type="checkbox"  id="' . $rr.'"   value=' . $chk . '></td>';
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
                
                     value="' . $items[2] . '">       </td>';
            echo  $im;

            for ($i = 4; $i < sizeof($items); $i++) {
                //   $item=$items[$i];
                //          echo ' <td>   '.$i.'|'. $items[$i] .'   </td>';
                $im = ' <td>     <input  onchange="oppd(' . $items[2] . ')" style="width:'  . $p[$i - 1] . 'px" type="text" 
                    id="' . $items[2] . $i  . '"   
                
                     value="' . $items[$i] . '">       </td>';
                echo $im;
            }

            // $bb = ['Eiend', 'Egenk', 'Gjeld'];
            $b = $items[2];
            // //   $b='Eiend';
            //   if (in_array(substr($b, 0, 5), $bb)) {
            if (substr($b, 0, 5) < 3000)
                echo  ' <td><input type="text"  onchange="oppd(' . $items[2] . ')" id="' . $items[2] . 'saldo" value="' . $items[3] . '"></td>';

            // 

            // echo ' <td>' . $item . '</td>';
            echo '</tr>';
        }

        // if ($funk == "Nye poster")
        //     for ($i = 1; $i < 6; $i++)
        //         echo  ' <td><input type="text"  ></td>';

        ?>
    </table>
</form>
