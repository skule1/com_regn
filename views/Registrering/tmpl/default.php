<h1>
    <?php echo $this->msg; ?>
</h1>


<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
    const id_art = 1;
    const id_dato = 2;
    const id_debet = 3;
    const id_kredit = 4;
    const id_belop = 5;
    const id_tekst = 6;
    //test();




    function enable_text(v) {
        console.log("enable_text");
        document.querySelectorAll('input[type="text"][id^="kto"]:disabled')
            .forEach(input => {
                if (v == 1)
                    input.disabled = false;
                else
                    input.disabled = true;
            });

    }
</script>
<div id="popup"> </div>

<div id="popup2" class="modal">
    <div class="modal-box">
        <h3>Choose an action</h3>
        <p>The request finished. Please approve or reject.</p>

        <div class="buttons">
            <button class="approve" onclick="handlePopupAction('approve')">Approve</button>
            <button class="reject" onclick="handlePopupAction('reject')">Reject</button>
        </div>
    </div>
</div>





<!-- <button onclick="openPopup()">Open Popup</button>
<div class="modal" id="popup">
    <div class="modal-content" id="modal-conten">
        <h3>Confirm Action</h3>
        <p>Do you want to accept or reject this action?</p>
        <div class="buttons"> <button class="accept" onclick="handleAction('accept')">Accept</button> <button class="reject" onclick="handleAction('reject')">Reject</button> </div>
    </div>
</div> -->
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
<dialog id="confirmDialog">
    <p>Do you want to continue?</p>

    <button onclick="acceptAction()">Accept</button>
    <button onclick="rejectAction()">Reject</button>
</dialog>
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
$histsjekk = true;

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
        <select id="valg_ar" Name="valg_ar" onchange="endre_ar()">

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

    $var1 = '';
    echo '&nbsp;&nbsp;Funksjoner: ';
    if (isset($_GET["var1"])) // sjekker om ingen funksjon er valgt
        $var1 = $_GET["var1"];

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


    <div class="dropdown">
        <button type="button" id="funk" onclick="toggleDropdown10(<?php echo $nr; ?>)">
            <?php

            if (($var1 == 'none') || (count($items) == 0)) {
                $items = [];
                echo 'Velg funksjoner ';
            } {
                if (in_array("sjekkhist", $items)) {
                    echo "HistSjekk ";
                    $histsjekk = true;
                    $regobj->sjekkhist = 'aktiv';
                } else {
                    $regobj->sjekkhist = '';
                    $histsjekk = false;
                }

                if (in_array("valuta", $items)) {
                    echo "Valuta ";
                    $modus = "valuta";
                    $regobj->valuta = 'aktiv';
                } else {
                    $regobj->valuta = '';
                    $modus = "standard";
                }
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

            ?>
                    <script>
                        enable_text(1);
                        //  enableKtoInputs(0)
                    </script>
                <?php
                } else {
                    $regobj->red = '';
                ?>
                    <script>
                        //  enableKtoInputs(1)
                        enable_text(0);
                    </script>
            <?php
                }
                echo ' ▼';
            }

            // Oppdatere firmaregisteret

            $konfigobj->reg = $regobj;
            $firma->konfig = json_encode($konfigobj);
            $model->oppdater_firmakonfig($konfigobj); // oppdater konfig i firma



            // echo 'Velg funksjoner ▼';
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
    // // if (in_array("vakuta", $items))
    // if ($items[2])

    //     $mes = $kontoer;
    //         // if (in_array("avgift", $items))
    // if (is_null($mes))
    //     echo 'finnes ikke<br>';
    // else {
    // }
    echo '  Buntnr: ' . $buntnr; // . '<br></form>';
    echo ' <input type="button" style="border:none;background-color:transparent;"   value="🖨" onclick="enable_text(0)">';
    echo ' <input type="button"  style="border:none;background-color:transparent;" value="⚙" onclick="enable_text(1)">';
    echo ' <input type="button" style=" width:150px;" value="Oppdater" onclick="oppdater_hist()">';





    // echo ' <input type="button" id="butt" style=" width:150px;" value="button" onclick="butt(event)">';
    // echo ' <input type="button" id="butt1" style=" width:150px;" value="button" onclick="butt1(event)"></form><br>';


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



    $pp = $regobj->sjekkhist == 'aktiv';
    if ($pp)
        $pp = 'false';
    else
        $pp = 'true'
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
                            echo ' <th class="text-center" scope="col" width="150">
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
                        $message->dato = date("d.m.Y", strtotime($message->dato));
                        // echo 'dato2: ' . $message->dato . '<br>';
                        $k = strpos($message->kontoinfo, ' ');
                        $debet = "2" . $message->ref;
                        $id='999'.$message->ref ;
                        echo '<tr>'
                            . '<td style="text-align:right;width:20px;  padding-right: 10px;">' . $nr1++ . "</td>"
                            . '<td style="text-align:right; width:50px; id=$message->ref" onclick="f_ref(' . $message->ref . ')">' . $message->ref . "</td>"
                            . '<td style="text-align:right;"> ' . $message->bilag . "</td>"
                            . '<td style="text-align:right;width:10px;"> ' . $message->skannet . "</td>"
                            . '<td style="text-align:right;"> <input type="text" disabled id="ktobilagsart' . $message->ref . '" onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" style=" width:30px; border-width:0px; direction: rtl;" value="' . $message->bilagsart . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" disabled id="ktodato' . $message->ref . '" onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" style=" width:115px; border-width:0px; direction: rtl;" value="' . $message->dato . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" disabled id="ktodebet' . $message->ref . '" onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" style=" width:50px; border-width:0px; direction: rtl;" value="' . $message->debet . '"></td>'
                            . '<td style="text-align:right;"> <input type="text" disabled id="ktokredit' . $message->ref . '" onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" style=" width:50px; border-width:0px; direction: rtl;" value="' . $message->kredit . '"></td>';

                        if ($modus == 'valuta') {
                            if ($message->currency_amount == 0)
                                echo '<td></td>';
                            else
                                echo '<td width="150" ;  "> <input type="text" style="text-align:right;" id="ktovaluta' . $message->ref . '"  value="' . $message->currency  . ' ' . number_format($message->currency_amount, 2, ',', '.') . '"></td>';
                        };
                        // echo '<td width="100" ; style="text-align:right; "> ' . formatcurrency($message->currency_amount,"INR").' '.$message->currency. "</td>";
                        // $textid =json_encode( 'ktotekst'. $message->ref);
                        $textid = 'ktotekst' . $message->ref;
                        echo '<td><input type="text" disabled '                      
                                      
                        .'onclick="btn(event,'. $id . ')" onchange="updatefield(event,' . $message->ref . ')" id="ktobelop' . $message->ref . '" value="' . formatcurrency($message->belop, "NOK")  . '" style="width:100px; text-align:right;"></td>';
                        // echo '<td><input type="text" onchange="endre1(event, \'ktotekst\', ' . $message->ref.')" onclick="btn(event,' . $message->ref . ')" id="ktotekst' . $message->ref . '" value="' . $message->tekst . '" style="width:200px;"></td>';
                        echo '<td><input type="text" disabled onchange="updatefield(event,' . $message->ref . ')" onclick="btn(event,' . $message->ref . ')" id="ktotekst' . $message->ref . '" value="' . $message->tekst . '" style="width:200px;"></td>';
                        // echo '<td>BB<input type="text" disabled id="ktokontoinfo' . $message->ref . '" value="' . $message->kontoinfo . '" style="width:200px;"></td>';

                        //     // . '<td> <input type="text" id="belop' . $message->ref . '" style=" width:100px; border-width:0px; align:right" onclick="btn(' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . formatcurrency($message->belop, " NOK") . '"></td>'
                        //     // . '<td  > <input type="text" id="belop' . $message->ref . '" style=" width:100px; border-width:0px; align:right" onclick="btn(' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . formatcurrency($message->belop, "NOK") . '"></td>'
                        //     '<td> <input type="text" id="belop' . $message->ref . '" style=" width:120px; text-align:right; border-width:0px; " onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . formatcurrency($message->belop, " NOK") . '"></td>'
                        //     . '<td  > <input type="text" id="tekst' . $message->ref . '" style="padding-left: 10px; border-width:0px;" onclick="btn(event,' . $message->ref . ')" onclick="btn(event,' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . $message->tekst . '"></td>';
                ?> <td>

                            <input type="button" style="display: none;" style="width:150px;" id="<?php echo 'xbutton' . $message->ref; ?>" onclick="btn1(event, <?php echo $message->ref; ?>)" value="❌" />


                    <?php
                        //  . '<td> <input type="text" id="kontoinfo' . $message->ref . '" style="width:100px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . substr($message->kontoinfo, 0, $k) . '"></td>';
                        // . '<td> <input type="text" id="kontoinfo' . $message->ref . '" style="width:100px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . $message->kontoinfo . '"></td>';
                        //         // . '<td> <input type="text" id="reskontro' . $message->ref . '" style="width:500px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->ref . ')" onchange="updatefield(event,' . $message->ref . ')" value="' . $message->reskontro . '"></td>'
                        echo   "</tr>";
                    }
                }

                // border: 1px solid black;
                // $pp = $regobj->sjekkhist == 'aktiv';
                if ($messages) {
                    $ref = $message->ref + 1;
                    $bilag = $message->bilag + 1;
                }
                    ?>


                    </tr>
                    </tbody>
            </table>
        </div>
        <!-- </div> -->
    </form>
    <br>
    <form id="myf" method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <!--table style=" margin-left: 20px;"  -->

        <table style=" margin-left: 5px;" id="e" border="0" cellspacing="1" cellpadding="1">
            <td align="right" style="text-align:right;width:10px; border-width:0px;  padding-right: 10px;">
                <?php echo $nr1 ?>
            </td>
            <td align="right"><input type="hidden" style=" width:150px;  border-width:0px; align:left" id="ref"
                    value=" <?php echo ($ref) ?>"></td>

            <td align="right" style="text-align:right;width:20px; border-width:0px;  padding-right: 10px;">
                <?php echo ($ref) ?>
            </td>
            <td style="text-align:right;width:45px; border-width:0px;">
                <?php echo ' ' . ($bilag) ?>
            </td>
            <td align="right" style="padding-right: 10px; width:63px;">

            </td>
            <!--td><input type="text" id=1 style=" width:30px;" onkeydown="fart()"   > </td-->

            <td><input class="fff" type="text" id=1 style=" width:30px;" onkeydown="list_art(event)" onclick="list_art(event)">
            </td>
            <!--td><input type="text" id=1 style=" width:30px;" onkeydown="finn_kto(event,6)"   > </td-->
            <td><input class="fff" type="text" placeholder="DD.MM.YYYY" name="dato" id=2 style="width:115px;"
                    onkeydown="datokonv(event)"> </td>

            <td><input class="fff" type="text" id=3 name="debet" style=" width:50px;" onclick="finn_kto(event,0)"
                    onkeydown="finn_kto(event,1)" onchange="finn_kto(event,2)">
            </td>

            <!-- <td><input type="text" id=3 name="debet" style=" width:50px;" onmousedown="finn_kto(0)"
                    onkeydown="finn_kto(1)" onchange="finn_kto(2)">
            </td>             -->
            <td><input class="fff" type="text" id=4 style=" width:50px;" class="no-outline" onkeydown="finn_kkto(event,1)"
                    onclick="finn_kkto(event,0)" onchange="finn_kkto(event,2)"> </td>
            <?php if ($modus == 'valuta') {
            ?>
                <td><input type="text" id="val" disabled class="no-outline" style=" width:150px;"
                        onkeydown="belop(event,<?php echo $modus ?>)">
                </td>
            <?php
            } else {
                echo ' <input type="hidden" id="val" class="no-outline" style=" width:100px;">';
            }
            ?>
            <td><input class="fff" type=" text" id=5 class="no-outline" style=" width:100px;"
                    onkeydown="belop(event,'<?php echo $modus ?>')">
            </td>
            <td><input class="fff" type="text" id=6 style=" width:200px;"
                    onkeydown="UpdateRecord(event,<?php echo $ref ?>,<?php echo $bilag ?>,<?php echo $buntnr ?>,<?php echo '\'' . $modus . '\'' ?>,<?php echo '\'' . $pp . '\'' ?>)">

            </td>
            <td><input type="hidden" id="buntnr" name="buntnr" value="<?php echo $buntnr ?>" /></td>

            <td><button type="button" style="border:none;background-color:transparent;" value="Slett post" onclick="slett()" id="btn_slett">❌</button> </td>
            </tr>
            <tr>
                <td colspan="9" align="middle">
                    <!--          
                    <input type="button" onclick="PrintDiv()" value="Utskrift"
                        style=" width:100px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="button" value="Endre" onclick="finn_kto(event,0)"
                        style=" width:100px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; -->
                    <?php if ($modus == 'valuta') {
                    ?>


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
    if ($regobj->red == 'aktiv') {
    ?>
        <script>
            enable_text(1);
        </script>
    <?php
    } else {
    ?>
        <script>
            enable_text(0);
        </script>
    <?php
    }


    ?>

    <script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script type="text/javascript">
        function updatefieldB(a) {
            console.log("updatefield");
            alert("updatefield");
    </script>

    <!-- <script>
        const sistepost = <?php echo $sistepost; ?>;
    </script>; -->