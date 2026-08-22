<h1>
    <?php echo $this->msg; ?>
</h1>
<style>


</style>


<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
    const id_art = 1;
    const id_dato = 2;
    const id_debet = 3;
    const id_kredit = 4;
    const id_belop = 5;
    const id_tekst = 6;
    //test();


    function f_hent_siste_trans1(diff) {
        //     console.log("f_hent_siste_trans1 " + diff);
        jQuery.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "sistetrans"
            }),
            cache: false,
            success: function(tekst) {
                //     console.log(tekst);
                let obj4 = JSON.parse(tekst);
                // console.log(tekst);
                // console.log(obj4[0]);
                // console.log(obj4[0].debet);
                document.getElementById("2").value = obj4[0].Dato;
                //document.getElementById("3").value=obj4[0].debet;
                if (diff > 0) {
                    //   document.getElementById("4").value = obj4[0].kredit;
                    document.getElementById("5").value = diff;
                    document.getElementById("4").focus();
                } else {
                    //      document.getElementById("4").value = obj4[0].kredit;
                    document.getElementById("5").value = -diff;
                    document.getElementById("3").focus();

                }
                document.getElementById("6").value = obj4[0].tekst;
            }
        })
    }




    function toggleDropdown() {


        const vv = document.getElementById("dropdownList").value;
        console.log("toggleDropdown", vv);
        document.getElementById("dropdownList").value = "rrrr";
        //   document.getElementById("dropdownList").classList.toggle("show");
    }

    document.querySelectorAll('#dropdownList input[type=checkbox]').forEach(cb => {
        cb.addEventListener('change', updateSelected);
    });

    function updateSelected() {
        console.log("updateSelected");
        const selected = [];
        document.querySelectorAll('#dropdownList input[type=checkbox]:checked')
            .forEach(cb => selected.push(cb.value));

        document.getElementById("selectedItems").textContent =
            selected.join(", ");

        document.querySelector(".dropdown-button").textContent =
            selected.length ? selected.join(", ") : "Select items";
    }

    // Close dropdown when clicking outside
    // window.onclick = function(event) {
    //     console.log("Close dropdown");
    //     // if (!event.target.matches('.dropdown-button')) {
    //     //     document.querySelectorAll(".dropdown-content").forEach(dd => {
    //     //         dd.classList.remove("show");
    //     //     });
    //     // }
    // }
</script>

<?php

// Hard refresh:
// Ctrl+F5
// Ctrl+Shift+R

use Joomla\CMS\Factory;



$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

#include <time.h>
#include <locale.h>
#include <langinfo.h>



//$message = $this->params->get('custom_message', 'Hello, World!');
//$app->enqueueMessage($message);


/*
loadResult() : single value from one resourcebundle_get_error_code
loadRow() : Single record use index id   (returns an indexed array from a single record in the table:)
loadAssoc() : Single record  use fieldname      (returns an associated array from a single record in the table:)
loadObject() : php object (loadObject returns a PHP object from a single record in the table:)
loadColumn() : all records from a singel coloumn (returns an indexed array from a single column in the table:)
loadColumn($index)  : all records from multiple records (returns an indexed array from a single column in the table:)
loadRowList() : (returns an indexed array of indexed arrays from the table records returned by the query:)
loadAssocList()  :  ( returns an indexed array of associated arrays from the table records returned by the query:)
loadAssocList($key) :  (returns an associated array - indexed on 'key' - of associated arrays from the table records returned by the query:)
loadAssocList($key, $column) :  ( returns an associative array, indexed on 'key', of values from the column named 'column' returned by the query:)
loadObjectList()  :  (returns an indexed array of PHP objects from the table records returned by the query:)
loadObjectList($key) :  (returns an associated array - indexed on 'key' - of objects from the table records returned by the query:)
https://docs.joomla.org/Special:MyLanguage/Selecting_data_using_JDatabase
*/

//$wa->registerScript('name', 'registrering.js', []);

$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/registrering.css'
);

$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/registrering.js',
    [],
    ['defer' => true]
);




if (isset($_GET["var1"]))
    $var1 = $_GET["var1"];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
}
if (isset($_GET['my_json'])) {
    echo $_GET['my_json'];/*
$my_json = $_GET['my_json'];
$my_json = json_decode($my_json);*/
}
//echo $my_jso . Navn;

/**
 * @package     Joomla.Administrator
 * @subpackage  com_helloworld
 *
 * @copyright   Copyright (C) 2005 - 2019 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */


include 'fc.php';
// function formatcurrency($floatcurr, $curr = 'USD')
// {
//     return $floatcurr;
// }
// 
?>

<?php

$items = [];

// if (isset($_GET['items'])) {
//     $items = $_GET['items'];
// }


$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

$model = $this->getModel('registrering');
if ($name)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';
// Fetch the record
$firma = $model->firma();
if ($firma->regnskapsar == 'Alle') {
    $firma->regnskapsar = date("Y");
    $model->oppdater_regnskapsar($firma->regnskapsar);
}
$konfig = $firma->konfig;
$konfigobj = json_decode($konfig);
if (property_exists($konfigobj, 'reg')) {
    $regobj = $konfigobj->reg;
} else {
    $regobj = new stdClass();
    $regobj->sjekkhist = 'ddd';
    $konfigobj->reg = $regobj;
    $firma->konfig = json_encode($konfigobj);
    $model->oppdater_firmakonfig($konfigobj);   // oppdater konfig i firma
}




// if (isset($_GET['items'])) {
//     $items = $_GET['items'];
// }


$sistepost = $model->sistepost();
$regnskapsarliste = $model->regnskapsarliste();
$kontoer = $model->kontoer();
$kontoer = json_decode(json_encode($model->kontoer()), true);
$regnskapsarliste = json_decode(json_encode($model->regnskapsarliste()), true);

$regnskapsar = $firma->regnskapsar;
$oppstartvar = $model->startvariable($regnskapsar);
$bilag = $oppstartvar['bilagnr'];
$buntnr = $oppstartvar['buntnr'];
$ref = $oppstartvar['ref'];
$transer = $model->transer($regnskapsar);
$histsjekk=false;

$konfig = json_decode($firma->konfig);

$nr1 = 1;

if (isset($_GET["regnskapsar"])) {
    $regnskapsar = $_GET["regnskapsar"];
    $model->oppdater_regnskapsar($regnskapsar);
}

$modus = 'standard';
if (isset($_GET['modus'])) {
    $modus = $_GET['modus'];
};

if (isset($_GET['valgt_ar'])) {
    $valgt = $_GET['valgt_ar'];
    $model->oppdater_regnskapsar($valgt);
} else if (isset($regnskapsar)) {
    $valgt = $regnskapsar;
};




?>



<!--div class="container mt-5"-->
<form id="myForm1" action="" method="GET" style=" margin-left: 20px;">
    <!-- <input type="hidden" name="var1" id="var1">
    <input type="text" name="search"> -->
    Regnskapsår:
    <?php
    // $query = 'select  * from #__regn_trans;';
    // $db->setQuery((string) $query);
    // $mes3 = $db->loadObject();

    if (!$transer) {

        //  echo 'resp: '.$res.'<br>';
    ?>
        valg <select id="valg_ar" Name="valg_ar" onchange="endre_ar()">

            <?php

            foreach ($regnskapsarliste as $regnskapsar1) {

                echo $regnskapsar1 . '<br>';
                if ($regnskapsar1 == $regnskapsar)
                    echo '<option value=' . $regnskapsar1 . ' selected>' . $regnskapsar1 . '</option>';
                else
                    echo '<option value=' . $regnskapsar1 . '>' . $regnskapsar1 . '</option>';
            }


            ?>
        </select>
    <?php

    } else
        echo $regnskapsar;

    if (isset($_GET['items'])) {
        $items = $_GET['items'];
        $regobj = new stdClass();
    } else {
        $regobj =  $konfigobj->reg;

        foreach ($regobj as $property => $value) {
            if ($value != '')
                $items[] = $property;
            //   echo $property . " = " . $value . "<br>";
        }
    };
    $nr = count($items);
    ?>
    <div class="dropdown" style="width: 400px;">
        <button type="button" onclick="toggleDropdown10(<?php echo $nr; ?>)">
            <?php

            if (in_array("sjekkhist", $items)) {
                echo "HistSjekk ";
                $histsjekk=true;
                $regobj->sjekkhist = 'aktiv';
            } else{
                $regobj->sjekkhist = '';
                $histsjekk=false;
            }

            if (in_array("valuta", $items)) {
                echo "Valuta ";

                $regobj->valuta = 'aktiv';
            } else
                $regobj->valuta = '';

            if (in_array("avgift", $items)) {
                echo "Avgifter ";

                $regobj->avgift = 'aktiv';
            } else
                $regobj->avgift = '';


            if (in_array("prosj", $items)) {
                echo "Prosjekt ";

                $regobj->prosj = 'aktiv';
            } else
                $regobj->prosj = '';


            if (in_array("avd", $items)) {
                echo "Avd ";

                $regobj->avd = 'aktiv';
            } else
                $regobj->avd = '';


            if (in_array("red", $items)) {
                echo "Rediger ";

                $regobj->red = 'aktiv';
            } else
                $regobj->red = '';


            // Oppdatere firmaregisteret


            $konfigobj->reg = $regobj;
            $firma->konfig = json_encode($konfigobj);
            $model->oppdater_firmakonfig($konfigobj); // oppdater konfig i firma














            // echo 'Velg funksjoner';
            ?>
        </button>

        <div id="checkboxes" class="dropdown-content">
            <label>
                <input type="checkbox" name="items[]" id="a1" value="sjekkhist"
                    <?php if (in_array("sjekkhist", $items)) echo 'checked'; ?>>
                Sjekke postering i historikk
            </label>

            <label>
                <input type="checkbox" name="items[]" id="a2" value="valuta"
                    <?php if (in_array("valuta", $items)) echo 'checked'; ?>>

                Valutakonvertering
            </label>

            <label>
                <input type="checkbox" name="items[]" id="a3" value="avgift"
                    <?php if (in_array("avgift", $items)) echo 'checked'; ?>>
                Avgiftsoppgjør
            </label>
            <label>
                <input type="checkbox" name="items[]" id="a4" value="avd"
                    <?php if (in_array("avd", $items)) echo 'checked'; ?>>
                Avdeling, Konsern
            </label>

            <label>
                <input type="checkbox" name="items[]" id="a5" value="prosj"
                    <?php if (in_array("prosj", $items)) echo 'checked'; ?>>
                Prosjekt, Kostnadsbærer, Ressurs, Aktivitet
            </label>
            <label>
                <input type="checkbox" name="items[]" id="a6" value="red"
                    <?php if (in_array("red", $items)) echo 'checked'; ?>>
                Redigere, endre verdier (loggføres)
            </label>
        </div>
    </div>





    <?php
    //  $regnskapar =  $_COOKIE['regnskapsar'];

    ?>
    </div-->

    <?php


    $mes = $kontoer;
    if (is_null($mes))
        echo 'finnes ikke<br>';
    else {
    }
    echo '  Buntnr: ' . $buntnr; // . '<br></form>';
    echo ' <input type="button" style=" width:100px;" value="Oppdater" onclick="oppdater_hist()" /></form><br>';


    //echo $date();

    if (isset($_GET['Send'])) { //check if form was submitted
        $input = $_GET['1']; //get input text
        echo "Success! You entered: " . $input . '<br>';
    }
    //echo 'modus: '.$modus.'<br>';
    //$link=databaseconnect();
    // $query = 'SELECT * FROM  #__regn_trans order by ref ';
    // $db->setQuery((string) $query);
    // $messages = $db->loadObjectList();

    //echo 'ref: '.$ref.' bilagsnr  '.$bilag.'<br>';
    $messages = $transer;
    $height = 500;
    // if (isset($_GET["valuta"]))
    //     echo 'get:' . ($_GET["valuta"] == "NOK") . '<br>';
    ?>
    <form id="myForm" action="" method="GET" name="reg">
        <!-- <div class="outer-wrappperr"> -->
        <div class="table-wrapper" id="tableWrapper">
            <table class="content-table">

                <thead>
                    <tr>
                        <th scope="col" width="10" height="48">
                            Nr
                        </th>
                        <th scope="col" width="20" height="48">
                            Ref
                        </th>
                        <th scope="col" width="50" height="48" class="text-center">
                            Bilagnr
                        </th>
                        <th scope="col" width="70">
                            Skannet
                        </th>
                        <th scope="col" width="10" height="48" class="text-center">
                            Art
                        </th>
                        <th scope="col" width="100" height="48" class="text-center">
                            Dato
                        </th>
                        <th scope="col" width="50">
                            Debet
                        </th>
                        <th scope="col" width="50">
                            Kredit
                        </th>
                        <?php
                        if ($modus == 'valuta')
                            echo ' <th class="text-center" scope="col" width="200">
                            Valuta
                        </th>';
                        ?>
                        <th class="text-center" scope="col" width="50">
                            Beløp
                        </th>
                        <th scope="col" width="200">
                            Tekst
                        </th>
                        <th scope="col" width="200">
                            Kontoinfo
                        </th>

                        <th scope="col">&nbsp;</th>
                    </tr>
                    </thread>
                <tbody></tbody>
                <?php
                $debetsum = 0;
                $kreditsum = 0;
                $buntsum = 0;
                $nr = 0;

                /* Her behandles hver post i transaksjopnsregisteret,kalt $message */

                if ($messages) {
                    foreach ($messages as $message) {
                        // $sistepost = $model->sistepost();
                        // $nr++;
                        // if ($nr == 30)
                        // break;

                        // echo $message->belop.'<br>';
                        $buntsum = $buntsum + $message->belop;
                        if ($message->debet > 0)
                            $debetsum = $debetsum + $message->belop;
                        if ($message->kredit > 0)
                            $kreditsum = $kreditsum + $message->belop;
                        $message->Dato = date("d.m.Y", strtotime($message->Dato));
                        // echo 'dato2: ' . $message->Dato . '<br>';
                        $k = strpos($message->kontoinfo, ' ');
                        $debet = "2" . $message->Ref;
                        echo '<tr>'
                            . '<td style="text-align:right;width:20px;  padding-right: 10px;">' . $nr1++ . "</td>"
                            . '<td style="text-align:right; width:50px; id=$message->Ref" onclick="f_ref(' . $message->Ref . ')">' . $message->Ref . "</td>"
                            . '<td style="text-align:right;"> ' . $message->bilag . "</td>"
                            . '<td style="text-align:right;width:10px;"> ' . $message->Skannet . "</td>"
                            . '<td style="text-align:right;"> <input type="text" id="bilagsart' . $message->Ref . '" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" style=" width:30px; border-width:0px; direction: rtl;" value="' . $message->Bilagsart . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" id="dato' . $message->Ref . '" onchange="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" style=" width:115px; border-width:0px; direction: rtl;" value="' . $message->Dato . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" id="debet' . $message->Ref . '" onchange="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" style=" width:50px; border-width:0px; direction: rtl;" value="' . $message->debet . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" id="kredit' . $message->Ref . '" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" style=" width:50px; border-width:0px; direction: rtl;" value="' . $message->kredit . '"></td>';

                        if ($modus == 'valuta') {
                            if ($message->currency_amount == 0)
                                echo '<td></td>';
                            else
                                echo '<td width="200" ; style="text-align:right; "> ' . number_format($message->currency_amount, 2, ',', '.') . ' ' . $message->currency . "</td>";
                        };
                        // echo '<td width="100" ; style="text-align:right; "> ' . formatcurrency($message->currency_amount,"INR").' '.$message->currency. "</td>";

                        echo '<td><input type="text" id="belop' . $message->Ref . '" value="' . formatcurrency($message->belop, "NOK")  . '" style="width:100px; text-align:right;"></td>';
                        echo '<td><input type="text" id="tekst' . $message->Ref . '" value="' . $message->tekst . '" style="width:200px;"></td>';
                        echo '<td><input type="text" id="kontoinfo' . $message->Ref . '" value="' . $message->kontoinfo . '" style="width:200px;"></td>';

                        //     // . '<td> <input type="text" id="belop' . $message->Ref . '" style=" width:100px; border-width:0px; align:right" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . formatcurrency($message->belop, " NOK") . '"></td>'
                        //     // . '<td  > <input type="text" id="belop' . $message->Ref . '" style=" width:100px; border-width:0px; align:right" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . formatcurrency($message->belop, "NOK") . '"></td>'
                        //     '<td> <input type="text" id="belop' . $message->Ref . '" style=" width:120px; text-align:right; border-width:0px; " onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . formatcurrency($message->belop, " NOK") . '"></td>'
                        //     . '<td  > <input type="text" id="tekst' . $message->Ref . '" style="padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . $message->tekst . '"></td>';
                        echo  '<td> <input type="button" style="display:none;" id="button' . $message->Ref . '" onclick="btn1(' . $message->Ref . ')" value="X"></button></td>';
                        //         // . '<td> <input type="text" id="kontoinfo' . $message->Ref . '" style="width:100px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . substr($message->kontoinfo, 0, $k) . '"></td>'
                        //      '<td> <input type="text" id="kontoinfo' . $message->Ref . '" style="width:100px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . $message->kontoinfo . '"></td>'
                        //         // . '<td> <input type="text" id="reskontro' . $message->Ref . '" style="width:500px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" value="' . $message->reskontro . '"></td>'
                        echo   "</tr>";
                    }
                }

                // border: 1px solid black;

                ?>




                </tr>
                </tbody>
            </table>
        </div>
        <!-- </div> -->
    </form>
    <br>
    <form  id="myf" method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <!--table style=" margin-left: 20px;"  -->

        <table style=" margin-left: 5px;" id="e" border="0" cellspacing="1" cellpadding="1">
            <td align="right" style="text-align:right;width:10px; border-width:0px;  padding-right: 10px;">
                <?php echo $nr1 ?>
            </td>
            <td align="right"><input type="hidden" style=" width:150px;  border-width:0px; align:left" id="ref"
                    value=" <?php echo ($ref + 1) ?>"></td>

            <td align="right" style="text-align:right;width:20px; border-width:0px;  padding-right: 10px;">
                <?php echo ($ref + 1) ?>
            </td>
            <td style="text-align:right;width:45px; border-width:0px;">
                <?php echo ' ' . ($bilag + 1) ?>
            </td>
            <td align="right" style="padding-right: 10px; width:63px;">

            </td>
            <!--td><input type="text" id=1 style=" width:30px;" onkeydown="fart()"   > </td-->

            <td><input class="fff" type="text" id=1 style=" width:30px;" onkeydown="list_art(1)" onclick="list_art(2)">
            </td>
            <!--td><input type="text" id=1 style=" width:30px;" onkeydown="finn_kto()"   > </td-->
            <td><input class="fff" type="text" placeholder="DD.MM.YYYY" name="Dato" id=2 style="width:115px;"
                    onkeydown="datokonv4(<?php echo $regnskapsar ?>)" onclick="datokonv4(<?php echo $regnskapsar ?>)"> </td>

            <td><input class="fff" type="text" id=3 name="debet" style=" width:50px;" onclick="finn_kto(0)"
                    onkeydown="finn_kto(1)" onchange="finn_kto(2)">
            </td>

            <!-- <td><input type="text" id=3 name="debet" style=" width:50px;" onmousedown="finn_kto(0)"
                    onkeydown="finn_kto(1)" onchange="finn_kto(2)">
            </td>             -->
            <td><input class="fff" type="text" id=4 style=" width:50px;" class="no-outline" onkeydown="finn_kkto(1)"
                    onclick="finn_kkto(0)" onchange="finn_kkto(2)"> </td>
            <?php if ($modus == 'valuta') {
            ?>
                <td><input type="text" id="val" disabled class="no-outline" style=" width:150px;"
                        onkeydown="belop(<?php echo $modus ?>)">
                </td>
            <?php
            } else {
                echo ' <input type="hidden" id="val" class="no-outline" style=" width:100px;">';
            }
            ?>
            <td><input class="fff" type=" text" id=5 class="no-outline" style=" width:100px;"
                    onkeydown="belop('<?php echo $modus ?>')">
            </td>
            <td><input class="fff" type="text" id=6 style=" width:200px;"
                    onkeydown="UpdateRecord(<?php echo ++$ref ?>,<?php echo ++$bilag ?>,<?php echo $buntnr ?>,<?php echo '\'' . $modus . '\'' ?>,'test')">
            </td>
            <td><input type="hidden" id="buntnr" name="buntnr" value="<?php echo $buntnr ?>" /></td>

            <td><button type="button" value="Slett post" onclick="slett()" id="btn_slett">X</button> </td>
            </tr>
            <tr>
                <td colspan="9" align="middle">
                    <!--          
                    <input type="button" onclick="PrintDiv()" value="Utskrift"
                        style=" width:100px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="button" value="Endre" onclick="finn_kto(0)"
                        style=" width:100px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
                    <?php if ($modus == 'valuta') {
                    ?>

                        <input type="button" name="valuta" value="DKK" style=" width:100px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <?php } ?>
                    <!--input type="button" style=" width:100px;" value="Oppdater" onclick="oppdater_hist()" /-->


                </td>

                </td>



        </table>
    </form>
    <form>
        <table style=" margin-left: 20px;">
            <tr height="20px"></tr>
            <tr>
                <td width="100" align="right">Buntsum:</td>
                <td align="left">
                    <?php echo number_format($buntsum, 2, ',', '.'); ?>
                </td>
                <td width="100" align="right">Debet sum:</td>
                <td align="left">
                    <?php echo number_format($debetsum, 2, ',', '.'); ?>
                </td>
                <td width="100" align="right">Kredit sum:</td>
                <td align="left">
                    <?php echo number_format($kreditsum, 2, ',', '.'); ?>
                </td>
                <td width="100" align="right">Diff: sum:</td>
                <td align="left">
                    <?php echo number_format($debetsum - $kreditsum, 2, ',', '.'); ?>
                </td>
            </tr>
            <tr>
                <td>.</td>
                </td>
            </tr>
        </table>
    </form>

    <table class="table1" cellspacing="0" style=" margin-left: 20px;" cellpadding="0" border="3">
        <tr>
            <td style="vertical-align:top" colspan="5">
                <div id="db" class="divst"></div>
            </td>
            <td style="vertical-align:top" colspan="5">
                <div id="kr" class="divst"></div>
            </td>
        </tr>
    </table>
    <?php
    //echo "<script> list_art(); </script>";

    //echo ' <div id="divToPrint" style="display:none;"> ' . $msg . '</div>';
    ?>

    <script>
        const sistepost = <?php echo $sistepost; ?>;
    </script>;

    <?php



    function datokonv($inn)
    {
        $ut = substr($inn, 8, 2) . "." . substr($inn, 5, 2) . "." . substr($inn, 0, 4);
        return $ut;
        // document.getElementById("debet").focus();
    }

    //function currency($from,$to,$belop){

    function currency($from, $to)
    {

        //  echo 'from '.$from.'<br>';
        // https://www.exchangerate-api.com/   -  for å få Free Key
        $key = '0e47c9534f62f4c54b2ef46b';
        $from_currency = $from;
        //$my_var = file_get_contents('https://v6.exchangerate-api.com/v6/'.$key.'/latest/'.$from_currency.');
        //$url='https://v6.exchangerate-api.com/v6/'.$key.'/latest/'.$from_currency;
        //echo $url.'<br>';
        $file = 'https://v6.exchangerate-api.com/v6/' . $key . '/latest/' . $from;
        //echo 'file: '.$file.'<br>';
        $my_var = file_get_contents($file);
        //$my_var = file_get_contents('https://v6.exchangerate-api.com/v6/0e47c9534f62f4c54b2ef46b/latest/DKK');
        //echo $my_var;


        $gg = json_decode($my_var);
        //echo '<br><bt>'.$gg;
        $tt = $gg->conversion_rates;
        $hh = $tt->NOK;
        //echo '<br><br>'.$hh;;

        /*
$gg=json_decode($belop);
//echo '<br><bt>'.$gg;
$tt=$gg->conversion_rates;
$hh=$tt->NOK;
echo '<br><br>'.$hh;;
*/
        //return $hh*$belop;
        return $hh;
    }


    function FManed($now1)
    {
        $month = date("m", strtotime($now1));
        switch ($month) {
            case 1:
                $manded = 'Januar';
                break;
            case 2:
                $manded = 'Februar';
                break;
            case 3:
                $manded = 'Mars';
                break;
            case 4:
                $manded = 'April';
                break;
            case 5:
                $manded = 'Mai';
                break;
            case 6:
                $manded = 'Juni';
                break;
            case 7:
                $manded = 'Juli';
                break;
            case 8:
                $manded = 'August';
                break;
            case 9:
                $manded = 'September';
                break;
            case 10:
                $manded = 'Oktober';
                break;
            case 11:
                $manded = 'November';
                break;
            case 12:
                $manded = 'Desember';
                break;
        };
    }

    ?>

    <script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script type="text/javascript">
        var slettknapp_id = 0;
        //     list_art1(0);

        //var WshShell = new ActiveXObject("WScript.Shell");
        //var value = WshShell.RegRead("HKEY_CURRENT_USER\\SOFTWARE\\Skule Sormo\\regnIV\\regnskapsar");
        //alert("regnskapsar " + value);
        //alert(1);
        list_art1(1);
        // alert(2);
        document.getElementById(1).focus();
        //  alert(3);
        //console.log("start list_art");

        //f_hent_siste_trans();
        //  document.getElementById("p1").innerHTML = "New text!";

        //    const element = document.getElementById("jsonobj");
        //  element.innerHTML = "The New JavaScript Heading";


        async function list_art1(i) {
            // var art = document.getElementById(1).value;
            // var ref = document.getElementById("ref").value;
            // console.log('list_art1 art: |' + art + '| ref: |' + ref + '|');

            // console.log('kr: ');
            //      console.log(document.getElementById("kr").innerHTML); //.substring(0,15);
            await jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.f_listart",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "listart",
                }),
                cache: false,
                success: function(tekst) {
                    //       console.log(tekst);
                    //     let obj1='';
                    // // console.log(tekst);                    
                    obj2 = JSON.parse(tekst);
                    console.log('obj2: ', obj2);
                    // console.log(obj2[1].id);
                    // //   console.log('obj2: ', obj2);
                    // // console.log(objlist);
                    let gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
                    //      onkeydown = "hent_kto(id)"
                    //     objlist.forEach((item, obj1) => {
                    //      console.log('item',obj2.debet);

                    for (let i = 0; i < obj2.length; i++) {
                        //         for (let i = 1; i < 5; i++) {
                        // console.log(i,obj2[i].id,obj2[i].beskrivelse);
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                            i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[i].id +
                            ')">' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                            i + 'kk" value="' + obj2[i].beskrivelse + '" onclick="hent_art(' + obj2[i].id + ')" ></td></tr>';
                        if (obj2.length == 1) {
                            hent_kto1(obj2[0].id, 3);

                            /*       gg = gg +
                                       '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                       obj2[0].id + '</td></td>' +
                                       '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                       obj2[0].id + '</td></td>' +
                                       '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                       '<td >' + obj2[0].id + '</td></td>';*/
                        }
                        //  }
                    }
                    gg = gg + '</table>';
                    /*          // document.getElementById("333").innerHTML = gg;*/
                    document.getElementById("db").innerHTML = gg;
                    document.getElementById("kr").innerHTML = '';


                }
            })
        }


        // function hent_art(id) {
        //     // console.log('hent_art id: ', id);
        //     document.getElementById(1).value = id;
        //     document.getElementById(1).focus();
        //     list_art1(0);
        // }

        const wrapper = document.getElementById('tableWrapper');
        wrapper.scrollTop = wrapper.scrollHeight; // jump to the bottom

        function toggleDropdown1() {
            console.log("toggleDropdown");
            document.getElementById("dropdownList").classList.toggle("show");
        }


        document.querySelectorAll('#dropdownList input[type=checkbox]').forEach(cb => {
            cb.addEventListener('change', updateSelected);
        });

        function updateSelected() {
            const selected = [];
            document.querySelectorAll('#dropdownList input[type=checkbox]:checked')
                .forEach(cb => selected.push(cb.value));

            document.getElementById("selectedItems").textContent =
                selected.join(", ");

            document.querySelector(".dropdown-button").textContent =
                selected.length ? selected.join(", ") : "Select items";
        }

        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.dropdown-button')) {
                document.querySelectorAll(".dropdown-content").forEach(dd => {
                    dd.classList.remove("show");
                });
            }
        }



        function toggleDropdown2() {
            const menu = document.getElementById("myDropdown");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }

        // Close when clicking outside
        window.onclick = function(event) {
            if (!event.target.closest(".dropdown")) {
                document.getElementById("myDropdown").style.display = "none";
            }
        };


        function toggleDropdown10A(a) {
            const form = document.getElementById('myf');
            form.action = '/index.php/bilagsregistrering?view=Registrering&var1=none';
            form.method = 'GET'; // or 'GET'
            alert(form.action);
            form.submit();
            //     console.log("toggleDropdown10",a);
            //     // document.getElementById("var1").value = a;
            //     const form = document.getElementById("myForm1");
            //     // document.getElementById("myForm1").submit();
            //     const url = new URL(window.location.href);
            //     url.searchParams.set("var1", "none");
            //     form.action = url.pathname + url.search;
            //     console.log("Ret: ", url.pathname + url.search);
            // //  form.submit();

        }

        function toggleDropdown10(a) {
            const dropdown = document.getElementById("checkboxes");
            const a1 = document.getElementById("a1").checked;
            const a2 = document.getElementById("a2").checked;
            const a3 = document.getElementById("a3").checked;
            const a4 = document.getElementById("a4").checked;
            const a5 = document.getElementById("a5").checked;
            const a6 = document.getElementById("a6").checked;
            console.log("toggleDropdown10", a1, a2, a3, a4, a5, a6);
            dropdown.style.display =
                dropdown.style.display === "block" ? "none" : "block";
            console.log(dropdown.style.display);
            const form = document.getElementById("myForm1");

            if (dropdown.style.display === "none") {
                let a = a1 || a2 || a3 || a4 || a5 || a6;
                console.log("res:", a);
                if (a == false) {
                    console.log("submittet");

                    const url = new URL(window.location.href);
                    url.searchParams.set("var1", "none");
                    form.action = url.pathname + url.search;
                    console.log("Ret: ", url.pathname + url.search);
                }
                form.submit();
            }
        }
    </script>

    <!-- <script>
        const sistepost = <?php echo $sistepost; ?>;
    </script>; -->