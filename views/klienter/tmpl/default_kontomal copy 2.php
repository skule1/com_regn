<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>


    <?php

    $model = $this->getModel('klienter');

    if (isset($_GET["mode"])) {
        $mode = $_GET["mode"];
        if ($mode == "rediger")
            $kontomalliste = $model->kontomal();
        else {
            if (isset($_GET["file"]))
                $kontofil = $_GET["file"];
            $dir = 'C:\csv\kontomaler\\';
            $fil = $dir . $kontofil;
            $lines = file($fil, FILE_IGNORE_NEW_LINES);
            $kontomalliste = $model->hent_csv_kontomal($lines);

            if (($kontofil == "#Velg%20mal#") || ($kontofil == "")) {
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

    $regnskapsarliste = $model->regnskapsarliste();
    $regnskapsar = $model->regnskapsar();
    if (!in_array($regnskapsar, $regnskapsarliste))
        $regnskapsarliste[] = $regnskapsar;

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
    $firma["kontomal"];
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
    echo 'Kontomal: ' . $firma["kontomal"];;
    // echo '<button onclick="refresk_kontoreg()">Hente kontomal på nytt</button>';

?>
<button onclick="window.location.href='index.php?option=com_regn&view=klienter&layout=kontoplan'">Hente kontomal44 på nytt</button>
<?php

    echo '<button onclick="lag_kontoreg()">Lag kontoplan</button>';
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

            echo '  <td><input type="checkbox" id="' . $kto->ktoid . 'chk"   onchange="endring(' . $kto->ktoid . ')"   ';
            if ($kto->chk == "1") echo 'checked ';
            echo  '">';
            echo  '<input type="text"   id="' . $kto->ktoid . 'kto" onchange="endring(' . $kto->ktoid . ')"   style="width:100px;text-align:right" value="' . $kto->kto . '"/></td>'
                . '<td><input type="text" id="' . $kto->ktoid . 'navn" onchange="endring(' . $kto->ktoid . ')"   value="' . $kto->navn . '"</td>';
            echo '<td><input type="text" hidden  id="' . $kto->ktoid . 'ktoid" onchange="endring(' . $kto->ktoid . ')"   style="width:100px;text-align:right" value="' . $kto->ktoid . '"/>';

            echo '<select  hidden id="' . $kto->ktoid . 'br"  style="width:40px" onchange="endring(' . $kto->ktoid . ')"  >'
                . '<option value="R"';
            if ($kto->br == "R") echo 'selected';
            echo '>R</option> ';
            echo '<option value="B"';
            if ($kto->br == "B") echo 'selected';
            echo '>B</option>   </select> </td>';
            echo '<td><select  style="width: 150px;" id="' . $kto->ktoid . 'ktotype"  onchange="endring(' . $kto->ktoid . ')"  value="' . $kto->ktotype . '" > ';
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
                . $kto->ktoid . 'saldo" onchange="endring(' . $kto->ktoid . ')"   value="' .  $bel  . '">';
            echo    '</td><td><input type="text"  id="' . $kto->ktoid . 'config" onchange="endring(' . $kto->ktoid . ')"   value="' . $kto->config . '"> ';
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