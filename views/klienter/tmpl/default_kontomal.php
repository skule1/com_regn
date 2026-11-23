<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>


<body>
    <h3>
        Kontomal
    </h3>

    <?php

    use Joomla\CMS\Factory;

    $model = $this->getModel('klienter');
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
    $kontomalliste = $model->kontomal();


    // $model = $this->getModel('klienter');
    // $input = Factory::getApplication()->input;
    // $datafelts = $model->datafelt("qo7sn_regn_ktomal");

    if (isset($_GET["felt"])) {
        $felt = $_GET["felt"];
        $kontomalliste = $model->kontomal();
        kontomalliste($kontomalliste, $model);   // $model overføres til funksjonen kontomalliste
    }

    if (isset($_GET["mode"])) {
        $mode = $_GET["mode"];
        if ($mode == "rediger") {
            // $kontomalliste = $model->kontomal();
            kontomalliste($kontomalliste, $model);
        } else
            opprett($model);
    }




    function opprett($model)
    {
        $firma = $model->hent_firma();
        if (isset($_GET["file"])) {
            $kontofil = $_GET["file"];
            $firma->kontomal = $kontofil;
        } else
            $kontofil =  $firma->kontomal;
        //     return;

        $model->oppdater_firma($firma);
        $dir = 'C:\csv\kontomaler\\';
        $fil = $dir . $kontofil;
        $lines = file($fil, FILE_IGNORE_NEW_LINES);
        // echo '<form> <table>';
        $array = explode(';', $lines[0]); // feltbeskirvelse på kontomalen
        // foreach ($array as $item)
        //     echo '<tr><td>' . $item . '</td></tr>';
        // echo '</table>'; 
        $model->empty_ktomal();
        $fields = $model->tablefields("qo7sn_regn_ktomal");
        $standardfelt = [];
        $standardfelt[] = '&lt;Velg felt&gt;';
        for ($i = 0; $i < sizeof($fields); $i++)
            $standardfelt[] = $fields[$i];
        // echo '<form> <table>';
        // foreach ($array as $item)
        //     echo '<tr><td>' . $item . '</td></tr>';
        // echo '</table>';
        echo 'Kontomal: ' . $kontofil . '<br>';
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

        // function felt(){

        if (isset($_GET["felt"])) {
            $jsonfelt = $_GET["felt"];
            $felt = json_decode($jsonfelt);
            // $f=[];
            // for ($i = 0;$i<sizeof($felt);$i++)
            //     $f->$felt->
            $kontomalliste = $model->hent_csv_kontomal($lines, $jsonfelt);
            kontomalliste($kontomalliste, $model);
        } else
            return;
    }

    function kontomalliste($kontomalliste, $model)
    {
        // $kontomalliste = $model->hent_csv_kontomal($lines, $felt);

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

        $feltliste = [];

        $fields1 = $model->tablefields("qo7sn_regn_ktomal");
        foreach ($fields1 as $field) {
            $feltliste[] = $field;
        }


        for ($i = 8; $i < sizeof($fields1); $i++) {
            $feltliste1[$i] = [];
            foreach ($kontomalliste as $kto)
                if (!in_array($kto->{$fields1[$i]},  $feltliste1[$i]))
                    $feltliste1[$i][] = $kto->{$fields1[$i]};
        }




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
        if (isset($_GET["funksjon"])) {
            $funk = $_GET["funksjon"];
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
            <select class="nykto" id="klasse" onchange="funksjonsubmit()">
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

        $felt = $model->datafelt("qo7sn_regn_ktomal");
        // $arr = get_object_vars($kontomalliste[0]);
        echo '<form><table><tr><th>Chk   Kto</th><th>Navn</th><th>Ktotype</th>';
        for ($i = 8; $i < sizeof($felt); $i++)
            echo '<th>' . $felt[$i] . '</th>';
        echo '<th>Saldo</th><th>Konfig</th></tr>';
        if ($kontomalliste)
            foreach ($kontomalliste as $kto) {
                echo '<tr>';

                echo '  <td><input type="checkbox" id="' . $kto->ktonr . 'chk"   onchange="endring(' . $kto->ktonr . ')"   ';
                if ($kto->chk == "1") echo 'checked ';
                echo  '"></td>';
                echo  '<td><input type="text"   id="' . $kto->ktonr . 'kto" onchange="endring(' . $kto->ktonr . ')"   style="width:100px;text-align:right" value="' . $kto->ktonr . '"/></td>'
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

                $value = array_values(get_object_vars($kto));
                for ($i = 8; $i < sizeof($value); $i++) {
                    if (sizeof($feltliste1[$i]) > 30) {
                        echo '<td><input type="text"  id="' . $kto->ktonr . $fields1[$i] . '" onchange="endring(' . $kto->ktonr . ')"   value="' . $kto->{$fields1[$i]} . '"> ';
                    } else {

                        echo '<td><select  style="width: 150px;">';// id="' . $kto->ktonr . $kto->{$feltliste[$i]} . '"  style="width:40px" onchange="endring(' . $kto->ktonr . ')"  >';
                        foreach ($feltliste1[$i] as $item) {
                            echo '<option value="' . $item . '"';
                            if ($item == $kto->{$feltliste[$i]})
                                echo 'selected';
                            echo '>' . $item . '</option>';
                        }
                        echo '</select></td>';
                    }
                }
                // echo '<td>' . $value[$i] . '</td>';
                // for ($i = 8; $i < sizeof($felt); $i++) {
                //     $value = $kto->{$felt[$i]->Field};
                //     echo '<td><input type="text"  id="' . $kto->ktonr . $felt[$i]->Field . '" onchange="endring(' . $kto->ktonr . ')"   value="' . $value . '"> ';
                // }
                if ($kto->saldo) $bel = number_format($kto->saldo, 2, ',', '.');
                else $bel = '';
                echo    '</td><td><input type="text"  style="text-align:right;"     inputmode="decimal"   id="' . $kto->ktonr . 'saldo"  oninput="this.value = this.value.replace(/[^0-9,]/g, \'\').replace(/(,.*),/g, \'$1\')" id="'
                    . $kto->ktonr . 'saldo" onchange="endring(' . $kto->ktonr . ')"   value="' .  $bel  . '">';

                echo    '</td><td><input type="text"  id="' . $kto->ktonr . 'config" onchange="endring(' . $kto->ktonr . ')"   value="' . $kto->config . '"> ';
                echo     '</td>';



                echo '</tr>';
            }
        echo '</table></form>';
    }



    ?>
</body>

</html>
<style>


</style>
<script>

</script>