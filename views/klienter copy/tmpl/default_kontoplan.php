<!-- <button onclick="openDialog()">Åpne dialog</button> -->

<dialog id="myDialog">
    <h3>Dette er en dialog</h3>
    <p>Dette er innholdet i dialogboksen.</p>
    <button onclick="closeDialog()">Lukk</button>
</dialog>

<script>
    //  openDialog();
    function openDialog() {
        document.getElementById("myDialog").showModal();
    }

    function closeDialog() {
        document.getElementById("myDialog").close();
    }
</script>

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

<?php
echo 'kontoplan<br>';
/*

Programmet henter psoster fra en fil med tekststrenger.
Postene er ord skilt med semicolon
Filenimporteres som en liste (array of strings);
Den modifieres direkte i listen.
Nye poster blir lagt til uten sortering.
*/

defined('_JEXEC') or die;
?>
<!-- <form method="GET" action="" )
    <table>
    <h1>
        <?php echo $this->msg; ?></h1>
    <h6>
        <button type="submit" name="go">Hent ny kontomal</button>
        <button type="submit" name="kontoplan">Lag kontoplan</button></td>
    </h6>
    </table>
</form> -->
<?php

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;

// Oppsett  for style og javascripts:

$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/ktoimport.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/ktoimport.js',
    [],
    ['defer' => true]
);



// if (isset($_GET['hent'])) {
//     echo 'hent<br>';
// }

// if (isset($_GET['go'])) {
//     echo $this->loadTemplate('firma');
// }

// if (isset($_GET['kontoplan'])) {
//     echo $this->loadTemplate('kontoplan');
// }
// $klasse = "Alle";
// if (isset($_GET["klasse"]))
//     $klasse = $_GET["klasse"];

// $funksjon = "Alle";
// if (isset($_GET["funksjon"]))
//     $funksjon = $_GET["funksjon"];

$gruppe = "Alle";
$model = $this->getModel('klienter');
// $filnavn = $model->hent_filnavn();
// if (str_contains($filnavn, "html")) {
//     echo $filnavn;
//     //   $this->loadTemplate();
// } else 
{
    // $saldoer = $model->hent_saldoer();  // sjekke om registre er tomme før saldo hentes
    // //if (substr($saldoer, 0, 12) == "ikke_eksisterer") {
    // if (trim($saldoer) != "ikke_eksisterer") {
    //     echo '<dialog open><p>Kontoplanen eksisterer allerede. Slett den før du importerer en ny.</p><button onclick="this.parentElement.close()">Lukk</button></dialog>';
    //     return;
    // }
    // else {
    //     echo '<dialog open><p>Kontoplanen eksisterer ikke. Du kan importere en ny kontoplan.</p><button onclick="this.parentElement.close()">Lukk</button></dialog>';
    // }   
    //$filnavn=$model->hent_filnavn();
    // $lines = file("data2.csv");  // henter hele csv-filen som en array
    // $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti

    $p = [100, 200, 150, 150, 150, 150];
    $words = "";
    $klasse = 'Valgte';
    $poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');
    if (!$poster)
        echo $this->loadTemplate('csv');
    if ($poster) {  // hvis poster på kontomal finnes
        $kontoposter = $model->lag_kontoplan($poster);
        $fields = implode(';', array_keys(get_object_vars($poster[0])));
        // $firstItem = array_shift($lines);
        // $forstitem = trim($firstItem);
        $words = explode(";", $fields);


        $i = 0;
        $saldo = 0;
        $resultat = ['Inntekter', 'Kostnader', 'Finans'];
        $balanse = ['Eiendeler', 'Egenkapital', 'Gjeld'];
    }
?>
    <form action="" id="myForm" name="myForm" method="GET" style="margin-left:120px;">
        <table>
            <tr>

                <!-- <td colspan="5"><label for="funksjon">Velg en funkjsjon:</label>
                <select name="funksjon" id="funksjon">
                    <option value="Alle" <?php if ($funksjon == "Alle") echo 'selected'; ?>>Alle</option>
                    <option value="Valgte" <?php if ($funksjon == "Valgte") echo 'selected'; ?>>Valgte</option>
                    <option value="Nye poster" <?php if ($funksjon == "Nye poster") echo 'selected'; ?>>Nye poster</option>
                    <option value="cc" <?php if ($funksjon == "cc") echo 'selected'; ?>>cc</option>
                </select>

                <label for="klasse">Filtrer klasse:</label>
                <select name="klasse" class="nykto" onchange="klassesubmit()">
                    <option value="Alle" <?php if ($klasse == "Alle") echo 'selected'; ?>>Alle</option>
                    <option value="Balanse" <?php if ($klasse == "Balanse") echo 'selected'; ?>>Balanse</option>
                    <option value="Resultat" <?php if ($klasse == "Resultat") echo 'selected'; ?>>Resultat</option>
                    <option value="Eiendeler" <?php if ($klasse == "Eiendeler") echo 'selected'; ?>>Eiendeler</option>
                    <option value="Egenkapital" <?php if ($klasse == "Egenkapital") echo 'selected'; ?>>Egenkapital</option>
                    <option value="Gjeld" <?php if ($klasse == "Gjeld") echo 'selected'; ?>>Gjeld</option>
                    <option value="Eiendeler" <?php if ($klasse == "Eiendeler") echo 'selected'; ?>>Eiendeler</option>
                    <option value="Inntekter" <?php if ($klasse == "Inntekter") echo 'selected'; ?>>Inntekter</option>
                    <option value="Kostnader" <?php if ($klasse == "Kostnader") echo 'selected'; ?>>Kostnader</option>
                    <option value="Finans" <?php if ($klasse == "Finans") echo 'selected'; ?>>Finans</option>
                </select> -->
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

                <?php
                // // foreach ($words as $word)
                if ($words)
                    for ($i = 3; $i < count($words); $i++)
                        echo '<th style="width:'  . $p[$i] . 'px">' . $words[$i] . '</th>' ?>

                <th>Saldo</th>
            </tr>

            <?php
            $chk = 0;
            //       foreach ($lines as $line) {
            foreach ($kontoposter as $post) {
                // // $values = array_values((array) $post);
                // $items1 = implode(';', get_object_vars($post));
                // $items1 = trim($items1);
                // $items = explode(";", $items1);
                // $field = implode(';', array_keys(get_object_vars($post)));
                // $fields = explode(";", $field);

                // // $items = [];
                // // for ($i = 0; $i < sizeof($values); $i++)
                // //     $items[] = $values[$i];
                // // $items = explode(";", $values);
                // if (isset($_GET[$items[0] . "chk"])) {
                //     $chk = $_GET[$items[0] . "0"];
                //     $items[3] = $_GET[$items[0] . "0"];
                //     $items[4] = $_GET[$items[0] . "1"];
                //     $items[5] = $_GET[$items[0] . "2"];
                //     $saldo = $_GET[$items[0] . "saldo"];
                // }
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

                // $rr = $items[1] . "chk";

                // //     echo ' <td><input type="checkbox"  id="' . $rr.'"   name="' . $rr.'" value=' . $chk . '></td>';
                // if ($items[0] == 1)
                //     echo '<td><input id="' . $rr . '" type="checkbox" onclick=" oppd(' . $items[1] . ')"    id="' . $items[1] . 0 . '"  checked';
                // else
                //     echo '<td><input id="' . $rr . '" type="checkbox" onclick=" oppd(' . $items[1] . ')"    id="' . $items[1] . 0 . '"unchcecked';
                // if (isset($_GET[$rr])) echo "checked"; //else echo "unchecked";
                // echo '/></td>';
                //     echo '<td><input name="ff" type="checkbox" value="ee" /></td>';
                // foreach ($items as $item) {

                $im = '<tr><td><input type="text" name="" id="" value="' . $post["Ktonr"] . '"></td>';
                $im .= '<td><input type="text" name="" id="" value="' . $post["Navn"] . '"></td>';
                $im .= '<td><input type="text" name="" id="" value="' . $post["kontoklasse"] . '"></td>';
                $im .= '<td><input type="text" name="" id="" value="' . $post["saldo"] . '"></td></tr>';
                //     $im = '  <td><input type="text"  onchange="oppd(' . $post->Ktonr . ')" id="' . $post->Ktonr  . 'Ktonr" name="' . $post->Ktonr  . 'Ktonr"  value="' . $post->Ktonr . '"></td>';
                //     $im .= '  <td><input type="text"  onchange="oppd(' . $post->Navn . ')" id="' . $post->Ktonr . 'Navn" name="' . $post->Ktonr  . 'Navn"  value="' . $post->Navn . '"></td>';
                //     $im .= '  <td><input type="text"  onchange="oppd(' . $post->rapportlinje  . ')" id="' . $post->Ktonr  . 'rapportlinje" name="' . $post->Ktonr  . 'rapportlinje"  value="' . $post->rapportlinje . '"></td>';
                //     $im .= '  <td><input type="text"  onchange="oppd(' . $post->Nettbank  . ')" id="' . $post->Ktonr  . 'Nettbank" name="' . $post->Ktonr  . 'Nettbank"  value="' . $post->Nettbank . '"></td>';
                //     $im .= '  <td><input type="text"  onchange="oppd(' . $post->Kontoklasse . ')" id="' . $post->Ktonr  . 'Kontoklasse" name="' . $post->Ktonr  . 'Kontoklasse"  value="' . $post->Kontoklasse . '"></td>';
                echo $im;
            }





            //     $im = ' <td hidden>     <input  onchange="oppd(' . $items[1] . ')"type="text" hidden
            //             id="' . $items[1] . 1 . '"   
            //              name="kto" 
            //              value="' . $items[1] . '">       </td>';
            //     echo  $im;

            //     for ($i = 3; $i < sizeof($items); $i++) {
            //         //   $item=$items[$i];
            //         //          echo ' <td>   '.$i.'|'. $items[$i] .'   </td>';
            //         $im = ' <td>     <input  onchange="oppd(' . $items[1] . ')" style="width:'  . $p[$i - 1] . 'px" type="text" 
            //             id="' . $items[1] . ($i - 1) . '"   
            //              name="' . $fields[$i] . '" 
            //              value="' . $items[$i] . '">       </td>';
            //         echo $im;
            //     }

            //     $bb = ['Eiend', 'Egenk', 'Gjeld'];
            //     $b = $items[5];
            //     //   $b='Eiend';
            //     if (in_array(substr($b,0,5), $bb)) {
            //         $im = '  <td><input type="text"  onchange="oppd(' . $items[1] . ')" id="' . $items[1] . 'saldo" name="' . $items[1] . 'saldo"  value="' . $items[2] . '"></td>';
            //         echo    $im;
            //     }

            //     // echo ' <td>' . $item . '</td>';
            //     echo '</tr>';
            // }

            ?>
            <tr>
                <td colspan="2"><button type="submit" name="ny" id="ny">Oppdater ny kontoplan</button></td>
            </tr>
        </table>
    </form>
<?php
}

?>