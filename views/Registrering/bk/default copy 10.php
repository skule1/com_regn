<!-- <?php
        echo phpinfo();
        ?> -->
<!-- 
<form action="" >
    <table class="mytable" id="mytable" >
        <tr>
            <td><input type="text" name="3" id="6"></td>
        </tr>
        <tr>
            <td><input type="text" name="4" id="7"></td>
        </tr>
        <tr>
            <td><input type="text" name="5" id="8"></td>
        </tr>

    </table>
</form>

<br>

<form action="" >
    <table  class="my-table-id" >
        <tr>
            <td><input type="text" name="3" id="6"></td>
        </tr>
        <tr>
            <td><input type="text" name="4" id="7"></td>
        </tr>
        <tr>
            <td><input type="text" name="5" id="8"></td>
        </tr>

    </table>
</form>

<br>
<form action="" >
    <table class="mytable" id="aaaa" >
        <tr>
            <td><input type="text" name="3" id="6"></td>
        </tr>
        <tr>
            <td><input type="text" name="4" id="7"></td>
        </tr>
        <tr>
            <td><input type="text" name="5" id="8"></td>
        </tr>

    </table>
</form>
 -->
 <!-- <script src="./components/com_regn/js/registrering.js"></script> -->


<?php

    use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;

$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
// $wa->registerAndUseScript(
//     'registrering',
//     'components/com_regn/js/registrering.js',
//     [],
//     [],
//     ['defer' => true]
// );

    // $wa = Factory::getApplication()
    //     ->getDocument()
    //     ->getWebAssetManager();



//     $wa->registerAndUseStyle(
//         'com_regn.registrering',
//         'components/com_regn/css/registrering.css'
//     );


//     // $wa->registerAndUseScript(
//     //     'com_regn.ktoimp',
//     //     'components/com_regn/js/ktoimp.js',
//     //     [],
//     //     [],
//     //     ['defer' => true]
//     // );

//     // $wa->registerAndUseStyle(
//     //     'com_regn.style',
//     //     'components/com_regn/css/ktoimp.css'
//     // );

    $wa->registerAndUseScript(
    'com_regn.registrering',
    'components/com_regn/js/registrering.js',
    [],
    ['defer' => true]
);



// $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
// $wa->registerAndUseScript(
//     'my-script',
//     'components/com_regn/js/registrering.js',
//     [],
//     [],
//     ['defer' => true]
// );



    // $wa->registerAndUseScript(
    //     'com_regn.registrering',
    //     'components/com_regn/js/registrering.js',
    //     [],
    //     ['defer' => true]
    // );
//echo phpinfo();

?>



<!-- <script src="script2.js"></script> -->

<style>
    /* select {
        height: 28px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
        width: 70px;
        background-color: powderblue;
    }

    input {

        background-color: rgb(227, 227, 205);
        height: 33px;
        padding-left: 12px;
        margin-left: 12px;
        font-size: 16px;
        border: 1px solid #ccc;

        border-radius: 4px;
        box-sizing: border-box;

    } */

    /* .db
     {
        background-color: lightgreen;
        width: 20px;
        text-align: right;
        max-width: 4px;
        vertical-align:top"
    }

     .table1 {
        border-collapse: collapse;
        width: auto;

        margin-left: 20px;
        cellpadding="0";
        border="3";
    }  */
    .fff {
        font-weight: bold;
        background-color: rgba(250, 250, 89, 1);
        height: 33px;
        /* padding-left: 12px; */
        font-size: 17px;
        border: 1px solid #3a1313ff;

        border-radius: 4px;
        box-sizing: border-box;
;
    }

    .hidden {
        display: none;
    }
</style>


<!-- <link rel="stylesheet" href="style2.css"> -->

<h1>
    <?php echo $this->msg; ?>
</h1>

<?php

// use Joomla\CMS\Plugin\PluginHelper;

// if (PluginHelper::isEnabled('system', 'add1')) {
//     echo 'Plugin add1 is enabled!<br>';
// } else {
//     echo 'Plugin add1 is disabled or not found.<br>';
// }
// if (PluginHelper::isEnabled('system', 'add2')) {
//     echo 'Plugin add2 is enabled!<br>';
// } else {
//     echo 'Plugin add2 is disabled or not found.<br>';
// }
// if (PluginHelper::isEnabled('system', 'tdinjector')) {
//     echo 'Plugin tdinjector is enabled!<br>';
// } else {
//     echo 'Plugin tdinjector is disabled or not found.<br>';
// }

// if (PluginHelper::isEnabled('system', 'insertinput')) {
//     echo 'Plugin insertinput is enabled!<br>';
// } else {
//     echo 'Plugin insertinput is disabled or not found.<br>';
// }



// Aktiverer jQuery:
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();
$wa->useScript('jquery');

$user = Factory::getUser();
$username = $user->username;
if ($username)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';

use Joomla\CMS\Uri\Uri;

$base = Uri::root(true);
echo Uri::root() . '<br>';




?>


use Joomla\CMS\Uri\Uri;

<script src="<?php echo Uri::root(); ?>components/com_regn/views/registrering/tmpl/test6.js"></script>
    <script>
    
    // console.log(tttt());

    // // function ttt(h) {
    // //     console.log("SSSSSSSSSSSSSSSSSSS");
    // //     return h;
    // // }

    // // console.log(tttt());
    // console.log("console");
    // let a=tttt();
    // // let b = ttt("gggggggggggggggggggggg");
    // console.log(a);
</script>


<script type="text/javascript">
    const id_dato = 2;
    const id_debet = 3.;
    const id_kredit = 4.;
    const id_belop = 5.;
    const id_tekst = 6.;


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
</script>

<?php


#include <time.h>
#include <locale.h>
#include <langinfo.h>

// #include <css/style2.css>;
$session = Factory::getSession();

$model = $this->getModel('registrering');
$firma = $model->firma();
$config = json_decode($firma->konfig);
if ($config)
    $count = $config->ant_post;
else
    $count = 0;
$regnskapsar = $firma->regnskapsar;
//$database = $model->get_database();
$sistepost = $model->sistepost($regnskapsar);
$transpos = -1;   // blokkvalg for transblokk
$startpnt = -1;
$oppstartvar = $model->startvariable($regnskapsar);
$bilag = $oppstartvar['histbilag'];
$buntnr = $oppstartvar['histbuntnr'];
$ref = $oppstartvar['ref'];
// $antall_blokker = intdiv($antall_transer, $count);
// $startpnt = $antall_blokker;
// $rest = $antall_transer % $count;
//echo 'siste post: ' . $sistepost . '<br>';
//$r= json_decode($sistepost) ;

//echo $r[0]->Dato   . '<br>';

// $model2 = $this->getModel('klienter');
// $model3 = $this->getModel('Resultat');

// $perioder3 = $model2->startvariable();
//$firma = $model->firma();

// $session = Factory::getSession();
// $value = $session->get('klient');

// $user = JFactory::getUser();
// $username = $user->username;
// $database = $user->authProvider;

//$database = $modela->hent_database($username);
// if ($database[0] == "X")
//     $value = substr($database, 1);
// else
//     $value = $database;
//$db = Factory::getDbo();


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



// No direct access to this file
//defined('_JEXEC') or die('Restricted access');
include 'fc.php';

//echo currency('USD','NOK',100);

// $sql = 'SELECT * FROM  #_regn_kto WHERE Ktonr LIKE "4%"';
// echo $sql;
//$result = $conn -> query($sql);
//$row = $result -> fetch_array(MYSQLI_ASSOC);
//$row = $result -> fetch_array($result);
/*if ($result->num_rows==0)
   echo 'ukjent';
else */

//$result -> free_result();



//$result = mysqli_query($conn,$sql);
//$row = mysqli_fetch_array($result);
//echo json_encode($row);

?>

<?php



// $module = ModuleHelper::getModule('mod_Storebrand'); // Replace 'mod_custom' with your module name
// $moduleOutput = ModuleHelper::renderModule($module);

// // Output the module content
// echo $moduleOutput;
// $session = Factory::getSession();
// //$session->set('klient', 'reg10004');
// //$session->clear('klient');


// $value = $session->get('klient');
// echo 'value: ' . $value . '<br>';



// $user = JFactory::getUser();
// $username = $user->username;
// $database = $user->authProvider;
// if (($database[0] == "X") || ($database[0] == "$"))
//     $database = substr($database, 1);

// if ($username != null)
//     echo '<h5>Klient: ' . $username . '</h5><br>';

// $model = $this->getModel('registrering');

// Fetch the record
//$sistepost = $model->sistepost();
$regnskapsarliste = $model->regnskapsarliste();
//$regnskapsarliste = $regnskapsarliste["regnskapsar"];

$kontoer = $model->kontoer();
//$kontoer = json_decode(json_encode($model->kontoer()), true);
//$regnskapsarliste = json_decode(json_encode($model->regnskapsarliste()), true);
//$firma = $model->firma();
//$count = 15;
$session = Factory::getSession();
$allSessionData = $session->all();
$startpnt = $session->get('startpnt');
if ($startpnt == null) {
    $session->set("startpnt", "-1");
    $startpnt = "-1";
}
$antall_transer = $model->antall_transer();
if ($count)
    $antall_sider =  intdiv($antall_transer, $count);
else
    $antall_sider = 0;
$transer = $model->transer($regnskapsar, $count, $startpnt);  //count er antall linjer som skrives ut, startpnt er nummer på blokk som skrives ut
$modus = 'standard';
if ($transer) {
    $dato = $transer[0]->Dato;
    $regnskapsar = date("Y", strtotime($dato));
}
// $startvariable1 = $model->startvariable($regnskapsar);
// $buntnr = $startvariable1["buntnr"];
// $bilag = $startvariable1["bilagnr"];
// $ref = $startvariable1["ref"];
if (isset($_GET["id_prev"])) {
    //  echo "id_prev<br>";
    //   $session = Factory::getSession();
    $startpnt = $session->get('startpnt');
    if ($startpnt < -1)
        $startpnt = 0;
    else if ($startpnt == -1)
        $startpnt = $antall_transer - 2 * $count;
    else
        $startpnt = $startpnt - $count;
    $session->set('startpnt', $startpnt);
    // echo 'startpnt: ' . $startpnt . '<br>';
} else if (isset($_GET["id_next"])) {
    // echo "id_next<br>";
    //  $session = Factory::getSession();
    $startpnt = $session->get('startpnt');
    if ($startpnt < $antall_transer - $count)
        $startpnt = $startpnt + $count;
    $session->set('startpnt', $startpnt);
    // echo 'startpnt: ' . $startpnt . '<br>';
} else if (isset($_GET["id_slutt"])) {
    $session->set('startpnt', '-1');
    $startpnt = -1;
} else if (isset($_GET["id_start"])) {
    $session->set('startpnt', '0');
    $startpnt = 0;
} else if (isset($_GET['arstall'])) {
    $regnskapsar = $_GET['arstall'];
    $periodenavn = $_GET['periodenavn'];
    $firma->regnskapsar = $regnskapsar;
    $firma->periode = $periodenavn;
    $model->oppdater_firma($firma);
} else if (isset($_GET['Dato'])) {
    // $modus = $_GET['modus'];
    --$startpnt;
} else if (isset($_GET['modus'])) {
    $modus = $_GET['modus'];
} else if (isset($_GET['valgt_ar'])) {
    $valgt = $_GET['valgt_ar'];
    $model->oppdater_regnskapsar($valgt);
} else if (isset($regnskapsar)) {
    $valgt = $regnskapsar;
} else {
    $transpos = -1;   // blokkvalg for transblokk
    //$startpnt = -1;
    // $oppstartvar = $model->startvariable($regnskapsar);
    // $bilag = $oppstartvar['bilagnr'];
    // $buntnr = $oppstartvar['buntnr'];
    // $ref = $oppstartvar['ref'];
    $antall_blokker = intdiv($antall_transer, $count);
    $startpnt = $antall_blokker;
    $rest = $antall_transer % $count;
}

$tt = $session->get('startpnt');
if (!$startpnt)
    $startpnt = 0;
if ($startpnt == "-1")
    $navarende_side = $antall_sider;
else if ($startpnt < $count) {
    $navarende_side = 1;
    $session->set('startpnt', '0');
} else
    $navarende_side =  intdiv($startpnt, $count) + 1;
echo 'Antall poster: ' . $antall_transer . '     Antall sider: ' . $antall_sider . '   Nåværende side: ' . $navarende_side . '<br>';

// henter transaksjoner unntatt de som ikke er saldoposter

//$session->set('startpnt', $startpnt);
// echo 'siste post: ' . $firma->regnskapsar . '<br>';
$tt = $session->get('startpnt');
// $modelReg = $this->getModel('registrering');

// // Fetch the record
//$sistepost = $model->sistepost;
// echo 'siste post: ' . $sistepost . '<br>';
// $regnskapsar= $modelReg->regnskapsar;
// echo 'regnskapsar: ' . $regnskapsar . '<br>';



// $dato = '20-11-2023';
// $i = strpos($dato, '-');
// if ($i == 1)
//     $dato = "0" . $dato;
// $i = strpos($dato, '-');
// $j = strpos($dato, '-', ++$i);
// if ($j == 4)
//     $dato = substr($dato, 0, --$j) . '0' . substr($dato, $j);
// //echo 'dato: '.$dato.'<br>';

//$nr1 = 1;



?>

<?php



?>



<!--div class="container mt-5"-->
<form action="" method="GET" style=" margin-left: 20px;">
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

                // echo $regnskapsar1 . '<br>';
                if ($regnskapsar1 == $regnskapsar)
                    echo '<option value=' . $regnskapsar1 . ' selected>' . $regnskapsar1 . '</option>';
                else
                    echo '<option value=' . $regnskapsar1 . '>' . $regnskapsar1 . '</option>';
            }


            // while ($nr < count($regnskapsarliste)): {
            //         echo $regnskapsarliste[$nr++]["regnskapsar"] . '<br>';
            //         if ($regnskapsarliste[$nr]["regnskapsar"] == $regnskapsar)
            //             echo '<option value=' . $regnskapsarliste[$nr]["regnskapsar"] . ' selected>' . $regnskapsarliste[$nr++]["regnskapsar"] . '</option>';
            //         else
            //             echo '<option value=' . $regnskapsarliste[$nr]["regnskapsar"] . '>' . $regnskapsarliste[$nr++]["regnskapsar"] . '</option>';
            //     }
            // endwhile;

            ?>
        </select>
    <?php

    } else
        echo $regnskapsar; ?>
    Modus: <abbr title="Velg modus for visning og inntasting av transaksjoner"><select id="modus" style="width:100px;" modus" Size="Number_of_options" onchange="f_modus()"
            value="<?php echo $modus ?>">
            <option value="standard" <?php if ($modus == 'standard')
                                            echo ' selected>Standard';
                                        else
                                            echo '>Standard' ?> </option>
            <option value="valuta" <?php if ($modus == 'valuta')
                                        echo ' selected>Valuta';
                                    else
                                        echo '>Valuta' ?> </option>
        </select></abbr>

    <?php
    //  $regnskapar =  $_COOKIE['regnskapsar'];

    // echo 'cookie regnskapsar: '.$regnskapar;

    /*
                        if(isset($_GET['ar'])){
                        if(!empty($_GET['ar'])) {
                        $selected=   $_GET['ar'];
                        //   foreach($_GET['ar'] as $selected){
                        // echo '  ' . $selected;
                        $query='update #__regn_firma set regnskapsar='.$selected.';';
                        $db->setQuery((string) $query);
                        //  $mes=$db->loadObject();

                        header("Refresh:0");
                        //     }
                        } else {
                        echo 'Please select the value.';
                        }
                        } */
    ?>
    </div-->

    <?php

    // $query = 'select * from #__regn_kto'; // where Ktonr=4010';
    // $db->setQuery((string) $query);
    // //$messages = $db->loadObjectList();
    // $mes = $db->loadObject();
    $mes = $kontoer;
    if (is_null($mes))
        echo 'finnes ikke<br>';
    else {
        //echo 'mes ' . $mes. '<br>';
        //$result=mysqli_query($conn, $sql);
        //$db->setQuery((string) $query);
        // $mes=$db->loadRow();
        //   echo 'kto: ' . $mes->Ktonr . '<br>';
        //   echo 'kto: ' . $mes->Navn . '<br>';

        //$query->select('Dato,debet,kredit,belop');
        //$query->from('#__regn_trans');
        // $query = 'select Buntnr from #__regn_hist order by Buntnr desc limit 1;';
        // //$query = 'select * from #_regn_kto;';
        // $db->setQuery((string) $query);
        // $messages = $db->loadObjectList();
        // $mes = $db->loadObject();
        // $options = array();
        // $buntnr = intval($mes->Buntnr) + 1;

        // $query = 'select Bilag from #__regn_hist order by Bilag desc limit 1;';
        // $db->setQuery((string) $query);
        // $mes = $db->loadObject();
        // $bilag = intval($mes->Bilag);
        // $query = 'select Bilag from #__regn_trans order by Bilag desc limit 1;';
        // $db->setQuery((string) $query);
        // $mes = $db->loadObject();
        // //     echo 'mes: '.$mes.' : '.isset($mes).'<br>';
        // if (isset($mes)) {
        //     $bilag1 = intval($mes->Bilag);
        //     // echo 'bilag: '.$bilag .' : '.$bilag1.'<br>';
        // } else
        //     $bilag1 = '0';
        // $query = 'select ref from #__regn_hist order by ref desc limit 1;';
        // $db->setQuery((string) $query);
        // $mes = $db->loadObject();
        // $ref = intval($mes->ref);
        // $query = 'select Ref from #__regn_trans order by Ref desc limit 1;';
        // $db->setQuery((string) $query);
        // $mes = $db->loadObject();
        // if (isset($mes))
        //     $ref1 = intval($mes->Ref);
        // else
        //     $ref1 = '0';

        // if ((intval($ref)) < (intval($ref1)))
        //     $ref = $ref1;
        // if ((intval($bilag)) < (intval($bilag1)))
        //     $bilag = $bilag1;
    }
    if ($transer) {
        $buntnr = $transer[0]->Buntnr;
        echo '<abbr title="Buntnr: ' . $buntnr . '"> Buntnr: ' . $buntnr; // . '</abbr><br></form>';
    ?><label on cnt style="margin-left: 10px;">Antall poster: </label><?php
                                                                    } ?>
    <input type="text" style="width:40px;text-align:right" value="<?php echo $count ?>" name="cnt" id="id_cnt"
        onchange="ny_cnt()">

    <?php
    if ($antall_transer > $count) {
    ?> <input type="submit" value="!<" id="id_start" name="id_start" onclick="offs('forst')">
        <input type="submit" value="<<" id="id_prev" name="id_prev" onclick="offs('prev')">
        <input type="submit" value=">>" id="id_next" name="id_next" onclick="offs('next')">
        <input type="submit" value=">!" id="id_slutt" name="id_slutt" onclick="offs('sist')">
    <?php
    }
    echo ' <abbr title="Oppdater transaksjoner til historikken"><input type="button" style=" width:100px;" value="Oppdater" onclick="oppdater_hist()" /></abbr></form><br>';

    //  echo 'Ref: '.$ref .' : '.$ref1.'<br>';
    /* echo '<table id="e" border="0" cellspacing="1" cellpadding="1">';
    if ($messages)
        {
            foreach ($messages as $message)
            {
                $buntnr=intval($message->Buntnr)+1;

            echo "<td>" .$message->Buntnr . "</td>";
           echo "<td>" .$buntnr. "</td>";
       //     echo "<td>" .$message->kredit . "</td>";
       //     echo "<td>" .$message->belop . "</td>";
            echo "</tr>";
            }
        }
    echo '</table>';
/*

$conf = new JConfig();
$database=$conf->db;
$hash= $conf->dbprefix;

//$fmt = new NumberFormatter( 'nb_NO', NumberFormatter::CURRENCY );

 function databaseconnect()
{
$conf= new JConfig();
$servername = "localhost";
$username = "admin";
$password = "230751";
$database=$conf->db;
$conn = new mysqli($servername, $username, $passwmodusord,$database);
if ($conn->connect_error) {die("Connection failed: " . $conn->connect_error);}

if (!$conn->set_charset("latin1")) {
printf("Error loading character set latin1: %s\n", $conn->error);
exit();
 };
//else {printf("Current character set: %s\n", $conn->character_set_name());}
return $conn;
}

*/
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

    // if (isset($_GET["valuta"]))
    //     echo 'get:' . ($_GET["valuta"] == "NOK") . '<br>';
    $msg = '
<form id="myForm" action="" method="get" name="reg">
    <table id="my-table-id" style=" margin-left: 10px;" id="e" border="0"  cellspacing="1" cellpadding="1">
        <tr>
        <th scope="col" width="10"  height="48">
                Nr
            </th>       <th scope="col" width="20"  height="48">
                Ref
            </th>
            <th scope="col" width="50"  height="48" class="text-center">
                Bilagnr
            </th>
        <th   scope="col" width="70" >
                Skannet
            </th>           <th scope="col" width="10"  height="48" class="text-center">
            Art
        </th>
        <th scope="col" width="100"  height="48" class="text-center">
        Dato
    </th>
    <th scope="col" width="60">
                Debet
            </th>
            <th scope="col" width="60">
             Kredit
            </th>';

    if ($modus == 'valuta')
        $msg = $msg . ' <th class="text-center" scope="col" width="150">
                Valuta
            </th>';
    $msg = $msg . ' <th class="text-center" scope="col" width="50">
            Beløp
        </th>
        <th   scope="col" width="200" >
                Tekst
            </th>

            <th scope="col" style="width:50px;">&nbsp;&nbsp;&nbsp;&nbsp</th>
     
       <th   scope="col" width="80" >
                Kontoinfo
            </th>

  
       <th   scope="col" width="80" >
                Reskonstro
            </th>

            <th scope="col">&nbsp;</th>
        </tr>';

    $debetsum = 0;    //&nbsp;&nbsp;&nbsp&nbsp;&nbsp;<
    $kreditsum = 0;
    $buntsum = 0;
    $startpos = -1;
    if ($startpnt == '-1') {
        $nr1 = $antall_transer - $count + 2;
        $startpos = $nr1;
    } else {
        $startpos = $antall_transer - $startpnt;
        $nr1 = $startpos;
    }
    $nr = 0;
    // $startvariable1 = $model->startvariable($regnskapsar);
    // $buntnr = $startvariable1["buntnr"];
    // $bilag = $startvariable1["bilagnr"];
    // $ref = $startvariable1["ref"];

    /* Her behandles hver post i transaksjopnsregisteret,kalt $message */

    if ($messages) {
        $buntnr = $messages[0]->Buntnr;
        foreach ($messages as $message) {
            //      $sistepost = $model->sistepost();
            $nr++;
            // if ($nr == 30)
            //     break;

            //        echo $message->belop.'<br>';
            //      $sistepost = $model->sistepost();
            $buntsum = $buntsum + $message->belop;  // dette blir feil, må summere over alle postene.
            if ($message->debet > 0)
                $debetsum = $debetsum + $message->belop;
            if ($message->kredit > 0)
                $kreditsum = $kreditsum + $message->belop;

            //    echo "<td>" .$message->Dato . "</td>";
            /*
if ($result = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result)) {
     */
            //<input type="date" id="birthday" name="birthday">
            // echo 'dato1: ' . $message->Dato . '<br>';
            $message->Dato = date("d.m.Y", strtotime($message->Dato));
            // echo 'dato2: ' . $message->Dato . '<br>';
            $k = strpos($message->kontoinfo, ' ');
            $debet = "2" . $message->Ref;
            $msg = $msg . '<tr>'
                . '<td style="text-align:right;width:20px;  padding-right: 10px;">' . $nr . "</td>"
                . '<td style="text-align:right; width:50px; id=$message->Ref" onclick="f_ref(' . $message->Ref . ')"   >' . $message->Ref . "</td>"
                . '<td  style="text-align:right;"> ' . $message->bilag . "</td>"
                . '<td  style="text-align:right;width:10px;"> ' . $message->Skannet . "</td>"
                . '<td  style="text-align:right;"> <input type="text" id="bilagsart' . $message->Ref . '"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')" style=" width:30px; border-width:0px; direction: rtl;" value="' . $message->Bilagsart . '"></td>'
                . '<td  style="text-align:right;"> <input type="text" id="dato' . $message->Ref . '"  onchange="updatefield(' . $message->Ref . ')" style=" width:115px; border-width:0px; direction: rtl;"  value="' . $message->Dato . '"></td>'
                . '<td  style="text-align:right;"><input type="text" id="debet' . $message->Ref . '"   onclick="btn(' . $message->Ref . ')" style=" width:60px; border-width:0px; direction: rtl;"   value="' . $message->debet . '">'
                . '<select id="debets' . $message->Ref . '"  style=" display:none;" onchange="updatefield1(' . $message->Ref . ')" >';
            foreach ($kontoer as $konto)
                $msg = $msg . '<option value="' . $konto["Ktonr"] . '">' . $konto["Ktonr"] . ' ' . $konto["Navn"]   . '</option>';
            $msg = $msg . '</select>';
            $msg = $msg  . '</td><td  style="text-align:right;"> <input type="text" id="kredit' . $message->Ref . '"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')" style=" width:60px; border-width:0px; direction: rtl;"  value="' . $message->kredit . '"></td>'
                . '<select id="kredits' . $message->Ref . '"  style=" display:none;" onchange="updatefield2(' . $message->Ref . ')" >';
            foreach ($kontoer as $konto)
                $msg = $msg . '<option value="' . $konto["Ktonr"] . '">' . $konto["Ktonr"] . ' ' . $konto["Navn"]   . '</option>';
            $msg = $msg .  '</select>';



            /*       ?>
    <tr></tr>
    <td> <input type="text" id="debet10" onchange="updatefield1(44)" value="445"></td>
    </tr>
    <?php
       */
            if ($modus == 'valuta') {
                if ($message->currency_amount == 0)
                    $msg = $msg . '<td></td>';
                else
                    $msg = $msg . '<td  style="text-align:right; width:150px;" > ' . number_format($message->currency_amount, 2, ',', '.') . ' ' . $message->currency . "</td>";
            }
            //           $msg = $msg .'<td  width="100"; style="text-align:right; "> ' . formatcurrency($message->currency_amount,"INR").' '.$message->currency. "</td>";

            $msg = $msg
                //               . '<td  > <input type="text" id="belop' . $message->Ref . '"   style=" width:100px; border-width:0px; align:right" onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')"  value="' . formatcurrency($message->belop, "NOK")  . '"></td>'
                //             . '<td  > <input type="text" id="belop' . $message->Ref . '"   style=" width:100px; border-width:0px; align:right"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')"  value="' . formatcurrency($message->belop, "NOK")  . '"></td>'
                . '<td  > <input type="text" id="belop' . $message->Ref . '"   style=" width:120px; text-align:right; border-width:0px; " onclick="btn(' . $message->Ref . ')"   onchange="updatefield(' . $message->Ref . ')"  value="' . formatcurrency($message->belop, "NOK") . '"></td>'
                . '<td  > <input type="text" id="tekst' . $message->Ref . '"  style="width:200px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')"   onchange="updatefield(' . $message->Ref . ')"  value="' . $message->tekst . '"></td>'
                . '<td  > <button type="button" style="margin-left: 5px;" id="x' . $message->Ref . '"  hidden onclick="btn1(' . $message->Ref . ')"  >X</button></td>'
                . '<td  > <input type="text" id="kontoinfo' . $message->Ref . '"  style="width:100px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')"  value="' . substr($message->kontoinfo, 0, 80) . '"></td>'
                . '<td  > <input type="text" id="reskontro' . $message->Ref . '"  style="width:500px;padding-left: 10px; border-width:0px;" onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')"  value="' . $message->reskontro . '"></td>'
                //  . '<td>  <button id="x' . $message->Ref . '"   hidden onclick="btn2(' . $message->Ref . ')" >X</button></td>'

                . "</tr>";
        }
    }

    //  border: 1px solid black;

    ?>



    <?php
    // Call a JS function "from" php

    if ($debetsum - $kreditsum <> 0) {   // This if() is to point out that you might
        // want to call JSFunction conditionally
        // An echo like this is how you implant the 'call' in a way
        // that it will be invoked in the client.
        echo '<script type="text/javascript">
    f_hent_siste_trans1(' . $debetsum - $kreditsum . ');
    </script>';
    }

    ?>

    <?php






    //$sistepost=$sistepost;


    echo $msg;

    $msg = $msg . '</tr></table></form>';
    // onkeydown="finn_kto"
    //$boxsize=$_REQUEST["hiddencontainer"];             onsubmit="neste(3)"    onsubmit="neste(4)"   onkeydown="finn_kkto()"" onclick="finn_kto()"
    //echo $boxsize;


    //if (!is_null($mes)){
    ?>


    <td align="right" style="text-align:right;width:20px; border-width:0px;  padding-right: 10px;">
        <?php echo $nr ?>
    </td>

    <?php if ($messages) { ?>
        <td align="right" style="text-align:right;width:50px; border-width:0px;  padding-right: 10px;">
            <?php echo ($message->Ref) ?>
        </td>
        <td style="text-align:right;width:45px; border-width:0px;">
            <?php echo ' ' . ($message->bilag) ?>
        </td>
    <?php }  ?>
    <td style="text-align:right;width:10px;"> &nbsp;</td>

    <?php

    //  echo '<td  style="text-align:right;"> <input type="text" id="bilagsart' . $message->Ref . '"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')" style=" width:30px; border-width:0px; direction: rtl;" value="' . $message->Bilagsart . '"></td>'
    //     . '<td  style="text-align:right;"> <input type="text" id="dato' . $message->Ref . '"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')" style=" width:115px; border-width:0px; direction: rtl;"  value="' . $message->Dato . '"></td>'
    //     . '<td  style="text-align:right;"> <input type="text" id="debet' . $message->Ref . '"   onclick="btn(' . $message->Ref . ')" onchange="updatefield(' . $message->Ref . ')" style=" width:60px; border-width:0px; direction: rtl;"   value="' . $message->debet . '"></td>'
    //     . '<td  style="text-align:right;"> <input type="text" id="kredit' . $message->Ref . '"  onclick="btn(' . $message->Ref . ')"  onchange="updatefield(' . $message->Ref . ')" style=" width:60px; border-width:0px; direction: rtl;"  value="' . $message->kredit . '"></td>';

    ?>
    <td><input class="fff" type="text1" id=1 style=" width:30px;" onkeydown="list_art()" onclick="list_art()"
            onchange="list_art()"> </td>

    <!--td><input type="text" id=1 style=" width:30px;" onkeydown="finn_kto()"   > </td-->
    <td><input class="fff" type="text1" placeholder="DD.MM.YYYY" name="Dato" id=2 style=" width:115px;"
            onchange="datokonv4(<?php echo $regnskapsar ?>,0)" onclick="clk()"
            onkeypress="datokonv4(<?php echo $regnskapsar ?>,1)">
    </td>

    <td><input class="fff" type="text1" id=3 name="debet" style=" width:60px;" onclick="finn_kto(0)"
            onkeydown="finn_kto(1)" onchange="finn_kto(2)">
    </td>

    <td><input class="fff" type="text1" id=4 name="kredit" style=" width:60px;" onclick="finn_kkto(0)"
            onkeydown="finn_kkto(1)" onchange="finn_kto(2)"> </td>

    <?php
    if ($modus == 'valuta') { ?>
        <td><input type="text1" id="val" disabled name="valuta" style=" width:150px;"> </td>
    <?php } ?>
    <td><input class="fff" type="text1" id=5 style=" width:150px;" onkeydown="belop('<?php echo $modus ?>')">
    </td>

    <td><input class="fff" type="text1" id=6 style=" width:200px;"
            onkeydown="UpdateRecord(<?php echo $ref ?>,<?php echo $bilag ?>,<?php echo $buntnr ?>,'<?php echo $modus ?>')">
    </td>



    <td align="right"><input type="hidden" style=" width:150px;  border-width:0px; text-align:left;" id="ref"
            value=" <?php echo ($ref + 1) ?>"></td>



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


<table cellspacing="0">
    <tr>
        <td style="vertical-align:top" colspan="5">
            <div id="db">
        </td>
        <td style="vertical-align:top" colspan="5">
            <div id="kr">
        </td>
    </tr>
</table>
<?php
//echo "<script> list_art(); </script>";

//echo ' <div id="divToPrint" style="display:none;"> ' . $msg . '</div>';
?>


<?php



function datokonv($inn)
{

    $ut = substr($inn, 6, 4) . "-" . substr($inn, 3, 2) . "-" . substr($inn, 0, 2);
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
    return $manded;
}

?>
