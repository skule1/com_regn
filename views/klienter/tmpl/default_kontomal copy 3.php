<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
s

<body>
    <h3>
        Kontomal
    </h3>

    <?php


    $model = $this->getModel('klienter');
    // $input = Factory::getApplication()->input;
    $datafelts = $model->datafelt("qo7sn_regn_ktomal");
    if (isset($_GET["mode"])) {
        $mode = $_GET["mode"];
        if ($mode == "rediger")
            $kontomalliste = $model->kontomal();
        else {
            if (isset($_GET["file"]))
                $kontofil = $_GET["file"];
            $firma = $model->hent_firma();
            $firma->kontomal = $kontofil;
            $model->oppdater_firma($firma);
            $dir = 'C:\csv\kontomaler\\';
            $fil = $dir . $kontofil;
            $lines = file($fil, FILE_IGNORE_NEW_LINES);
            // echo '<form> <table>';
            $array = explode(';', $lines[0]);
            // foreach ($array as $item)
            //     echo '<tr><td>' . $item . '</td></tr>';
            // echo '</table>'; 

            $fields = $model->tablefields("qo7sn_regn_ktomal");
            $array1 = [];
            $array1[] = '&lt;Velg felt&gt;';
            for ($i = 0; $i < sizeof($fields); $i++)
                $array1[] = $fields[$i]->Field;
            // echo '<form> <table>';
            // foreach ($array as $item)
            //     echo '<tr><td>' . $item . '</td></tr>';
            // echo '</table>';

            echo '<form><table><td>Kontonr</td><td><select onchange="selectchange()" id="ktonr">';
            echo '<option>&lt;Velg felt&gt;</option>';
            foreach ($array as $item) {
                echo '<option value="' . $item . '"';
                if ($item == "Kontonr") echo 'selected';
                echo ' >' . $item . '</option>';
            }
            echo '</select></td></tr>';

            echo '<tr><td>Kontonavn</td><td><select onchange="selectchange()" id="ktonavn">';
            echo '<option>&lt;Velg felt&gt;</option>';
            foreach ($array as $item) {
                echo '<option value="' . $item . '"';
                if ($item == "Kontonavn") echo 'selected';
                echo '>' . $item . '</option>';
            }
            echo '</select></td></tr>';

            echo '<tr><td>Kontotype</td><td><select onchange="selectchange()" id="ktotype">';
            echo '<option>&lt;Velg felt&gt;</option>';
            foreach ($array as $item) {
                echo '<option value="' . $item . '"';
                if ($item == "Kontotype") echo 'selected';
                echo '>' . $item . '</option>';
            }
            echo '</select></td></tr>';

            echo '<tr><td>Kontoklasse</td><td><select onchange="selectchange()" id="ktoklasse">';
            echo '<option>&lt;Velg felt&gt;</option>';
            foreach ($array as $item) {
                echo '<option value="' . $item . '"';
                if ($item == "Kontoklasse") echo 'selected';
                echo '>' . $item . '</option>';
            }
            echo '</select></td></tr>';

            echo '<tr><td>Saldo</td><td><select onchange="selectchange()" id="saldo">';
            echo '<option>&lt;Velg felt&gt;</option>';
            echo '<option>&lt;Ignorer&gt;</option>';
            foreach ($array as $item) {
                echo '<option value="' . $item . '"';
                if ($item == "Saldo") echo 'selected';
                echo '>' . $item . '</option>';
            }
            echo '</select></td></tr>';


            echo '<button type="button" id="btn4" onclick="genkto()" disabled>
            Lag kontomal</button>';
            echo  ' </table></form>';

            if (isset($_GET["felt"])) {
                $jsonfelt = $_GET["felt"];
                $felt = json_decode($jsonfelt);
                $kontomalliste = $model->hent_csv_kontomal($lines, $jsonfelt);
            }


            return;

            // $kontomalliste = $model->hent_csv_kontomal($lines, $felt);

            if (($kontofil == "#Velg%20mal&gt;") || ($kontofil == "")) {
    ?>
                <dialog id="myPopup">
                    <h5>kontomal ikke valgt<br>Velg en mal</h5>
                    <button type="button" onclick="chooseOption(1)">
                        Ok
                    </button>
                </dialog>


                <script>
                    function chooseOption(choice) {
                        document.getElementById("myPopup").close();
                        if (choice === 1) {
                            console.log("Choice 1 selected");
                            window.location.href = "/index.php?option=com_regn&view=klienter";
                        }
                        if (choice === 2) {
                            console.log("Choice 2 selected");
                            // do something else
                        }
                    }
                    document.getElementById("myPopup").showModal()
                </script>
    <?php
                return;
            }
        }
    }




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

    // if (isset($_GET["file"]))
    //     $file = $_GET["file"];



    // if (isset($_GET["mode"])) {
    //     $mode = $_GET["mode"];
    //     if ($mode == "rediger") {
    //         $kontomalliste = $model->kontomal();
    //     } else {

    //         if (isset($_GET["file"]))
    //             $kontofil = $_GET["file"];
    //         if (isset($_GET["chk"]))
    //             $kontomalliste = $model->kontomal();
    //         else {
    //             $dir = 'C:\csv\kontomaler\\';
    //             $fil = $dir . $kontofil;
    //             $lines = file($fil, FILE_IGNORE_NEW_LINES);
    //             $kontomalliste = $model->hent_csv_kontomal($lines);
    //         }
    //     }
    // }
    use Joomla\CMS\Factory;

    $user = Factory::getUser(); // henter fra joomla bruker tabellen
    $name = $user->name;
    $username = $user->username;
    if ($username)
        echo '<h3>Klient: ' . $username . '</h3>';
    echo '<button onclick="klient()">Firmaoppsett</button>';
    echo '<button onclick="kontoplan()">Lag kontoplan</button>';
    $regnskapsarliste = $model->regnskapsarliste();
    $regnskapsar = $model->regnskapsar();
    if (!in_array($regnskapsar, $regnskapsarliste))
        $regnskapsarliste[] = $regnskapsar;
    // $model->he    $kontomalliste = $model->hent_poster('ktomal', 'Alle', 'Alle');
    $typeliste = [];
    $typeliste[] = "&lt;Velg kontotype&gt;";
    foreach ($kontomalliste as $kto)

        if (!in_array($kto->ktotype, $typeliste))
            $typeliste[] = $kto->ktotype;

    $i = 0;

    $typeliste[] = "&ltny ktotype&gt;";

    echo '<form id="myForm" name="myForm" class="f1" ><table><tr><td>Regnskapsår: <select>';

    $check_achk = $model->check_achk();

    foreach ($regnskapsarliste as $ar) {
        echo '<option value=' . $ar;
        if ($ar == $regnskapsar)
            echo 'selected';
        echo '>' . $ar . '</option>';
    };
    echo '</select>';

    $firma = $model->hent_firma();
    // $firma->kontomal = $retfile;
    $chk1 = 1;
    if (isset($_GET["funk"])) {
        $funk = $_GET["funk"];
        if ($funk == "Nye poster")
            $funk = "Nye";
    } else
        $funk = "Alle";
    if (isset($_GET["klasse"]))
        $klasse = $_GET["klasse"];
    else
        $klasse = "Alle";
    // $poster = $model->opprett_impkto($lines, 'ktomal');
    $kontomalliste = $model->hent_poster('ktomal',  $klasse, $funk);
    if ($kontomalliste) {
        $fields = implode(';', array_keys(get_object_vars($kontomalliste[0])));
        // $firstItem = array_shift($lines);
        // $forstitem = trim($firstItem);
        $words = explode(";", $fields);
        // if (count($words) > 5)
        //     $kontotyper = $model->kontotyper($kontomalliste, $typeliste);
    }
    echo 'Kontomal: ' . $firma->kontomal;;
    // echo '<button onclick="refresk_kontoreg()">Hente kontomal på nytt</button>';




    echo '<button onclick="ny_post()">Ny post</button></tr><tr>';

    ?>
    <td colspan="5">
        <input type="checkbox" id="xchk" <?php if ($check_achk == "1")  echo 'checked'; ?> onchange="achk()">
        <label for="funksjon">Velg en funksjon:</label>
        <select id="funksjon" onchange="funksjonsubmit()">
            <option value="Alle" <?php if ($funk == "Alle") echo 'selected'; ?>>Alle</option>
            <option value="Valgte" <?php if ($funk == "Valgte") echo 'selected'; ?>>Valgte</option>
            <option value="Nye poster" <?php if ($funk == "Nye poster") echo 'selected'; ?>>Nye poster</option>
            <option value="cc" <?php if ($funk == "cc") echo 'selected'; ?>>cc</option>
        </select>

        <label for="klasse">Filtrer klasse:</label>
        <select class="nykto" id="klasse" onchange="klassesubmit()">
            <option value="Alle" <?php if ($klasse == "Alle") echo 'selected'; ?>>Alle</option>
            <option value="Balanse" <?php if ($klasse == "Balanse") echo 'selected'; ?>>Balanse</option>
            <option value="Resultat" <?php if ($klasse == "Resultat") echo 'selected'; ?>>Resultat</option>
            <?php
            $typl = $typeliste;
            // unset($typl["&ltny ktotype&gt;"]);
            // unset($typl["&lt;Velg kontotype&gt;"]);

            $key = array_search('&lt;Velg kontotype&gt;', $typl);

            if ($key !== false) {
                unset($typl[$key]);
            }

            $key = array_search('&ltny ktotype&gt;', $typl);

            if ($key !== false) {
                unset($typl[$key]);
            }

            if ($typl)
                if (sizeof($typl) > 5) {
                    foreach ($typl as $type) {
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






    </table>
    </form>

    <?php










    echo '<form><table><tr><th>Chk   Kto</th><th>Navn</th><th>Ktotype</th><th>Konfig</th><th>Saldo</th></tr>';
    if ($kontomalliste)
        foreach ($kontomalliste as $kto) {
            echo '<tr>';

            echo '  <td><input type="checkbox" id="' . $kto->ktonr . 'chk"   onchange="endring(' . $kto->ktonr . ')"   ';
            if ($kto->chk == "1") echo 'checked ';
            echo  '">';
            echo  '<input type="text"   id="' . $kto->ktonr . 'kto" onchange="endring(' . $kto->ktonr . ')"   style="width:100px;text-align:right" value="' . $kto->ktonr . '"/></td>'
                . '<td><input type="text" id="' . $kto->ktonr . 'navn" onchange="endring(' . $kto->ktonr . ')"   value="' . $kto->ktonavn . '"</td>';
            echo '<td><input type="text" hidden  id="' . $kto->ktonr . 'ktoid" onchange="endring(' . $kto->ktonr . ')"   style="width:100px;text-align:right" value="' . $kto->ktonr . '"/>';

            echo '<select  hidden id="' . $kto->ktonr . 'br"  style="width:40px" onchange="endring(' . $kto->ktonr . ')"  >'
                . '<option value="R"';
            if ($kto->br == "R") echo 'selected';
            echo '>R</option> ';
            echo '<option value="B"';
            if ($kto->br == "B") echo 'selected';
            echo '>B</option>   </select> </td>';
            echo '<td><select  style="width: 150px;" id="' . $kto->ktonr . 'ktotype"  onchange="endring(' . $kto->ktonr . ')"  value="' . $kto->ktotype . '" > ';
            foreach ($typeliste as $type4) {
                echo '<option value="' .  $type4 . '"';
                if ($kto->ktotype == $type4) echo 'selected';
                echo '>' . $type4 . '</option>';
            }
            // echo $img;
            echo '</selected></td>';
            if ($kto->saldo) $bel = number_format($kto->saldo, 2, ',', '.');
            else $bel = '';
            echo    '</td><td><input type="text"  style="text-align:right;"     inputmode="decimal"    oninput="this.value = this.value.replace(/[^0-9,]/g, \'\').replace(/(,.*),/g, \'$1\')" id="'
                . $kto->ktonr . 'saldo" onchange="endring(' . $kto->ktonr . ')"   value="' .  $bel  . '">';
            echo    '</td><td><input type="text"  id="' . $kto->ktonr . 'config" onchange="endring(' . $kto->ktonr . ')"   value="' . $kto->config . '"> ';
            echo     '</td></tr>';
        }
    echo '</table></form>';







    ?>
</body>

</html>
<style>


</style>
<script>

</script>