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


<?php

//echo phpinfo();
// Load jQuery;
// $wa->useScript('jquery');
// use Joomla\CMS\Factory;
// $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
// $wa->useScript('jquery');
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

    }

    .hidden {
        display: none;
    }
</style>


<!-- <link rel="stylesheet" href="style2.css"> -->

<h1>
    <?php echo $this->msg; ?>
</h1>

<table>
    <tr>
        <td><input class="dd" type="text" name="" id="" value="TTTTTTTTTTT"></td>
    </tr>
</table>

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

use Joomla\CMS\Factory;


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













// // Aktiverer jQuery:
// $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
// $wa->useScript('jquery');

// $user = Factory::getUser();
// $username = $user->username;
// if ($username)
//     echo '<h5>Klient: ' . $user->name . '<br></h5>';

// use Joomla\CMS\Uri\Uri;

// $base = Uri::root(true);
// echo Uri::root() . '<br>';


// $wa = Factory::getApplication()
//     ->getDocument()
//     ->getWebAssetManager();

// $wa->registerAndUseStyle(
//     'com_regn.registrering',
//     'components/com_regn/css/registrering.css'
// );


// $wa->registerAndUseScript(
//     'com_regn.registrering',
//     'components/com_regn/js/registrering.js',
//     [],
//     ['defer' => true]
// );



// ?>



<script type="text/javascript">
    const id_dato = 2;
    const id_debet = 3.;
    const id_kredit = 4.;
    const id_belop = 5.;
    const id_tekst = 6.;

test();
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
    $fmt = new NumberFormatter('nb_NO', NumberFormatter::CURRENCY);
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


$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();

$wa->registerAndUseStyle(
    'com_regn.ktoimp',
    'components/com_regn/css/ktoimp.css'
);


$wa->registerAndUseScript(
    'com_regn.registrering',
    'components/com_regn/js/registrering.js',
    [],
    ['defer' => true]
);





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
            onchange="datokonv4(<?php echo $regnskapsar ?>,0,<?php echo $sistepost ?>)" onclick="clk()"
            onkeypress="datokonv4(<?php echo $regnskapsar ?>,1,<?php echo $sistepost ?>)">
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

<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
    var slettknapp_id = 0;
//list_art(1);

function list_art4(){
alert("list_art4");

}

    //var WshShell = new ActiveXObject("WScript.Shell");
    //var value = WshShell.RegRead("HKEY_CURRENT_USER\\SOFTWARE\\Skule Sormo\\regnIV\\regnskapsar");
    //alert("regnskapsar " + value);
    //alert(1);
    //     window.onload = function () {
    //     list_art1();
    // };

    // alert(2);
    document.getElementById(1).focus();
    //  alert(3);
    //console.log("start list_art");

    //f_hent_siste_trans();
    //  document.getElementById("p1").innerHTML = "New text!";

    //    const element = document.getElementById("jsonobj");
    //  element.innerHTML = "The New JavaScript Heading";

    function offs(mode) {
        console.log("offs:", mode);
        let startpos = "<?php echo $startpos; ?>"
        let startpnt = '';
        if (mode = 'sist')
            startpnt = '-1'
        else if (mode = 'forst')
            startpnt = '0'
        else if (mode = 'prev')
            startpnt = sessionStorage.getItem("startpnt");
        else if (mode = 'next')
            startpnt = sessionStorage.getItem("startpnt");

        console.log("offs getItem:", startpnt, startpos);
        // alert("ff");
        document.getElementById("myForm").submit();


        //   const params = new URLSearchParams(window.location.search);

        //   console.log("params:",params);





        // //   const url = `nextpage.php?name=${encodeURIComponent(startpos)}`;
        // //   console.log("url:",url);

        //  // window.location.href = url; // Redirect with GET parameter





        // if ($mode=='first')
        //         // #__regn_bilagsarter?  return;
        //         jQuery.ajax({
        //             type: "POST",
        //             url: "index.php?option=com_regn&task=registrering.regblock",
        //             data: ({
        //                 mode: mode
        //             }),
        //             cache: false,
        //             success: function (response) {
        //                 //                    console.log(response);
        //                 document.getElementById("btn_slett").disabled = true;
        //                 document.getElementById("myForm").submit();
        //                 location.reload();
        //                 //      alert("Siste post ble slettet.");
        //             }
        //         });
    }

    function f_ref(v) {

        document.getElementById("btn_slett").disabled = false;
        //     console.log('f_ref ref ' + v);
        slettknapp_id = v;
    }

    function slett() {
        //    const id = await idclick();
        //console.log("slett1 " + slettknapp_id);

        // #__regn_bilagsarter?  return;
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.slett",
            data: ({
                id: slettknapp_id
            }),
            cache: false,
            success: function(response) {
                //                    console.log(response);
                document.getElementById("btn_slett").disabled = true;
                location.reload();
                //      alert("Siste post ble slettet.");
            }
        });

    }

    function sjekk_bokstaver(inp) {
        var b = true;
        if (inp.length < 3)
            return false;
        b = inp[0].toLowerCase() != inp[0].toUpperCase();
        b = inp[1].toLowerCase() != inp[1].toUpperCase();
        b = inp[2].toLowerCase() != inp[2].toUpperCase();

        return b;
    }

    function endre_ar() {
        console.log("endre_ar ");
        let ar = document.getElementById("valg_ar").value;
        document.cookie = "regnskapsar=" + ar;
        const currentUrl = window.location.href;
        let pos = currentUrl.indexOf("&regnskapsar");
        if (pos == -1) {
            //           console.log('url: ' + currentUrl + "&regnskapsar=" + ar);
            location.replace(currentUrl + "&regnskapsar=" + ar)
        } else {
            //           console.log(currentUrl.substring(0, i));
            location.replace(currentUrl + "&regnskapsar=" + ar)
        }


        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.endre_ar",
            data: ({
                ar: ar
            }),
            cache: false,
            success: function(tekst) {
                //                  console.log('updatefield tekst: ' + tekst);
                // location.reload();
                window.location.reload(true);

            }
        })

    }

    function f_modus(i) {
        const currentUrl = window.location.href;
        //    console.log(currentUrl + "  modus: " + i);
        let pos = currentUrl.indexOf("&modus");
        let modus = document.getElementById("modus").value;
        //   console.log('pos: ' + pos + '  modus: ' + modus);
        if (pos == -1) {
            //      console.log('url: ' + currentUrl + "&modus=" + modus);
            location.replace(currentUrl + "&modus=" + modus);
        } else {
            //      console.log(currentUrl.substring(0, i));
            location.replace(currentUrl + "&modus=" + modus)
        }

    }

    function updatefield1(id1) {
        console.log("updatefield1 " + id1);




    }

    function updatefield(id1) {
        //  location.reload();
        //  return
        console.log("updatefield: ", id1);
        //  document.getElementById("button"+id1).style.display =  "none"  ;//      "inline-block";
        document.getElementById("button" + id1).style.display = "none";
        ref = id1;
        //     var ref = document.getElementById(id1).value;
        var bilagsart = document.getElementById('bilagsart' + id1).value;
        //   var bilag = document.getElementById('bilag' + id1).value;
        var dato = document.getElementById('dato' + id1).value;
        var debet = document.getElementById('debet' + id1).value;
        var kredit = document.getElementById('kredit' + id1).value;
        var belop = document.getElementById('belop' + id1).value;
        var tekst1 = document.getElementById('tekst' + id1).value;
        console.log(bilagsart);
        console.log(dato);
        console.log(debet);
        console.log(kredit);

        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.updatefield",
            //     url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "updatefield",
                ref: ref,
                //           bilag: bilag,
                bilagsart: bilagsart,
                dato: dato,
                debet: debet,
                kredit: kredit,
                belop: belop.replace(',', '.'),
                tekst: tekst1
            }),
            cache: false,
            success: function(tekst) {
                //                  console.log('updatefield tekst: ' + tekst);
                //   location.reload();
            }
        })
        //  window.location.reload();
    }

    function belop(mode) {
        var kto = document.getElementById(5).value;
        var dato = document.getElementById(id_dato).value;
        var ent = event.key;
        var b = false;
        console.log("belop: " + kto + ' ent: ' + ent + ' dato: ' + dato + ' modus: ' + mode);

        //  kto = kto + ent;
        //       console.log('belop1: ' + kto + ' substring: ' + kto.substring(0, 3));
        if (sjekk_bokstaver(kto.substring(0, 3))) mode = 'valuta';
        else mode = 'standard';
        //if (ent == 'Enter')
        //       console.log('belop2: ' + kto+ ' (kto.length == 3): '+(kto.length == 3)+' sjekk_bokstaver(kto):'+sjekk_bokstaver(kto)
        //      +' ((kto.length == 3) &&  sjekk_bokstaver(kto)): '+((kto.length == 3) &&  sjekk_bokstaver(kto)));
        b = ((kto.length == 3) && sjekk_bokstaver(kto.substring(0, 3)))
        if (b == true) {
            //          console.log('belop3: ' + kto.substring(0, 3).toUpperCase());
            kto = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
            fra = kto.substring(0, 3).toUpperCase(); // + kto.substring(5);
            //           console.log('fra ' + fra);
            document.getElementById(5).value = kto + ' ';

        }

        if (ent != 'Enter')
            kto = kto + ent;
        var bel1 = kto.substring(4);
        var bel = 100;
        /*
                  var bel= <?php $fra = '+fra+';
                            echo currency($fra, 'NOK'); ?>;//kto.substring(4);
        //    console.log('belop3a: ' + bel + ' : ' + bel1);
        bel = bel * bel1;
             //   console.log('belop3b: ' + bel);
                               */
        //   console.log(kto + ' ent: ' + ent + ' mode: ' + mode);
        if (ent == 'Enter') {
            if (mode == 'valuta') {
                //       console.log('retur videre..');
                //bel1=bel1.replace(',','.');
                jQuery.ajax({
                    type: "POST",
                    url: "/components/com_regn/views/Registrering/tmpl/update.php",
                    //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                    data: ({
                        mode: "currency",
                        inn: fra,
                        ut: 'NOK',
                        belop: bel1.replace(',', '.')
                    }),
                    cache: false,
                    success: function(tekst) {
                        //    console.log('tekst currency: ' + tekst + " kto: " + kto);
                        bel = tekst;
                        document.getElementById(5).value = bel; //.replace('.',',');
                        //    console.log('enter');
                        console.log('belop7: ' + bel);
                        bel = bel.replace(".", ",");
                        //  document.getElementById(5).value=bel;
                        //  document.getElementById(5).value=kto.substring(4);
                        document.getElementById("val").value = kto;
                        document.getElementById("val").style.textAlign = "right";
                    }
                });
            }
            document.getElementById(5).style.textAlign = "right";
            document.getElementById(id_tekst).focus();
            //console.log(document.getElementById(5).value);
        }

    }

    function f_hent_siste_trans(diff) {
        //      console.log("f_hent_siste_trans");
        jQuery.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "sistetrans"
            }),
            cache: false,
            success: function(tekst) {
                //console.log(tekst);
                let obj4 = JSON.parse(tekst);
                // console.log(tekst);
                // console.log(obj4[0]);
                // console.log(obj4[0].debet);
                document.getElementById("2").value = obj4[0].Dato;
                //document.getElementById("3").value=obj4[0].debet;
                document.getElementById("4").value = obj4[0].kredit;
                document.getElementById("5").value = obj4[0].belop;
                document.getElementById("6").value = obj4[0].tekst;
                document.getElementById("4").focus();
            }
        })
    }

    // f_hent_siste_trans();

    async function hent_kto1(kto, i) { // henter ktoinfo ved  å klikke på liste
        console.log('hent_kto1', kto, i);
        var dato = document.getElementById(id_dato).value;
        console.log('dato1 |', dato, '|');
        dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        const date = new Date(dato);
        const year = date.getFullYear();
        const month = date.getMonth() + 1;

        if (dato > '')
            dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
        console.log('dato2 ', dato, month, date);
        var eventkey = event.key;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        // console.log("debet hent_kto1  " + i + ' : ' + kto + ' : ' + dato + ' enterkey: ' + eventkey);
        return new Promise((resolve, reject) => {
            $.ajax({
                //      jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.finn_kto",
                //               url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "ktoinfo",
                    kto: kto,
                    ar: year,
                    per: month
                    ///   dato: dato
                }),
                cache: false,
                success: function(tekst) {
                    //         console.log('tekst hent_kto1: ' + tekst);

                }
            })

        })
    }

    function hent_kkto1(kto, i) {
        //         console.log("kredit hent_kkto1  " + kto + '  ' + i);
        var dato = document.getElementById("2").value;
        var dato = document.getElementById(id_dato).value;
        // console.log('dato1 ', dato);
        dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
        // console.log('dato2 ', dato);

        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });


        return new Promise((resolve, reject) => {
            $.ajax({
                //     jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "ktoinfo",
                    kto: kto,
                    dato: dato
                }),
                cache: false,
                success: function(tekst) {


                }
            })
        })
    }

    function hent_kto(arg) {
        console.log('start hent_kto');
        var dato = document.getElementById(2).value;
        dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        const date = new Date(dato);
        const year = date.getFullYear();
        const month = date.getMonth() + 1;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        console.log('dato: ', dato, year, month);
        kto = arg;
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.finn_kto",
            data: ({
                kto: kto,
                per: month,
                ar: year
            }),
            cache: false,
            success: function(tekst) {
                //     console.log('retur: |', tekst, '!');
                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';
                if (tekst) {
                    obj2 = JSON.parse(tekst);
                    if (isJsonArray(tekst)) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr +
                            ')" ></td></tr>';
                    } else {
                        let disp = obj2.budsjett - obj2.belop;
                        //          document.getElementById("id_debet").value=obj2.Ktonr;

                        console.log(1, obj2.Ktonr);
                        disp = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(disp);
                        const budsjett = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.budsjett);
                        const hittil = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.hittil);

                        // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                        //     budsjett + '</td></tr>' +
                        //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                        //     hittil + '</td></td>' +
                        //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                        if (obj2.brukt_periode)
                            gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                        else
                            gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>';

                    }
                    gg = gg + '</table>';
                    document.getElementById("db").innerHTML = gg;
                }
            }
        })

        console.log('start2 hent_kto');
        //       ElementById(4).value;
        //   console.log('kredit: ', k);
        if (document.getElementById(id_kredit).value == '')
            finn_kkto(0);
        console.log('start3 hent_kto');
        document.getElementById(id_debet).value = kto;
        document.getElementById(id_kredit).focus();
    }

    function hent_kkto(arg) {
        console.log('start hent_kto');
        var dato = document.getElementById(2).value;
        dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        const date = new Date(dato);
        const year = date.getFullYear();
        const month = date.getMonth() + 1;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        console.log('dato: ', dato, year, month);
        kto = arg;
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.finn_kto",
            data: ({
                kto: kto,
                per: month,
                ar: year
            }),
            cache: false,
            success: function(tekst) {
                //     console.log('retur: |', tekst, '!');
                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Tekst</th><th style="text-align:left; width:150px; ">Info</th></tr><tr>';
                if (tekst) {
                    obj2 = JSON.parse(tekst);
                    if (isJsonArray(tekst)) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr +
                            ')" ></td></tr>';
                    } else {
                        let disp = obj2.budsjett - obj2.belop;
                        //          document.getElementById("id_debet").value=obj2.Ktonr;

                        console.log(1, obj2.Ktonr);
                        disp = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(disp);
                        const budsjett = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.budsjett);
                        const hittil = new Intl.NumberFormat('nb-NO', {
                            style: 'currency',
                            currency: 'NOK'
                        }).format(obj2.hittil);

                        // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                        //     budsjett + '</td></tr>' +
                        //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                        //     hittil + '</td></td>' +
                        //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                        if (obj2.brukt_periode)
                            gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                        else
                            gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                            ')" ></td></tr>';

                    }
                    gg = gg + '</table>';
                    document.getElementById("kr").innerHTML = gg;
                }
            }
        })

        console.log('start2 hent_kto');
        //       ElementById(4).value;
        //   console.log('kredit: ', k);
        if (document.getElementById(id_kredit).value == '')
            finn_kkto(0);
        console.log('start3 hent_kto');
        document.getElementById(id_kredit).value = kto;
        document.getElementById(id_belop).focus();
    }

    function hent_kkto_bk1(kto) {
        //   var art = document.getElementById(1).value;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        //  let kto = document.getElementById(id_kredit).value;
        console.log('hent_kkto ', kto, );
        var dato = document.getElementById(2).value;
        let date = 0;
        let year = 0;
        let month = 0;

        // if ((dato > '') && (dato != '..')) {
        //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        //     date = new Date(dato);
        //     year = date.getFullYear();
        //     month = date.getMonth() + 1;
        // }
        day = dato.substring(0, 2);
        month = dato.substring(3, 5);
        year = dato.substring(6.9);

        // const date = 0;
        // const year = 0;
        // const month = 0;

        // if ((dato > '') && (dato != '..')) {
        //     if (dato[2] == ".")
        //         dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
        //         const  date2 = new Date(dato); // YYYY-MM-DD format
        //     const year2 = date2.getFullYear(); // Get the year
        //     const month2 = date2.getMonth() + 1; // Get the month (0-based, so add 1)
        //     const day2 = date2.getDate(); // Get the day
        // }

        // year=year2;
        // month=month2;

        console.log('dato: ', dato, year, month);
        // console.log('hent_kto: ' + arg);
        //  kto = arg;
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.finn_kto",
            data: ({
                kto: kto,
                per: month,
                ar: year
            }),
            cache: false,
            success: function(tekst) {
                console.log(tekst);
                obj2 = JSON.parse(tekst);

                if (isJsonArray(tekst)) {
                    gg = gg +
                        '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr + ')" ></td></tr>';
                } else {

                    //   console.log('tekst', tekst);
                    obj2 = JSON.parse(tekst);
                    let disp = obj2.belop - obj2.budsjett;
                    disp = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(disp);
                    const budsjett = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.budsjett);
                    const hittil = new Intl.NumberFormat('nb-NO', {
                        style: 'currency',
                        currency: 'NOK'
                    }).format(obj2.hittil);

                    var gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';
                    //  onkeydown = "hent_kto(id)"

                    if (obj2.brukt_periode)
                        gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr + ')" ></td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                        '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                        '</td></tr>' +
                        //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                        '</td></tr>' +
                        '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                        '<td style="text-align:right;">' + nokpenger.format(obj2.disponibelt) +
                        '</td></tr></table>';
                    else
                        gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr + ')"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                        'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr + ')" ></td></tr>';
                }
                gg = gg + '</table>';
                console.log('KKTO RET: ', gg);
                //   console.log(gg);
                document.getElementById("kr").innerHTML = gg;
                console.log('kreditkto: ', document.getElementById(id_kredit).value);
                document.getElementById(id_kredit).value = obj2.ktonr;
            }
        })

        document.getElementById(id_belop).focus();
    }

    function hent_kkto_bk($i) {
        //   var art = document.getElementById(1).value;
        //          console.log('hent_kkto: ' + $i);
        document.getElementById(id_kredit).value = $i;
        //       document.getElementById("333").innerHTML = "";
        //  document.getElementById("2infokto").value = obj2.Navn;
        //  document.getElementById("2info").value = obj2.Navn;
        document.getElementById("kbudsjett").innerHTML = "Budsjett:";
        document.getElementById("khittil").innerHTML = "Hittil i år:";
        document.getElementById("kisponibekt").innerHTML = "Disponibelt";

        document.getElementById(id_tekst).focus();
    }

    function sjekk_trans(id) {
        //                                     function selectOption1() {
        //           console.log('sjekk_trans');
        var dato = document.getElementById(2).value;
        var belop = document.getElementById(5).value;
        //    console.log('sjekk_trans '+dato+'   '+belop );

        return new Promise((resolve, reject) => {
            $.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "sjekk_trans",
                    dato: dato,
                    belop: belop
                }),
                cache: false,
                error: function(error) {
                    reject(error);
                },
                success: function(tekst) {
                    console.log('sjekk_trans tekst1: ' + tekst);
                    if (tekst == 'ukjent')
                        resolve(tekst)
                    else {
                        const obj5 = JSON.parse(tekst);
                        //     console.log('trans obj '+obj5.length);
                        //           console.log(obj5);
                        resolve(obj5);
                    }
                }

            })
        })
    }

    function sjekk_hist(id) {
        //                                     function selectOption1() {
        //             console.log('sjekk_trans');
        var dato = document.getElementById(2).value;
        var belop = document.getElementById(5).value;
        //  console.log('sjekk_trans '+dato+'   '+belop );

        return new Promise((resolve, reject) => {
            $.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "sjekk_hist",
                    dato: dato,
                    belop: belop
                }),
                cache: false,
                error: function(error) {
                    reject(error);
                },
                success: function(tekst) {
                    //            console.log('sjekk_hist tekst: '+tekst);
                    if (tekst == 'ukjent')
                        resolve(tekst)
                    else {
                        obj5 = JSON.parse(tekst);
                        resolve(obj5);
                    }


                }

            })
        })
    }

    async function UpdateRecord2(ref, bilagsnr, buntnr, mode) {
        //        async function resultat() {
        //             console.log('UpdateRecord: ');



        const p = await sjekk_trans();
        //           console.log('p: '+p);
        const v = await sjekk_hist();
        //     console.log('v: '+v);
        //    console.log('resultat ' + v);
        if (p == 'ukjent' && v == 'ukjent') {
            // console.log('kaller updatrecord ' + ref + ' ' + bilagsnr + '  ' + buntnr + '  ' + mode);
            //              const u= await UpdateRecord1(ref, bilagsnr, buntnr, mode);
        }
    }

    function getMessage(p) {
        //              console.log('getMessage '+p[1].Ref);
        var text = "Here your great content of myArray:\n";
        for (var i = 0; i < p.length; i++) {
            text += p[i].Ref + "\n";
        }
    }

    async function UpdateRecord(ref, bilagsnr, buntnr, mode) {
        //   console.log("updateRecord " + ref + " :" + bilagsnr + " :" + buntnr + " :" + mode);
        console.log("envent key: " + event.key, ref, bilagsnr, buntnr, mode);

        let vv = "";

        // if (event.key !== 'Enter') {
        //     document.getElementById(id_tekst).value = "";
        //     vv="";
        //     console.log("UpdateRecord vv etter ikke enter: |" + vv + "| ref: " + ref);
        // } else
        vv = document.getElementById(6).value;
        const bk = vv;
        console.log("UpdateRecord vv før: |" + vv + "|");
        if (vv === undefined)
            return;
        console.log("UpdateRecord vv: |" + vv + "| ref: " + ref, bk);
        let sistepost = <?php echo $sistepost ?>;

        if ((vv == ' ') || ((vv == '') && (event.key == ' '))) {
            vv = sistepost['Tekst']; //.trim();
            document.getElementById(id_tekst).value = vv;
            console.log('siste post: ', sistepost);

        }
        if (event.key != 'Enter')
            var ref = document.getElementById("ref").value



        const eventkey = event.key;
        // console.log("UpdateRecord |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|");

        // if ((vv == '') && (event.key == 'Enter')) {
        //     const f = await hent_forrige(ref - 1);
        //     console.log('f');
        //     console.log(f);
        //     console.log(f[0].tekst);
        //     document.getElementById(6).value = f[0].tekst;
        //     //     document.getElementById(5).focus();
        //     //    return;
        // }

        var dato = document.getElementById(id_dato).value;
        // console.log('updaterecord dato: ', dato);
        var bilagsart = document.getElementById(1).value;
        var debet = document.getElementById(3).value;
        var kredit = document.getElementById(4).value;
        var belop = document.getElementById(5).value;
        let valuta = 0;
        if (document.getElementById("val"))
            valuta = document.getElementById("val").value;

        //    else var valuta = 0;
        var tekst = document.getElementById(6).value;

        var v1 = event.key == 'Enter';
        // console.log('før dato: ', dato[0], dato[2], dato[4]);
        if (dato[2] == '-')
            dato = dato.substring(6, 10) + '-' + dato.substring(3, 5) + '-' + dato.substring(0, 2);
        // console.log('updaterecord dato: ', dato);


        if (event.key == 'Enter') {
            // console.log(tekst + '  ' + event.key + '   ' + v1);

            if (valuta == '') valuta = 0;
            //       console.log('val: ' + valuta);
            if (dato == '') {
                alert('feil i dato');
                document.getElementById(2).focus();
                return; //exit;
            }
            if (debet == '' && kredit == '') {
                alert('feil i konto');
                if (debet == '')
                    document.getElementById(3).focus();
                else if (kredit == '')
                    document.getElementById(4).focus();
                return;
            }
            if (belop == 0) {
                alert('feil i belop');
                document.getElementById(5).focus();
                return;
            }
            //console.log('dato1 '+dato);
            if ((dato[2] == "-") && (dato[5] == "-")) {
                var dato = dato.substring(6, 10) + "-" + dato.substring(3, 5) + "-" + dato.substring(0, 2);
            };
            //onsole.log('dato2 '+dato);
            //               alert("ggg " + dato[2] + " : " + dato[5]);
            //    alert("før oppdatering " + dato+ 'event.key: '+event.key);
            if (eventkey == 'Enter') {
                //              console.log("prossess..");


                const p = await sjekk_trans();
                console.log('p: ', p.length);
                const v = await sjekk_hist();
                console.log('v: ', v);


                //     console.log('# trans: '+p.length);
                //    console.log('# hist: '+v.length);
                //console.log('datopos: '+dato[4]+'  '+dato[7]);

                var text = '';
                if (p.length != 0) {
                    text = p.length + ' poster finnes i transreg fra før \n';
                    for (var i = 0; i < p.length; i++) {
                        text += p[i].Ref + '  ' + p[i].Dato + '  ' + p[i].belop + '  ' + p[i].bilag + "\n";
                    };
                }

                if (v.length != 0) {
                    text += v.length + ' poster finnes  i hist fra før \n';
                    for (var i = 0; i < v.length; i++) {
                        text += v[i].ref + '  ' + v[i].Dato + '  ' + v[i].belop + '  ' + v[i].Bilag + "\n";
                    };
                }

                if (v.length != 0 || p.length != 0)
                    alert(text);

                //alert(+p.length+' poster finnes fra før \n'; for (let i=0;i<p.length;i++) {p[i].Ref+' Bilag: '+p[i].bilag+' Beløp: '+p.belop+' Dato: '+p.dato);




                jQuery.ajax({
                    //                return new Promise((resolve, reject) => {
                    //                 $.ajax({
                    type: "POST",
                    url: "index.php?option=com_regn&task=registrering.oppdater",
                    //           url: "/components/com_regn/views/Registrering/tmpl/update.php",
                    //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                    data: ({
                        //        mode: "oppdater",
                        ref: ref,
                        bilagsart: bilagsart,
                        bilagsnr: bilagsnr,
                        buntnr: buntnr,
                        dato: dato,
                        debet: debet,
                        kredit: kredit,
                        belop: belop,
                        valuta: valuta,
                        tekst: tekst
                    }),
                    cache: false,
                    success: function(tekst) {
                        //console.log('dato3: '+dato);
                        //    console.log('valuta: ' + valuta);
                        console.log(tekst)
                        //               alert("stop");
                        //                  console.log("Record successfully updated ");
                        //  location.reload();
                        //   var obj2 = JSON.parse(tekst);
                        //     console.log(obj2);
                        //             console.log(tekst);
                        //             resolve(tekst);
                        //             alert("Record successfully updated" + tekst);
                    }
                });


                //    location.reload();
                //  window.location.reload();
            }
            window.location.reload();
            //#__regn_kto?
            //  list_art();

            //     }

            document.getElementById(1).focus();
            //   alert("ferdig");

        }

    }
    /*
    function displayCommits() {
        console.log("Start displayCommits..");
                try {
                    const fart = await fart();
                    console.log(fart);
                } catch (err) {
                    console.log('Error', err.message);
                }
                console.log("End displayCommits..");
            }

            displayCommits();

    obj1={};

    */

    function oppdater_hist() {
        console.log('oppdater hist');
        jQuery.ajax({
            type: "POST",
            //    url: "/components/com_regn/views/Registrering/tmpl/update.php",
            url: "index.php?option=com_regn&task=registrering.oppdater_hist",
            data: ({
                mode: "oppdater_hist"
            }),
            cache: false,
            success: function(tekst) {
                //         console.log(tekst);
                //window.
                location.reload();
            }
        })
    }

    function isJsonString(str) {
        try {
            JSON.parse(str);
            return true;
        } catch (e) {
            return false;
        }
    }

    function isJsonArray(str) {
        try {
            const parsed = JSON.parse(str);
            return Array.isArray(parsed);
        } catch (e) {
            return false;
        }
    }

    async function finn_kto(i) { //i=0: onclick, i=1: onchange

        let gg = '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0">' +
            '<tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';

        if (event.key == "Enter") {
            // if (i==1) {
            if (document.getElementById(id_kredit).value == '')
                finn_kkto(1);
            document.getElementById(id_kredit).focus();
            return;
            //  }
        }
        var kto = document.getElementById(3).value;
        var dato = document.getElementById(2).value;

        console.log("finn_kto " + i, event.key, kto, dato);

        let sistepost = <?php echo $sistepost ?>;
        console.log('sistepost', sistepost);
        console.log('sistepost dato', sistepost["Dato"]);

        var d = '0';
        var month = '0';
        var year = '0';
        var day = '0';

        // if (dato > '') {
        //     d = new Date();
        //     console.log(d,dato);
        //     d=dato;
        //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        day = dato.substring(0, 2);
        month = dato.substring(3, 5);
        year = dato.substring(6.9);
        //     console.log('dato5: ',dato);
        //     month = d.getMonth() + 1;
        //     day = d.getDate();
        //     year = d.getFullYear();
        //     if (month < 10) month = '0' + month;
        //     if (day < 10) day = '0' + day;
        //     dato = day + '.' + month + '.' + year;
        //     document.getElementById(2).value = dato;
        //     console.log('hentet dato: |', dato, '|');
        // }
        console.log('konv dato:|', dato, '|', year, '|', month, '|', day, '|');

        // dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        // const date = new Date(dato);
        // const year = date.getFullYear();
        // const month = date.getMonth() + 1;
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });
        console.log('kto: |', kto, '|');
        if (event.key != undefined)
            kto = kto + event.key;
        var eventkey = event.key;
        // console.log('kto: ', kto);


        if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
            kto = sistepost['debet'];
            document.getElementById(3).value = kto;
            console.log('kto: |', kto, '|siste post: ', sistepost);
        }

        console.log('dato: ', dato, year, month);
        if (i == 0) {
            document.getElementById(3).value = '';
            kto = '';
        }
        // if (kto === undefined)
        //     kto = '';
        // if (event.key === undefined)
        //     event.key = '';

        console.log('kto: ', kto, event.key);
        //    if (event.key == 'Enter')
        {
            console.log('kto enter: ', kto);

            jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.finn_kto",
                data: ({
                    kto: kto,
                    per: month,
                    ar: year
                }),
                cache: false,
                success: function(tekst) {
                    //        console.log('tekst', tekst);
                    let obj2 = JSON.parse(tekst);
                    console.log(obj2);
                    console.log('array: ', Array.isArray(obj2));
                    //    console.log('finn_kto retur: |', tekst, '|');

                    if (tekst) {
                        //        console.log("pass");
                        let obj2 = JSON.parse(tekst);

                        console.log('finn_kto obj2: ', obj2);
                        if (obj2)
                            count = Object.keys(obj2).length
                        else
                            console.log('obj2 tom');


                        //     obj2 = JSON.parse(tekst);
                        // console.log('finn_kto objA: ', obj2);
                        // if (isJsonArray(tekst)) {
                        //     console.log('finn_kto objB: ', obj2.length);
                        //     for (let i = 0; i < obj2.length; i++) {
                        //         gg = gg +
                        //             '<tr> <td style="text-align:right; border-width:0px; " >  <input type="text" style="text-align:right; border-width:0px;" ' +
                        //             'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                        //             ' <td style="text-align:left; border-width:0px; " ><input type="text"  style="text-align:left; border-width:0px;" ' +
                        //             'id="' + i + 'kk" value="' + $obj[i].Navn + '" onclick="hent_kto(' + $obj[i].Ktonr + ')" ></td></tr>';
                        //     }
                        // } else {
                        //     console.log('finn_kto objC: ', obj2.brukt_periode);
                        //    // const obj2 = JSON.parse(tekst);
                        //     if (obj2.brukt_periode)
                        //         gg = gg +
                        //             '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                        //             'id="oo" value="' + obj2.konto + '"  onclick="hent_kto(' + obj2.konto + ')"></td>' +
                        //             ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        //             'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.konto + ')" ></td></tr>' +
                        //             '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                        //             '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                        //             '</td></tr>' +
                        //             //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                        //             '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                        //             '<td  style="text-align:right;" >' + nokpenger.format(obj2.budsjett_periode) + '</td></tr>';

                        //     gg = gg + '</table>';
                        //     console.log(gg);
                        //     document.getElementById("db").innerHTML = gg;
                        //     //      console.log(gg);
                        // document.getElementById("db").innerHTML = gg;

                        // //                        console.log('retur: |', tekst, '|');







                        let gg =
                            '<table  style=" margin-left: 20px;" border="0"  cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:100px; ">Navn</th></tr><tr>';

                        if (Array.isArray(obj2)) {
                            console.log(gg);
                            if (tekst) {

                                // gg = gg +
                                //     '<tr> <td><input type="text"  style="text-align:right; border-width:1px;  width:150px; padding: 0px 10px 0px 0px;"' +
                                //     'id="oo" value="' + obj2.Ktonr + '"  onclick="hent_kto(' + obj2.Ktonr + ')"></td>' +
                                //     ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                                //     'id="kk" value="' + obj2.Navn + '" onclick="hent_kto(' + obj2.Ktonr + ')" ></td></tr>';

                                console.log(gg);
                                if (!(obj2.budsjett_periode)) {
                                    if (isJsonArray(tekst)) {
                                        for (let i = 0; i < obj2.length; i++) {
                                            gg = gg +
                                                '<tr></tr><tr> <td style="text-align:right; border-width:0px; " >  <input type="text" style="text-align:right; border-width:0px;" ' +
                                                'id="' + i + 'oo" value="' + obj2[i].Ktonr +
                                                '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i +
                                                ')"></td>' +
                                                ' <td style="text-align:left; border-width:0px; " ><input type="text"  style="text-align:left; border-width:0px;" ' +
                                                'id="' + i + 'kk" value="' + obj2[i].Navn +
                                                '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';
                                            //   '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                                            //         'id="' + i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto(' + obj2[i].Ktonr + ',' + i + ')"></td>' +
                                            //         ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                                            //         'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].Ktonr + ')" ></td></tr>';

                                        }
                                    }
                                }
                            }
                            document.getElementById("db").innerHTML = gg;
                        } else {
                            let disp = new Intl.NumberFormat('nb-NO', {
                                style: 'currency',
                                currency: 'NOK'
                            }).format(obj2.disponibelt);

                            const budsjett = new Intl.NumberFormat('nb-NO', {
                                style: 'currency',
                                currency: 'NOK'
                            }).format(obj2.budsjett_periode);

                            const hittil = new Intl.NumberFormat('nb-NO', {
                                style: 'currency',
                                currency: 'NOK'
                            }).format(obj2.hittil_brukt);

                            console.log('disp: ', disp);

                            console.log('obj2 single: ', disp, budsjett, hittil);
                            if (obj2.brukt_periode)
                                gg = gg +
                                '<tr> <td><input type="text"  style="text-align:right; border-width:0px;  width:250px; padding: 0px 10px 0px 0px;"' +
                                'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr +
                                ')"></td>' +
                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                                'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                                ')" ></td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                                '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                                '</td></tr>' +
                                //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                                '</td></tr></table>';
                            else
                                gg = gg +
                                '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                                'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kto(' + obj2.ktonr +
                                ')"></td>' +
                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                                'id="kk" value="' + obj2.navn + '" onclick="hent_kto(' + obj2.ktonr +
                                ')" ></td></tr>';
                            gg = gg + '</table>';
                            //       document.getElementById("db").innerHTML = gg;
                            // gg = gg + '<tr><td style="text-align:right; border-width:0px; width:100px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td  style="text-align:right;">' +
                            //     budsjett + '</td></tr>' +
                            //     '<td style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;">Hittil: </td><td  style="text-align:right; ">' +
                            //     hittil + '</td></td>' +
                            //     '<tr><td style="text-align:right; border-width:0px;  width:100px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            //     '<td  style="text-align:right;">' + disp + '</td></tr></table>';

                            // }
                            // console.log('gg:', gg);

                            //        document.getElementById("db").innerHTML = gg;
                            // const amount = 1234567.89;
                            // const
                            //     //  formatted = new Intl.NumberFormat('en-US', {
                            //     //     style: 'currency',
                            //     //     currency: 'USD'
                            //     // }).format(amount);
                            //     formatted = new Intl.NumberFormat('nb-NO', {
                            //         style: 'currency',
                            //         currency: 'NOK'
                            //     }).format(amount);
                            // console.log(formatted); // Output: $1,234,567.89



                        }
                        gg = gg + '</table>';
                        //        document.getElementById("db").innerHTML = gg;
                        //      console.log(gg);
                        document.getElementById("db").innerHTML = gg;
                    }
                }
            });
        }
    }

    async function finn_kkto(arg) { //i=0: onclick, i=1: onchange
        if (event.key == 'Enter') {
            document.getElementById(id_belop).focus();
            return;
        }
        console.log('start finn_kkto');
        if (arg == 0)
            document.getElementById(id_kredit).value = '';;
        var kto = document.getElementById(id_kredit).value;
        var dato = document.getElementById(2).value;
        //    dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        let sistepost = <?php echo $sistepost ?>;
        console.log('sistepost', sistepost);
        console.log('sistepost dato', sistepost["Dato"]);
        var d = '0';
        var month = '0';
        var year = '0';
        var day = '0';

        // if ((dato > '') && (dato != '..')) {
        //     d = new Date();
        //     dato = dato.substring(3, 5) + '.' + dato.substring(0, 2) + '.' + dato.substring(6.9);
        //     month = d.getMonth() + 1;
        //     day = d.getDate();
        //     year = d.getFullYear();
        //     if (month < 10) month = '0' + month;
        //     if (day < 10) day = '0' + day;
        //     dato = day + '.' + month + '.' + year;
        //     document.getElementById(2).value = dato;
        //     console.log('hentet dato: |', dato, '|');
        // }


        month = dato.substring(3, 5)
        day = dato.substring(0, 2)
        year = dato.substring(6.9)

        console.log('dato: ', dato, year, month, kto);
        let nokpenger = new Intl.NumberFormat('no-NB', {
            style: 'currency',
            currency: 'NOK',
        });

        console.log('kto: |', kto, '|');
        if (event.key != undefined)
            kto = kto + event.key;
        var eventkey = event.key;
        // console.log('kto: ', kto);



        if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
            kto = sistepost['kredit']
            console.log('kto: |', kto, '|siste post: ', sistepost);
            document.getElementById(4).value = kto;
            console.log('kto: |', kto, '|siste post: ', sistepost);
        }

        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.finn_kto",
            data: ({
                kto: kto,
                per: month,
                ar: year
            }),
            cache: false,
            success: function(tekst) {

                //   console.log('tekst finn_kkto: |', tekst), '|';
                if (tekst) {
                    let obj2 = JSON.parse(tekst);
                    let gg =
                        '<table  style=" margin-left: 20px; " border="0"  cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    //        if (isJsonArray(tekst)) {
                    if (Array.isArray(obj2)) {
                        for (let i = 0; i < obj2.length; i++) {
                            gg = gg +
                                ' <tr> <td>  <input type="text"  style="width:150px; text-align:right; border-width:0px;" ' +
                                'id="oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto(' + obj2[i]
                                .Ktonr + ',' + i + ')"></td>' +
                                ' <td style="text-align:left; border-width:0px; " ><input type="text"  style=" width:150px; text-align:left; border-width:0px;" ' +
                                'id="kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' + obj2[i].Ktonr +
                                ')" ></td></tr>';
                        }
                    } else {
                        //  let disp = obj2.budsjett - obj2.belop;
                        // disp = new Intl.NumberFormat('nb-NO', {
                        //     style: 'currency',
                        //     currency: 'NOK'
                        // }).format(disp);
                        // const budsjett = new Intl.NumberFormat('nb-NO', {
                        //     style: 'currency',
                        //     currency: 'NOK'
                        // }).format(obj2.budsjett);
                        // const hittil = new Intl.NumberFormat('nb-NO', {
                        //     style: 'currency',
                        //     currency: 'NOK'
                        // }).format(obj2.hittil);

                        if (obj2.brukt_periode) // sjekke om dato er angitt
                            gg = gg +
                            '<tr> <td><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kkto(' + obj2.ktonr +
                            ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kkto(' + obj2.ktonr +
                            ')" ></td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                            '<td  style="text-align:right;" >' + nokpenger.format(obj2.brukt_periode) +
                            '</td></tr>' +
                            //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_periode) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_budsjett) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format(obj2.hittil_brukt) +
                            '</td></tr>' +
                            '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            '<td style="text-align:right;">' + nokpenger.format((obj2.disponibelt)) +
                            '</td></tr></table>';
                        else
                            gg = gg +
                            '<tr> <td ><input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="oo" value="' + obj2.ktonr + '"  onclick="hent_kkto(' + obj2.ktonr +
                            ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" ' +
                            'id="kk" value="' + obj2.navn + '" onclick="hent_kkto(' + obj2.ktonr +
                            ')" ></td></tr>';


                    }
                    gg = gg + '</table>';

                    // sjekker innholdet for debet-kollonnen. Dersom artlisten vises, skiftes den ut. Dersom debetliste vises, droppes debet
                    if (document.getElementById("db").innerHTML.includes("Kunde")) {
                        console.log('fant Kunde');
                        document.getElementById("db").innerHTML = '<table width="320"></table>';
                    }
                    document.getElementById("kr").innerHTML = gg;
                    if (event.key == 'Enter')
                        document.getElementById(id_belop).focus();
                }
            }
        })
    }

    async function finn_kto1(i) { //i=0: onclick, i=1: onchange
        console.log("finn_kto " + i);
        //            if (event.key=="Enter") {
        // if (i==1) {
        //     document.getElementById(id_kredit).focus;
        //     return;
        // }
        var kto = document.getElementById(3).value;
        console.log('kto: |', kto, '|');
        kto = kto + event.key;
        var eventkey = event.key;
        // console.log('kto: ', kto);

        let sistepost = <?php echo $sistepost ?>;
        console.log('siste post: ', sistepost);
        //    console.log('siste post: ', sistepost['debet'], ' kto ', kto, ' kto.length ', kto.length)
        if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
            kto = sistepost['debet'];
            document.getElementById(3).value = kto;
        }
        //      console.log('siste post: ', sistepost['debet'], ' kto ', kto, ' kto.length ', kto.length)
        var ref = document.getElementById("ref").value
        let vv = document.getElementById(3).value;
        // console.log("finn_kto :|" + kto + "| vv:|" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|", ' length: ', kto.length);
        //       if ((vv == '') && (event.key == 'Enter')) {
        if ((event.key == 'Enter')) {
            // const f = await hent_forrige(ref - 1);
            // console.log('f');
            // console.log(f);
            // console.log(f[0].debet);
            // document.getElementById(3).value = f[0].debet;
            // const h = await hent_kto1(f[0].debet);
            // console.log("h");
            // console.log(h);
            // console.log("avsluttet return");
            // // document.getElementById(4).focus();

            if (document.getElementById(4).value == '') {
                document.getElementById(4).focus();
            } else {
                document.getElementById(5).focus();
            };
            return;
        }




        //     console.log('finn_kto: ' + kto + '  ' + i);
        if (i == 0) {
            //    if (kto==undefined)
            kto = 0;
            //   else
            document.getElementById(3).value = "";
        } else if ((kto.substring(0, 4) == '1020') || (kto.substring(0, 5) == 'kunde') || (kto
                .substring(0, 7) == 'debitor')) {
            //        console.log('reskontro debet');
            // console.log("jQuery");
            jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.f_oppdater",
                //        url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "debitorer"
                }),
                cache: false,
                success: function(tekst) {
                    //    console.log(tekst);
                    obj2 = JSON.parse(tekst);
                    // console.log(obj2); // array of objects
                    // console.log(obj2[0]); // object

                    let gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;" >Debet1</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    //      onkeydown = "hent_kto(id)"
                    for (let i = 0; i < obj2.length; i++) {
                        //               for (let i = 1; i < 5; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;"' +
                            'id="' + i + 'oo" value="' + obj2[i].reskontronr + '"  onclick="hent_kto1(' +
                            obj2[i].reskontronr + ',' + i + ')"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                            'id="' + i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i]
                            .reskontronr + ')" ></td></tr>';
                        if (obj2.length == 1) {
                            hent_kto1(obj2[0].reskontronr, i);

                            gg = gg +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Brukt periode: </td>' +
                                '<td  style="text-align:right;" >' + nokpenger.format(obj2.belop) +
                                '</td></tr>' +
                                //`(new Intl.NumberFormat('no-NB').format(obj3.belop))+  '</td></tr>' + //+ obj3.belop.toLocaleString('no-NB', { style: 'currency', currency: 'NOK',})+ '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Budsjett periode: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Hittil Budsjett: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.budsjett_hittil) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:00px; padding: 0px 10px 0px 0px;">Hittil brukt: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format(obj2.hittil) +
                                '</td></tr>' +
                                '<tr><td style="text-align:right; border-width:0px;  padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                '<td style="text-align:right;">' + nokpenger.format((obj2.budsjett_hittil) -
                                    (obj2.hittil)) + '</td></tr></table>';

                            // gg = gg +
                            //     '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                            //     obj2[0].reskontronr + '</td></td>' +
                            //     '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                            //     obj2[0].reskontronr + '</td></td>' +
                            //     '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                            //     '<td >' + obj2[0].reskontronr + '</td></td>';
                        }
                    }
                    gg = gg + '</table>';
                    /*         // document.getElementById("333").innerHTML = gg;*/
                    document.getElementById("db").innerHTML = gg;
                }
            });


        }; // else {
        //        console.log(" null " + kto);

        /*  if (event.key != 'Enter')
                kto = kto + event.key;
            else {
                console.log('finn_kto_subm');
                document.getElementById("333").innerHTML = '';
                /*            document.getElementById("dbudsjett").innerHTML = "Budsjett1";
                document.getElementById("dhittil").innerHTML = "Hittil";
                document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
             * /   console.log('ferdig enter finn:kto_sum');
              */
        if (eventkey == 'Enter') {
            //         console.log("debet ut: "+document.getElementById(3).value);
            // if (document.getElementById(4).value == '1020') {
            //     console.log('reskontro debet');
            // }

            if (document.getElementById(4).value == '') {
                document.getElementById(4).focus();
            } else {
                document.getElementById(5).focus();
            }
        } else {
            //}
            //  kto = 0;
            // console.log("søk alle kto " + kto);
            jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.ktosok",
                //  url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "ktosok",
                    ktosok1: kto
                }),
                cache: false,
                success: function(tekst) {
                    //     console.log("tekst: " + tekst);
                    obj2 = JSON.parse(tekst);
                    // console.log(obj2);
                    // console.log(obj2.length);
                    /*       if (obj2.length == 1) {
                                document.getElementById("dbudsjett").innerHTML = "Budsjett";
                                document.getElementById("dhittil").innerHTML = "Hittil";
                                document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
                            }
                    */
                    let gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;" >Debet</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    //      onkeydown = "hent_kto(id)"
                    for (let i = 0; i < obj2.length; i++) {
                        //               for (let i = 1; i < 5; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;" id="' +
                            i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kto1(' +
                            obj2[i]
                            .Ktonr + ',0)">' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                            i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto1(' +
                            obj2[i].Ktonr +
                            ')" ></td></tr>';
                        if (obj2.length == 1) {
                            hent_kto1(obj2[0].Ktonr);

                            /*    gg = gg +
                                    '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                    obj2[0].Ktonr + '</td></td>' +
                                    '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                    obj2[0].Ktonr + '</td></td>' +
                                    '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                    '<td >' + obj2[0].Ktonr + '</td></td>';
                            */
                        }
                    }
                    gg = gg + '</table>';
                    /*  // document.getElementById("333").innerHTML = gg;*/
                    document.getElementById("db").innerHTML = gg;
                    // document.getElementById("kr").innerHTML = gg;
                    //                  console.log("ferdig ajax");
                }

            })
        }
        // console.log("ferdig finn_kto");
    }

    async function finn_kkto_sok() {
        if (event.key == 'Enter') {
            document.getElementById(id_belop).focus();
            return;
        }
        var kto = document.getElementById(4).value;
        kto = kto + event.key;
        console.log("finn_kkto_sok", kto, event.key);

        let sistepost = <?php echo $sistepost ?>;
        console.log('siste post: ', sistepost['kredit'], ' kto ', kto, ' kto.length ', kto.length)
        if (((kto == '0') || (kto == ' ')) && (kto.length == 1)) {
            kto = sistepost['kredit'];
            document.getElementById(4).value = kto;
        }
        console.log('siste post: ', sistepost['kredit'], ' kto ', kto, ' kto.length ', kto.length)





        console.log(kto);
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.ktosok",
            data: ({
                mode: "ktosok",
                kto: kto
            }),
            cache: false,
            success: function(tekst) {
                console.log('finn_kkto_sok ret: ', tekst);
                obj2 = JSON.parse(tekst);
                console.log(obj2);
                console.log(obj2.length);
                /*        if (obj2.length == 1) {
                            document.getElementById("dbudsjett").innerHTML = "Budsjett";
                            document.getElementById("dhittil").innerHTML = "Hittil";
                            document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
                        }
                */




                let gg =
                    '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                //      onkeydown = "hent_kto(id)"
                for (let i = 0; i < obj2.length; i++) {
                    //               for (let i = 1; i < 5; i++) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;" id="' +
                        i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' + obj2[i].Ktonr +
                        ',1)"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        ' id = "' + i + 'kk" value = "' + obj2[i].Navn + '" onclick = "hent_kkto1(' + obj2[
                            i].Ktonr + ',1)" ></td ></tr > ';

                    if (obj2.length == 1) {
                        hent_kkto1(obj2[0].Ktonr, 1);
                        /*
                                                    gg = gg +
                                                        '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                                        obj2[0].Ktonr + '</td></td>' +
                                                        '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                                        obj2[0].Ktonr + '</td></td>' +
                                                        '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                                        '<td >' + obj2[0].Ktonr + '</td></td>';
                                                        */
                    }
                }
                gg = gg + '</table>';


                $sub = document.getElementById("kr").innerHTML;
                const aa = document.getElementById("db").innerHTML;
                const bb = 'Kunde';
                if (aa.includes(bb))
                    console.log("Fant kunde");
                else console.log("fant ikke kunde");
                document.getElementById("db").innerHTML =
                    '<table style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr>' +
                    '<th style="text-align:right;width:100px; padding: 0px 10px 0px 0px;"  >Debet</th><th style="text-align:left;width:150px; padding: 0px 0px 0px 0px;">Navn</th></tr><tr>';
                document.getElementById("kr").innerHTML = gg;

                if ($sub.substring(0, 6) != '<table') {
                    g1 =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;"' +
                        ' >Debet1</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    document.getElementById("kr").innerHTML = g1;
                };
                document.getElementById("kr").innerHTML = gg;

            }
        })
    }

    async function finn_kkto_bk(i) {

        // console.log('finn_kkto A: ' + i);
        var kto = document.getElementById(4).value;
        kto = 0; //kto + event.key;
        if (kto == 'undefined') kto = 0;
        // console.log("kto: |" + kto + '|  event.key: |' + event.key + '|  |' + kto + event.key + '|');
        var ref = document.getElementById("ref").value;
        let vv1 = document.getElementById(id_belop).value;
        // console.log("finn_kkto |" + i + "| beløp:|" + vv1 + "| event key:|" + event.key + "| ref:|" + ref + "|");
        if (event.key == ' ') {
            if (vv1 == ' ') {
                // console.log("hent forrige");
                const f = await hent_forrige(ref - 1);
                // console.log('f');
                // console.log(f);
                // console.log(f[0].kredit);
                document.getElementById(4).value = f[0].kredit;
                // console.log("await hent_kkto1 " + i);
                const h = await hent_kkto1(f[0].kredit, 5);
                // console.log("ferdig await hent_kkto1 " + i);
                document.getElementById(4).focus();
                return;
            } else {
                // console("back");
                document.getElementById(4).focus();
            }
            return;
        }
        gg = '';

        // console.log("gg  : |" + gg + '|');


        // console.log("iB  : " + i + '  ' + kto);
        jQuery.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "ktosok",
                ktosok1: kto
            }),
            cache: false,
            success: function(tekst) {
                //    console.log(tekst);
                obj2 = JSON.parse(tekst);
                // console.log(obj2);
                // console.log(obj2.length);
                /*        if (obj2.length == 1) {
                            document.getElementById("dbudsjett").innerHTML = "Budsjett";
                            document.getElementById("dhittil").innerHTML = "Hittil";
                            document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
                        }
                */



                let gg =
                    '<table  style=" margin-left: 20px;" border="2" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                //      onkeydown = "hent_kto(id)"
                for (let i = 0; i < obj2.length; i++) {
                    //               for (let i = 1; i < 5; i++) {
                    gg = gg +
                        '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;" id="' +
                        i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' + obj2[i].Ktonr +
                        ',0)"></td>' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" ' +
                        ' id = "' + i + 'kk" value = "' + obj2[i].Navn + '" onclick = "hent_kkto1(' + obj2[
                            i].Ktonr + ',0)" ></td ></tr > ';

                    if (obj2.length == 1) {
                        hent_kkto1(obj2[0].Ktonr, i);
                        /*
                                                    gg = gg +
                                                        '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                                        obj2[0].Ktonr + '</td></td>' +
                                                        '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                                        obj2[0].Ktonr + '</td></td>' +
                                                        '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                                        '<td >' + obj2[0].Ktonr + '</td></td>';
                                                        */
                    }
                }
                gg = gg + '</table>';


                $sub = document.getElementById("kr").innerHTML;
                const aa = document.getElementById("kr").innerHTML;
                const bb = 'Kunde';
                if (aa.includes(bb)) // console.log("Fant kunde");
                    //        else console.log("fant ikke kunde");
                    document.getElementById("db").innerHTML =
                    '<table style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr>' +
                    '<th style="text-align:right;width:100px; padding: 0px 10px 0px 0px;"  >Debet</th><th style="text-align:left;width:150px; padding: 0px 0px 0px 0px;">Navn</th></tr><tr>';
                document.getElementById("kr").innerHTML = gg;

                if ($sub.substring(0, 6) != '<table') {
                    g1 =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;"' +
                        ' >Debet1</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    document.getElementById("kr").innerHTML = g1;
                };
                document.getElementById("kr").innerHTML = gg;


            }

        });

    };

    async function finn() {


        //    console.log("pass |" + i + "| event.key: |" + event.key + "|");


        // var ref = document.getElementById("ref").value
        // let vv = document.getElementById(3).value;
        // console.log("finn_kto |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "|");
        // if ((vv == '') && (event.key == 'Enter')) {
        //     const f = await hent_forrige(ref - 1);
        //     console.log('f');
        //     console.log(f);
        //     console.log(f[0].debet);
        //     document.getElementById(3).value = f[0].debet;
        //     const h = await hent_kto1(f[0].debet);
        //     document.getElementById(5).focus();
        //     return;
        // }
        //   console.log('finn_kkto B: ' + kto + " " + i);
        //  if (i == 0) kto = 0;

        if (i == 0) {
            //    if (kto==undefined)
            kto = 0;
            //   else
            document.getElementById(4).value = "";
        }


        /*  if (event.key != 'Enter')
              kto = kto + event.key;
          else {
              console.log('finn_kto_subm');
              document.getElementById("333").innerHTML = '';
              /*            document.getElementById("dbudsjett").innerHTML = "Budsjett1";
              document.getElementById("dhittil").innerHTML = "Hittil";
              document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
           * /   console.log('ferdig enter finn:kto_sum');
            */
        if (event.key == 'Enter') {
            if (document.getElementById(5).value == '') {

                document.getElementById(5).focus();
            } else {
                document.getElementById(6).focus();
            }
        } else {
            //}
            //    console.log("enter ajax");
            jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "ktosok",
                    ktosok1: kto
                }),
                cache: false,
                success: function(tekst) {
                    //       console.log(tekst);
                    var obj2 = JSON.parse(tekst);
                    // console.log(obj2);
                    // console.log(obj2.length);
                    /*        if (obj2.length == 1) {
                                document.getElementById("dbudsjett").innerHTML = "Budsjett";
                                document.getElementById("dhittil").innerHTML = "Hittil";
                                document.getElementById("ddisponibelt").innerHTML = "Disponibelt";
                            }
                    */




                    let gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:150px; padding: 0px 10px 0px 0px;" >Kredit</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                    //      onkeydown = "hent_kto(id)"
                    for (let i = 0; i < obj2.length; i++) {
                        //               for (let i = 1; i < 5; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;" id="' +
                            i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' +
                            obj2[i]
                            .Ktonr +
                            ',4)">' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                            i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kkto(' +
                            obj2[i].Ktonr +
                            ',4)" ></td></tr>';
                        if (obj2.length == 1) {

                            hent_kkto1(obj2[0].Ktonr, i);
                            /*
                                                        gg = gg +
                                                            '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                                            obj2[0].Ktonr + '</td></td>' +
                                                            '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                                            obj2[0].Ktonr + '</td></td>' +
                                                            '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                                            '<td >' + obj2[0].Ktonr + '</td></td>';
                                                            */
                        }
                    }
                    gg = gg + '</table>';


                    /*

                                        let gg =
                                            '<table  border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" width="150" >Kredit</th><th width="150">Navn</th></tr><tr>';
                                        //      onkeydown = "hent_kkto1(id)"
                                        for (let i = 0; i < obj2.length; i++) {

                    /*
                                    gg = gg +
                                                '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;" id="' +
                                                i + 'oo" value="' + obj2[i].reskontronr + '"  onclick="hent_kto1(' + obj2[i].reskontronr +
                                                ')">' +
                                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:200px; padding: 0px 10px 0px 0px;"  id="' +
                                                i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kto(' + obj2[i].reskontronr +
                                                ')" ></td></tr>';
                                            if (obj2.length == 1) {
                                                hent_kto1(obj2[0].reskontronr);

                                                gg = gg +
                                                    '<tr><td style="text-align:right; border-width:0px; width:150px;  padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                                    obj2[0].reskontronr + '</td></td>' +
                                                    '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                                    obj2[0].reskontronr + '</td></td>' +
                                                    '<tr><td style="text-align:right; border-width:0px;  width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                                    '<td >' + obj2[0].reskontronr + '</td></td>';
                                            }

                    * /


                                            //               for (let i = 1; i < 5; i++) {
                                            gg = gg +
                                                '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;" id="' +
                                                i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' + obj2[i].Ktonr + ')">' +
                                                ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px; padding: 0px 10px 0px 0px;"  id="' +
                                                i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kkto1(' + obj2[i].Ktonr + ')" ></td></tr>';
                                            if (obj2.length == 1) {
                                                gg = gg +
                                                    '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Budsjett: </td><td>' +
                                                    obj2[0].Ktonr + '</td></td>' ;
                                          /*          '<tr><td style="text-align:right; border-width:0px; width:150px;padding: 0px 10px 0px 0px;">Hittil: </td><td >' +
                                                    obj2[0].Ktonr + '</td></td>' +
                                                    '<tr><td style="text-align:right; border-width:0px; width:150px; padding: 0px 10px 0px 0px;">Disponibelt: </td>' +
                                                    '<td >' + obj2[0].Ktonr + '</td></td>';* /
                                            }

                                        }
                                        gg = gg + '</table>';
                                        */
                    $sub = document.getElementById("kr").innerHTML;
                    const aa = document.getElementById("db").innerHTML;
                    const bb = 'Kunde';
                    if (aa.includes(bb)) // console.log("Fant kunde");
                        //        else console.log("fant ikke kunde");
                        document.getElementById("db").innerHTML =
                        '<table style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr>' +
                        '<th style="text-align:right;width:100px; padding: 0px 10px 0px 0px;"  >Debet</th><th style="text-align:left;width:150px; padding: 0px 0px 0px 0px;">Navn</th></tr><tr>';

                    //                    document.getElementById("db").innerHTML = gg;
                    document.getElementById("kr").innerHTML = gg;
                    //   console.log(string.includes(substring));


                    if ($sub.substring(0, 6) != '<table') {
                        // console.log("DDDDDDDDDDDD");
                        //             console.log("g1: |" + document.getElementById("kr").innerHTML + "|");;
                        /*  // document.getElementById("333").innerHTML = gg;*/
                        g1 =
                            '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; width:100px; padding: 0px 10px 0px 0px;"' +
                            ' >Debet1</th><th style="text-align:left; width:150px; ">Navn</th></tr><tr>';
                        document.getElementById("kr").innerHTML = g1;
                    };
                    document.getElementById("kr").innerHTML = gg;
                    //                       const aa=document.getElementById("db").innerHTML;
                    // const bb='Kunde';
                    //    if (aa.includes(bb))
                    //      document.getElementById("db").innerHTML='';
                    //                  document.getElementById("db").innerHTML = gg;
                    // document.getElementById("kr").innerHTML = gg;

                }

            })
        }
        // console.log("ferdig finn_kkto |" + i + '|' + event.key + '|');
        // if (event.key == 'Enter') {
        if (i == 1) {
            // console.log("focus til id_kredit")
            if (event.key == 'Enter')
                document.getElementById(id_belop).focus();
            else
                document.getElementById(id_kredit).focus();
        } else if ((i == 4) && !(event.key == 'Enter'))
            document.getElementById(id_belop).focus();

        //     else if ((i == 1) &&( event.key == 'Enter')
        //         document.getElementById(5).focus();
        //     else
        //      document.getElementById(4).focus();
        // }

    }

    function finn_kkto1(i) {
        var kto = document.getElementById(4).value;
        // console.log('finn_kkto: ' + kto + '  ' + i);
        if (event.key != 'Enter')
            kto = kto + event.key;
        else {
            //         console.log('Enter');
            //      document.getElementById("333").innerHTML = 'aa';
            document.getElementById("dbudsjett").innerHTML = "bb";
            document.getElementById("dhittil").innerHTML = "cc";
            document.getElementById("ddisponibelt").innerHTML = "dd";

            document.getElementById(5).focus();
        }
        jQuery.ajax({
            type: "POST",
            url: "/components/com_regn/views/Registrering/tmpl/update.php",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                mode: "ktosok",
                ktosok1: kto
            }),
            cache: false,
            success: function(tekst) {

                //  console.log(tekst);
                var obj2 = JSON.parse(tekst);
                // console.log(obj2);
                // console.log(obj2.length);
                //       document.getElementById("333").innerHTML = '';
                // document.getElementById("dbudsjett").innerHTML = "";
                // document.getElementById("dhittil").innerHTML = "";
                // document.getElementById("ddisponibelt").innerHTML = "";

                let gg =
                    '<table style=" margin-left: 20px;"  border="0" cellspacing="2" cellpadding="2"><tr><th width="150" >Kredit kto</th><th width="150">Navn</th></tr><tr>';
                onkeydown = "hent_kto(id)"
                for (let i = 0; i < obj2.length; i++) {
                    //               for (let i = 1; i < 5; i++) {
                    if (i == 0) {
                        gg = gg +
                            ' <td >  <input type="text"  style="text-align:right; border-width:0px; width:150px;" id="' +
                            i + 'oo" value="4010"></td>' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px;" id="' +
                            i + 'kk" value="Kost" ></td>';
                    } else
                        gg = gg + '<tr><td width="100"></td><td width="333"></td>';

                    /*                    gg = gg +
                                        ' <td >  <input type="text"  style="text-align:right; border-width:10px; width:50px;" id="' +
                                        i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' + obj2[i].Ktonr +
                                        ')">' +
                                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:200px;" id="' +
                                        i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kkto1(' + obj2[i].Ktonr +
                                        ')" ></td></tr>';
                        */
                    gg = gg +
                        ' <td >  <input type="text"  style="text-align:right; border-width:0px; width:150px;" id="' +
                        i + 'oo" value="' + obj2[i].Ktonr + '"  onclick="hent_kkto1(' + obj2[i]
                        .Ktonr +
                        ',1)">' +
                        ' <td > <input type="text"  style="text-align:left; border-width:0px; width:150px;" id="' +
                        i + 'kk" value="' + obj2[i].Navn + '" onclick="hent_kkto1(' + obj2[i]
                        .Ktonr +
                        ',1)" ></td></tr>';
                }
                gg = gg + '</table>';
                document.getElementById("kr").innerHTML = gg;
            }

        })
    }

    function ggg(ii) {
        // alert(ii);
    }

    function neste(gg) {
        var kto = document.getElementById(4).value;
        //       console.log('neste ' + kto);
        if (event.key == 'Enter')
            document.getElementById("6").focus();
        gg_bk = gg;
        if ((gg == 4) || (gg == 3)) {
            //          console.log("gg1: " + gg);

            jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                data: ({
                    mode: "konto",
                    konto: document.getElementById(gg).value
                }),
                cache: false,
                error: console.log("error"),
                success: function(tekst) {
                    //                console.log(tekst);
                    if (tekst != "ukjent") {
                        var obj2 = JSON.parse(tekst);
                        // console.log(obj2);
                        // console.log("gg_bk: " + gg_bk + " |" + obj2.Ktonr + "|");
                    }
                    /*       if (gg_bk == 3) {
                            document.getElementById("1infokto").value = 'Debet: ' + document.getElementById(
                                3).value
                            if (tekst == "ukjent") {
                                document.getElementById("1info").value = document.getElementById(3).value +
                                    ' finnes ikke'
                                document.getElementById("p1").innerHTML = "";
                            } else {
                                document.getElementById("1info").value = obj2.Navn;
                                document.getElementById("dbudsjett").innerHTML = "Budsjett:";
                                document.getElementById("dhittil").innerHTML = "Hittil i år:";
                                document.getElementById("disponibekt").innerHTML = "DIsponibelt";
                              }
                        } else {
                            document.getElementById("2infokto").value = 'Kredit: ' + document
                                .getElementById(4)
                                .value
                            if (tekst == "ukjent") {
                                document.getElementById("2info").value = document.getElementById(4).value +
                                    ' finnes ikke'
                                document.getElementById("p20").innerHTML = "";
                            } else {
                                document.getElementById("2info").value = obj2.Navn;
                                document.getElementById("p20").innerHTML = "Tilgjengelig<br>Resultat";
                                document.getElementById("budsjett").innerHTML = "Budsjett:";
                                document.getElementById("khittil").innerHTML = "Hittil i år:";
                                document.getElementById("kdisponibekt").innerHTML = "DIsponibelt";
                            }
                        }
                              */
                    //   console.log('kto: '+)
                }
            })
        }
    }
    //    gg = gg + 1;
    // console.log(document.getElementById(gg).value ? true : false);

    // while ((document.getElementById(gg).value ? true : false) && (gg < 6)) {
    //     gg = gg + 1;
    //     console.log(document.getElementById(gg).value);
    // }
    // //    document.getElementById(gg).focus();
    // if (document.getElementById(4).value == '')
    //     document.getElementById(4).focus();
    // else
    //     document.getElementById(5).focus();
    // console.log("neste: " + gg);

    function showErrorAndFocus(message, elementId) {
        // Display the error modal
        const modal = document.getElementById("errorModal");
        const errorMessage = document.getElementById("errorMessage");
        const closeModal = document.getElementById("closeModal");

        if (modal && errorMessage) {
            errorMessage.textContent = message;
            modal.style.display = "block";

            // Close the modal on button click
            closeModal.addEventListener("click", () => {
                modal.style.display = "none";

                // Focus on the specified element
                const element = document.getElementById(elementId);
                if (element) {
                    element.focus();
                } else {
                    console.error(`Element with id "${elementId}" not found.`);
                }
            });
        } else {
            console.error("Error modal or message element not found.");
        }
    }

    function vis_dato(dato) {
        console.log("dato  i vis_dato : ", dato);
        let fdag = dato.substring(8, 10);
        let fmnd = dato.substring(5, 7);
        let far = dato.substring(0, 4);
        console.log("dag: ", fdag, 'mnd: ', fmnd, " ar: ", far);
        //#far = today.substring(6, 10);

        return fdag + '-' + fmnd + '-' + far;

    }

    function revdato(dato) {
        dt = dato.substring(8, 10) + "." + dato.substring(5, 7) + "." + dato.substring(0, 4);
        console.log('revdato', dt)
        return dt;
    }

    function vis_debet(kto) {
        console.log("vis_debet", kto);
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.visdebet",
            cache: false,
            error: console.log("error"),
            success: function(tekst) {
                //       console.log(tekst);
            }
        })
    }

    //     console.log("vis_debet");
    //     jQuery.ajax({
    //         type: "POST",
    //         url: "index.php?option=com_regn&task=registrering.test",
    //    //     url: "option=com_regn&task=registrering.test",
    //         // data: ({
    //         //     kto: kto
    //         // }),
    //         cache: false,
    //         error: console.log("error"),
    //         success: function (tekst) {
    //             document.getElementById("db").innerHTML = "resultatet";
    //         }
    //     })
    // }

    function datokonv4hh(regnskapsar, mode) {
        //    document.getElementById(3).focus;
        console.log(' datokonv4', regnskapsar, mode, event.key);
        let debet = document.getElementById(id_debet).value;
        let kredit = document.getElementById(id_kredit).value;
        let dato = document.getElementById(id_dato).value;
        let belop = document.getElementById(id_belop).value;
        let sistepost = <?php echo $sistepost ?>;
        let sistedato = sistepost["Dato"];
        //  console.log("sistepost: ", sistepost);
        let fdag = sistedato.substring(8, 10);
        let fmnd = sistedato.substring(5, 7);
        let far = sistedato.substring(0, 4);

        vis_debet("4010");
    }

    function datokonv4_11(regnskapsar, mode) {
        //    document.getElementById(3).focus;
        console.log(' datokonv4', regnskapsar, mode, event.key);
        let debet = document.getElementById(id_debet).value;
        let kredit = document.getElementById(id_kredit).value;
        let dato = document.getElementById(id_dato).value;
        let belop = document.getElementById(id_belop).value;
        let sistepost = <?php echo $sistepost ?>;
        let sistedato = sistepost["Dato"];
        //  console.log("sistepost: ", sistepost);
        let fdag = sistedato.substring(8, 10);
        let fmnd = sistedato.substring(5, 7);
        let far = sistedato.substring(0, 4);
        let tt = vis_debet(debet);
        console.log("retur fra vis_debet: ", tt);
        console.log("AAAAAAAAAAAAAAAAAAA dotokonv4 dato:", dato);
        if (!dato) console.log("fant ikke dato");

        if (((dato == ' ') || (event.key == ' ')) && (dato.length < 1)) {
            //  if (dato == " ") {
            dato = revdato(sistedato);
            //    document.getElementById(id_dato).value = dato;
            console.log("siste", dato);
            //  hent_kto(1);

            if (!debet)
                document.getElementById(id_debet).focus();
            else if (!kredit)
                document.getElementById(id_kredit).focus();
            else if (!belop)
                document.getElementById(id_belop).focus();
            else
                document.getElementById(id_tekst).focus();
            // return;
            document.getElementById(id_dato).value = dato;
        }




        // hva skiller feltene, komma eller punktum?


        console.log('debet:', debet, ' kredit:', kredit, ' dato:', dato, ' belop:', belop, "mode: ", mode, "keypressed: ",
            event.key);


        //        console.log("fdag: ", fdag, " fmnd: ", fmnd, " far: ", far);

        if (event.key == "Enter") {
            if (!dato) return;
            let sh = "";
            if (dato.indexOf(",") > 0)
                sh = ",";
            else if (dato.indexOf(".") > 0)
                sh = ".";

            let p = 0;
            let r = 0;
            let s = 0;
            let d = "";
            let m = "";
            let ar = "";
            console.log("fdag: ", fdag, " fmnd: ", fmnd, " far: ", far);
            console.log("enter", dato);
            let dato1 = '';
            if (dato.length <= 2) {
                d = dato;
                if (parseInt(d) < 10) d = "0" + d;
                m = fmnd;
                dato = d + '.' + m + '.' + far;
            } else if (dato.length == 3) {
                console.log("dato if 3", dato)
                p = dato.indexOf(sh);
                d = dato.substring(0, p);
                m = dato.substring(p + 1);
                if ((parseInt(d) < 10) && (d.length == 1)) d = "0" + d;
                if ((parseInt(m) < 10) && (m.length == 1)) m = "0" + m;
                dato1 = d + '.' + m + "." + far;
                console.log("size 3", d, m, dato1);
            } else if (dato.length >= 4) {
                p = dato.indexOf(sh);
                r = dato.indexOf(sh, p + 1);
                if (r != -1) s = dato.indexOf(sh, r + 1);
                else s = -1;
                d = dato.substring(0, p);
                if (r > 0) {
                    m = dato.substring(p + 1, r);
                    ar = dato.substring(r + 1);
                } else m = dato.substring(p + 1);
                if (s > 0) m = dato.substring(r + 1, r);
                //    else m = dato.substring(p + 1);
            }

            const mndr = new Set(["1", "3", "5", "7", "8", "10", "12"]);
            if (mndr.has(m))
                console.log("inside", m);
            if (!mndr.has(m))
                console.log("outside", m);


            if ((parseInt(m) == 2) && (d > 27)) {
                alert("feil dag i dato.\n Dag må være mindre enn 27 i februar\n Skriv i dato på nytt")
                document.getElementById("id_dato").focus();
            } else if ((mndr.has(m)) && (d > 31)) {
                alert("feil dag i dato.\n Dag må være mindre enn 31\n Skriv i dato på nytt")
                document.getElementById("id_dato").focus();
            } else if ((!mndr.has(m)) && (d > 30)) {
                alert("feil dag i dato.\n Dag må være mindre enn 30\n Skriv i dato på nytt")
                document.getElementById("id_dato").focus();
            };

            if ((parseInt(d) < 10) && (d.length == 1)) d = "0" + d;
            if ((parseInt(m) < 10) && (m.length == 1)) m = "0" + m;

            // if (parseInt(d) < 10) d = "0" + d;
            // if (parseInt(m) < 10) m = "0" + m;
            let sluttar = parseInt(far) + 10;
            if ((parseInt(ar) < 1990) || (parseInt(ar) > sluttar)) {
                alert("år   " + ar + "   ugyldig.\n Endre dato.");
                document.getElementById("id_dato").focus();
                return;
            }

            if (ar != "") dato1 = d + '.' + m + "." + ar;
            else
                dato1 = d + '.' + m + "." + far;


            // else if (dato.length == 5) {
            //     let count = 0;   // antall komma
            //     for (let c of dato) {
            //         if (c === ',') count++;
            //     }
            //     p = str.indexOf(","); // første kommam, beregner dag
            //     d = dato.substring(0, p - 1);
            //     if (d < 10) d = "0" + d;

            //     p = str.indexOf(",", p + 1); // neste komma
            //     m = dato.substring(p + 1);
            //     if (m < 10) m = "0" + m;
            //     dato1finn_kkto = d + '.' + "0" + m + "." + far;
            //     console.log("size 5", d, m, dato1);

            // }
            dato = dato1;

            document.getElementById(id_dato).value = dato;
        }
        console.log('debet', debet, 'id-debet', document.getElementById(id_debet).value);
        if (mode == 1)
        // if (event.key == 'Enter') {
        //     if (!document.getElementById(id_debet).value)
        //         document.getElementById(id_debet).focus();
        //     else if (!document.getElementById(id_kredit).value)
        //         document.getElementById(id_kredit).focus();
        //     else if (!document.getElementById(id_belop).value)
        //         document.getElementById(id_belop).focus();
        //     else (!document.getElementById(id_belop).value)
        //     document.getElementById(id_tekst).focus();
        //     return;
        // }
        // if (event.key == 'Enter') 
        {

            hent_kto(debet);
            hent_kkto(kredit);
            if (!debet)
                document.getElementById(id_debet).focus();
            else if (!kredit)
                document.getElementById(id_kredit).focus();
            else if (!belop)
                document.getElementById(id_belop).focus();
            else
                document.getElementById(id_tekst).focus();
            return;
        }
        // hvis tom datofelt og enter key, hent forrige dato og gåttil neste felt
        if ((!dato) && (event.key == 'Enter')) {
            // hent_kto(1);

            console.log("dato finnes ikke");
            console.log("forrige post:", vis_dato(sistedato));
            document.getElementById(id_dato).value = vis_dato(sistedato);
            if (!document.getElementById(id_debet).value)
                document.getElementById(id_debet).focus();
            else if (!document.getElementById(id_kredit).value)
                document.getElementById(id_kredit).focus();
            else if (!document.getElementById(id_belop).value)
                document.getElementById(id_belop).focus();
            return;
        }
    }

    function datokonv4a(regnskapsar, mode) {
        //    document.getElementById(3).focus;
        console.log('datokonv4', regnskapsar, mode);
        let debet = document.getElementById(id_debet).value;
        let kredit = document.getElementById(id_kredit).value;
        let dato = document.getElementById(id_dato).value;
        let belop = document.getElementById(id_belop).value;

        console.log('debet:', debet, ' kredit:', kredit, ' dato:', dato, ' belop:', belop, "mode: ", mode);
        if (mode == 0)
            if (event.key == 'Enter') {
                if (!document.getElementById(id_debet).value)
                    document.getElementById(id_debet).focus();
                else if (!document.getElementById(id_kredit).value)
                    document.getElementById(id_kredit).focus();
                else if (!document.getElementById(id_belop).value)
                    document.getElementById(id_belop).focus();
                hent_kto1(debet, 4);
                return;
            }

        let firma_regnskapsar = "<?php echo $regnskapsar ?> ";
        console.log('firma_regnskapsar', firma_regnskapsar);
        let sistepost = <?php echo $sistepost ?>;
        console.log('sistepost', sistepost);
        console.log('sistepost dato', sistepost["Dato"]);

        if (((dato == '0') || (dato == ' ')) && (dato.length == 1)) {
            dato = sistepost['Dato'];
            document.getElementById(3).value = dato;
            console.log('dato: |', dato, '|siste post: ', sistepost);
        }

        if (event.key === 'Enter') {
            finn_kto(0);
            document.getElementById(id_debet).focus();
        }
        const today1 = new Date();
        let today = today1.toLocaleDateString("nb-NO")
        //     today = '1.1.2020';
        console.log('datokonv4 today: ', today);
        let pos1 = today.indexOf(".");
        let pos2 = today.lastIndexOf(".");


        // console.log(today, '  ', pos1, '  ', pos2);
        if (pos1 == 1) today = '0' + today;
        pos1 = today.indexOf(".");
        pos2 = today.lastIndexOf(".");
        // console.log(today, '  ', pos1, '  ', pos2);
        if (pos2 == 4) today = today.substring(0, 3) + '0' + today.substring(3);
        pos1 = today.indexOf(".");
        pos2 = today.lastIndexOf(".");
        // console.log(today, '  ', pos1, '  ', pos2);

        // let firma_regnskapsar = "<?php echo $regnskapsar ?>";
        let forrigedato = sistepost["Dato"];
        console.log('sistepost', sistepost);
        console.log('today', today);

        if (forrigedato == null) {
            fdag = today.substring(0, 2);
            fmnd = today.substring(3, 5);
            //#far = today.substring(6, 10);
            far = firma_regnskapsar
            console.log('fdag: ', fdag, ' fmnd: ', fmnd, ' far: ', far);
        } else {
            console.log('forrigedato: ', forrigedato, ' firma_regnskapsar: ', firma_regnskapsar, ' dagen: ', today);
            fdag = forrigedato.substring(8, 10);
            fmnd = forrigedato.substring(5, 7);
            far = forrigedato.substring(0, 4);
            console.log('fdag: ', fdag, ' fmnd: ', fmnd, ' far: ', far);
        }

        //const obj1 = JSON.parse(forrigepost);
        //  console.log(obj1);
        dato = document.getElementById(id_dato).value;
        if ((dato == ' ') || (dato == '0')) dato = fdag + ',' + fmnd + ',' + far;
        //           if ((dato == ' ') || (dato == '0')) dato = fdag + '.' + fmnd + '.' + far;
        //         if ((dato == ' ') || (dato == '0')) dato = far + ',' + fmnd + ',' + fdag;
        // debet = document.getElementById(id_debet).value;
        // kredit = document.getElementById(id_kredit).value;
        //   let belop = document.getElementById(id_belop).value;
        belop = 0;
        console.log('debet |', debet, '| debet |', debet, '| belop |', belop, '| regnskapsar ', firma_regnskapsar);
        //   console.log('forrige ', forrigedato['Dato']);
        let mnd = '';
        let dag = '';
        let ar = '';

        // console.log('dato: ', dato);
        let p = dato.indexOf(',');
        let q = dato.indexOf(',', p + 1);
        if (p == -1) {
            p = dato.indexOf('.');
            q = dato.indexOf('.', p + 1);
        }


        dag = dato.substring(0, p);
        // console.log(p, ' ', q, ' dag: ', dag, ' dato: ', dato, ' ar: ', ar);
        if (dag.length < 2) dag = '0' + dag;
        if (q == -1) {
            if (p == -1) {
                if ((dato == '0') || (dato == '0')) {
                    mnd = fmnd;
                    ar = far;
                    dag = fdag;
                } else {
                    mnd = fmnd;
                    ar = far;
                    dag = dato;
                    dato = dag + '.' + mnd + '.' + ar;
                    // console.log('dato etter retting', dato);
                }
            } else {
                mnd = dato.substring(p + 1);
                ar = far
            } //firma_regnskapsar}
            if (dag.length == 1)
                dag = '0' + dag;
            console.log('dagA: ', dag);
        } else
            mnd = dato.substring(p + 1, q);
        if (mnd.length < 2) mnd = '0' + mnd;
        // console.log('ar |', dato.substring(q + 1), '|');
        if (ar == '') ar = dato.substring(q + 1);
        //    ar = dato.substring(q + 1);
        // if (dato.substring(q + 1) == '') {
        //     ar = far; //firma_regnskapsar;
        //     console.log('ar er null');
        // }
        //      if ((ar > 0) && (ar < 40)) ar = '20' + ar;
        //    ar = firma_regnskapsar;

        // console.log(p, ' ', q, ' dag: ', dag, ' mnd: ', mnd, ' ar: ', ar);

        dato = dag + '.' + mnd + '.' + ar;
        //      dato = ar + '-' + mnd + '-' + dag;
        dato = dato.replace(/,/g, "");
        document.getElementById(id_dato).value = dato;
        // co
        //
        // nsole.log(p, ' ', q, ' ', dag, ' ', mnd, ' ', ar, ' ', dato);;

        console.log('CCCCCCCCCCCCCCCCCCCCCCCCCCCCCC debet: ', debet, ' kredit: ', kredit, ' belop: ', belop);
        if (debet != '') hent_kto(debet, 4);
        if (kredit != '') hent_kkto(kredit, 4);

        if (debet == '') {
            finn_kto(0);
            document.getElementById(id_debet).focus();
        } else if (kredit == '') {
            finn_kkto(0);
            document.getElementById(id_kredit).focus();
        } else if (belop == '')
            document.getElementById(5).focus();
        else document.getElementById(id_tekst).focus();

    }

    async function datokonv3(dt, regnskapar) {
        // console.log("datakonv3: " + dt);
        var ref = document.getElementById("ref").value
        let vv = document.getElementById(2).value; // + event.key;
        let debet1 = document.getElementById(id_debet).value;
        let kredit1 = document.getElementById(id_kredit).value;
        var i = 0;
        var r = 0;
        // console.log("datakonv2 |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "| vv" + vv + "|");
        //   if ((vv == '') && (event.key == 'Enter')) {
        if (vv == '') {
            const f = await hent_forrige(ref - 1);
            // console.log('f');
            // console.log(f);
            // console.log(f[0].Dato);
            document.getElementById(2).value = f[0].Dato;
            document.getElementById(3).focus();
            return;
        }
        if (event.key == 'Enter') {
            document.getElementById(3).focus();
        }
        const vis_debet = await hent_kto1(debet1, 4);
        const vis_kredit = await hent_kkto1(kredit1, 4);
    }

    async function datokonv2(dt, regnskapar) {
        // console.log("datakonv2: " + dt);
        var ref = document.getElementById("ref").value
        let vv = document.getElementById(2).value; // + event.key;
        var i = 0;
        var r = 0;
        // console.log("datakonv2 |" + vv + "| event key:|" + event.key + "| ref:|" + ref + "| vv" + vv + "|");
        // if ((vv == '') && (event.key == 'Enter')) {
        //     const f = await hent_forrige(ref - 1);
        //     console.log('f');
        //     console.log(f);
        //     console.log(f[0].Dato);
        //     document.getElementById(2).value = f[0].Dato;
        //     document.getElementById(3).focus();
        //     return;
        // }
        // while (i < vv.length) {
        //     if (vv[i++] == ',') r++;
        // }
        // console.log(" vv " + vv + " : " + vv.length + " : " + r);
        let text = vv;
        // console.log(" text " + text);
        // console.log('komma: ' + vv.indexOf(","));
        //  alert("dato " + dt);
        if ((vv.indexOf(",") != -1) || (vv.indexOf(".") != -1)) {
            if (vv.indexOf(",") != -1) {
                var result = text.indexOf(",");
                var dag = vv.substring(0, result);
                // console.log('min ' + dag);
                if ((dag > 24) || (dag < 0)) alert("feil dag " + dag);
                var result1 = text.indexOf(",", result);
            } else {
                var result = text.indexOf(".");
                var dag = vv.substring(0, result);
                //      if ((dag > 24) || (dag < 0)) alert("feil dag " + dag);
                var result1 = text.indexOf(".", result);
            };
            var maned = vv.substring(result + 1);
            // console.log('dag: ' + dag);
            // console.log('maned: ' + maned);

            // if ((time > 24) || (time < 0)) alert("feil time " + time);
            var ar = vv.substring(result1 + 1);
            //             console.log('ar: ' + ar);
            if (r < 2) arstr = regnskapar;
            else {
                var arstr = "19" + ar.toString();
                if (ar < 24) arstr = "20" + ar.toString();
                else arstr = "19" + ar.toString();
            }
            //     var y = arstr + "-" + maned.toString() + "-" + dag.toString();
            var y = dag.toString() + "-" + maned.toString() + "-" + arstr;

            if (maned > 12) {
                alert("feil i dato, måned");
                document.getElementById(2).focus();
                exit;
            }

            if (((dag > 30) && ((maned == 4) || (maned == 6) || (maned == 9) || (maned == 11))) ||
                ((dag > 31) && ((maned == 1) || (maned == 3) || (maned == 5) || (maned == 7)) || (
                    maned == 8) | (
                    maned == 10) || (maned == 12)) ||
                ((dag > 28) && ((maned == 2)))) {
                alert("feil i dato, dag");

                document.getElementById(2).focus();
                exit;
            }
            // console.log('resultat: ' + y);
            document.getElementById(2).value = y;
        }
        /*
        // alert("dato1 " + y);
        console.log("!"+document.getElementById(3).value+"!");
        if (document.getElementById(3).value=="")
        document.getElementById(3).focus();
         else
         document.getElementById(4).focus();
        */
        // var gg = 3;

        // console.log(document.getElementById(gg).value ? true : false);

        // while ((document.getElementById(gg).value ? true : false) && (gg < 6)) {
        //     gg = gg + 1;
        //     console.log(document.getElementById(gg).value);
        // }
        // document.getElementById(gg).focus();
        //           console.log("neste: " + gg);
        //return y;
    }

    async function fart() {
        console.log("fart1");

        //   let fart2 = new Promise((resolve, reject) => {                    }
        const lart = document.getElementById(1).value;
        //     console.log('lart ' + lart);
        if (event.key == 'Enter') {
            jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                data: ({
                    mode: "artcheck",
                    art: lart
                }),
                cache: false,
                success: function(tekst) {
                    //            console.log('tekst: ' + tekst);
                    const obj1 = JSON.parse(tekst);
                    //   console.log('art: ' + obj1.art);
                    if (obj1.belop == 0) obj1.belop = '';
                    //   console.log('belop ' + document.getElementById(5).value);
                    if (obj1.art == 0) {
                        document.getElementById(2).value = ""; // debet=3
                        document.getElementById(3).value = ""; // debet=3
                        document.getElementById(4).value = "";
                        document.getElementById(5).value = "";
                        document.getElementById(6).value = "";
                    } else {
                        document.getElementById(2).value = obj1.dato;
                        document.getElementById(3).value = obj1.debet;
                        document.getElementById(4).value = obj1.kredit;
                        document.getElementById(5).value = obj1.belop;
                        document.getElementById(6).value = obj1.tekst;
                        // hent_kto(0);
                        // hent_kkto(0);
                        //          document.getElementById("1infokto").value= obj1.debet;
                        // document.getElementById("2infokto").value= obj1.kredit;
                        // document.getElementById("p1").innerHTML="Budsjett<br>Resultat";
                        // document.getElementById("p20").innerHTML="Tilgjengelig<br>Resultat";

                        jQuery.ajax({
                            type: "POST",
                            url: "/components/com_regn/views/Registrering/tmpl/update.php",
                            data: ({
                                mode: "konto",
                                konto: obj1.debet
                            }),
                            cache: false,
                            success: function(tekst) {
                                //       console.log(tekst);
                                const obj2 = JSON.parse(tekst);
                                document.getElementById("1infokto").value = obj2
                                    .Ktonr;
                                document.getElementById("1info").value = obj2
                                    .Navn;
                                document.getElementById("p1").innerHTML =
                                    "Budsjett<br>Resultat";
                            }
                        });
                        jQuery.ajax({
                            type: "POST",
                            url: "/components/com_regn/views/Registrering/tmpl/update.php",
                            data: ({
                                mode: "konto",
                                konto: obj1.kredit
                            }),
                            cache: false,
                            success: function(tekst) {
                                //             console.log(tekst);
                                const obj2 = JSON.parse(tekst);
                                document.getElementById("2infokto").value = obj2
                                    .Ktonr;
                                document.getElementById("2info").value = obj2
                                    .Navn;
                                document.getElementById("p20").innerHTML =
                                    "Tilgjengelig<br>Resultat";
                            }
                        });
                    }
                    if (document.getElementById(id_dato).value == "0000-00-00 00:00:00") document
                        .getElementById(
                            2).value = '';
                    //                 console.log('dato obj1: ' + obj1.dato);
                }
            });




            // console.log('fart: ' + document.getElementById(2).value + ' gg ' + (document.getElementById(2)
            //     .value ?
            //     true : false));

            if (!(document.getElementById(2).value ? true : false)) document.getElementById(2).value =
                '';


            var gg = 2;
            while ((document.getElementById(gg).value ? true : false) && (gg < 6)) {
                gg = gg + 1;
                //       console.log(document.getElementById(gg).value);
            }
            document.getElementById(gg).focus();
        } else {
            //  console.log("sart: " + event.key);
            var art = document.getElementById(1).value;
            art = art + event.key;
            if (event.key != 'Backspace')
                //             console.log("sart: " + art);
                jQuery.ajax({
                    type: "POST",
                    url: "/components/com_regn/views/Registrering/tmpl/update.php",
                    data: ({
                        mode: "sart",
                        art: art
                    }),
                    cache: false,
                    success: function(tekst) {
                        //             console.log(tekst);
                        const obbj5 = JSON.parse(tekst);
                        document.getElementById("1info").value = 'Artbeskrivelse: ' + obbj5
                            .beskrivelse;

                    }
                });

        }
    }

    function updatefield1(a) {

        console.log('updatefield1 ', a);
        const td = document.getElementById("debet" + a);
        const tdv = document.getElementById("debet" + a).value;
        const tds = document.getElementById("debets" + a);
        console.log('td display ', td.display, ' tdS display ', tds.display, 'value:', tdv);

        td.style.display = "inline";
        tds.style.display = "none";
        td.value = tds.value;
        console.log('td value etter endring ', td.value, a);
        jQuery.ajax({
            type: "POST",
            url: "?option=com_regn&task=registrering.endre_trans",
            data: ({
                ref: a,
                debet: td.value
            }),
            cache: false,
            success: function(tekst) {
                console.log(tekst);
                window.location.reload();
            }
        })

    }

    function btn(a) {
        console.log('btn ', a);
        const td = document.getElementById("debet" + a);
        const tdv = document.getElementById("debet" + a).value;
        const tds = document.getElementById("debets" + a);
        console.log('td display ', td.display, ' tdS display ', tds.display, 'value:', tdv);

        td.style.display = "none";
        tds.style.display = "inline";












        // const inputs = document.querySelectorAll('[id^="x"]');
        // let btn = '';
        // inputs.forEach(el => {
        //     let btn = document.getElementById(el.id);
        //     btn.hidden = true;
        // });
        // let id = "x" + a
        // const btn1 = document.getElementById(id);
        // btn1.hidden = false; // removes the hidden attribute
        // //let bnt2 = document.getElementById(id);
        // console.log("xbutton: ", btn1.type);
    }

    function btn1(a) {
        console.log('btn ', a);

        const inputs = document.querySelectorAll('[id^="x"]');
        let btn = '';
        inputs.forEach(el => {
            let btn = document.getElementById(el.id);
            btn.hidden = true;
        });
        let id = "x" + a
        const btn1 = document.getElementById(id);
        btn1.hidden = false; // removes the hidden attribute
        //let bnt2 = document.getElementById(id);
        console.log("xbutton: ", btn1.type);
        if (confirm("Er du sikker på at du vil slette denne posten")) {
            alert("Posten slettes");
            jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.slettpost",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    nr: a
                }),
                cache: false,
                success: function(tekst) {
                    console.log(tekst);
                    window.location.reload();
                }
            })
        }
    }

    function btn4(a) {
        console.log('btn1', a);
        // jQuery.ajax({
        //     type: "POST",
        //     url: "index.php?option=com_regn&task=registrering.slettpost",
        //     //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
        //     data: ({
        //         nr: a
        //     }),
        //     cache: false,
        //     success: function(tekst) {
        //         console.log(tekst);
        //         window.location.reload();
        //     }
        // })
    }



    function hent_forrige(ref) {
        // console.log('hent_forrige');
        return new Promise((resolve, reject) => {
            $.ajax({

                //  jQuery.ajax({
                type: "POST",
                url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "hentforrige",
                    ref: ref,
                }),
                cache: false,
                success: function(tekst) {
                    // console.log(tekst);
                    const obj1 = JSON.parse(tekst);
                    // console.log(obj1[0].Bilagsart);
                    resolve(obj1);
                }
            })


        })
    }

    async function list_artyy(i) {
        var b = document.getElementById('1').value;
        var art = document.getElementById(1).value;
        var ref = document.getElementById("ref").value;

      //  console.log("list_art |" + b + "| event key:|" + event.key + "| art|" + art + "| ref:|" + ref + "|");
        // console.log(document.getElementById("kr").innerHTML.substring(0, 8));
        document.getElementById("kr").innerHTML = '';
        //    var kto = document.getElementById(3).value;
        /*     if (b!=null){*/

        if ((b == ''))// && (event.key == 'Enter'))
         {
            // console.log('starter rutine...');
            const f = await hent_forrige(ref - 1);
            // console.log('f');
            // console.log(f);
            //   console.log('f[0].Bilagsart', f[0].Bilagsart);
            //  const b = await hent_art(f[0].Bilagsart);
            // document.getElementById(1).value = f[0].Bilagsart;
            // document.getElementById(2).value = f[0].Dato;
            // document.getElementById(3).value = f[0].debet;
            // document.getElementById(4).value = f[0].kredit;
            // document.getElementById(5).value = f[0].belop;
            if (document.getElementById(2).value == '')
                document.getElementById(2).focus();
            else if (document.getElementById(3).valu == '')
                document.getElementById(3).focus();
            else if (document.getElementById(3).valu == '')
                document.getElementById(4).focus();
            else if (document.getElementById(4).valu == '')
                document.getElementById(5).focus();
            else
                document.getElementById(6).focus();


        }
        b = b + event.key;
        //   console.log('list_art: ' + b);}*/
        if (event.key == 'Enter') {

            // console.log('starter rutine 2');
            document.getElementById(2).focus();
            hent_art(document.getElementById('1').value);
            /*
                       if (document.getElementById(2).value == '') {

                           document.getElementById(2).focus();
                       } else {
                           document.getElementById(3).focus();
                       } */
        } else {
            // console.log('starter ajax');
            jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.listart",
                cache: false,
                success: function(tekst) {
                    obj2 = JSON.parse(tekst);
                    let gg =
                        '<table  style=" margin-left: 20px;" border="0" cellspacing="0" cellpadding="0"><tr><th style="text-align:right; padding: 0px 10px 0px 0px;" >Kunde</th><th width="600">Navn</th></tr><tr>';
                    //      onkeydown = "hent_kto(id)"
                    for (let i = 0; i < obj2.length; i++) {
                        //               for (let i = 1; i < 5; i++) {
                        gg = gg +
                            '<tr> <td >  <input type="text"  style="text-align:right; border-width:0px; width:100px; padding: 0px 10px 0px 0px;" id="' +
                            i + 'oo" value="' + obj2[i].id + '"  onclick="hent_art(' + obj2[
                                i].id +
                            ')">' +
                            ' <td > <input type="text"  style="text-align:left; border-width:0px; width:100px; padding: 0px 10px 0px 0px;"  id="' +
                            i + 'kk" value="' + obj2[i].beskrivelse +
                            '" onclick="hent_art(' + obj2[i]
                            .id +
                            ')" ></td></tr>';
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
                    }
                    gg = gg + '</table>';
                    /*      // document.getElementById("333").innerHTML = gg;*/
                    document.getElementById("db").innerHTML = gg;
                    // document.getElementById("kr").innerHTML = gg;
                }
            })
        }
        const lart = document.getElementById(1).value;
        //   console.log('list_art1 ' + lart);

    }

    function sjekk_dato(dato) {
        if (dato == null) return '';
        if (dato == '0000-00-00') return '';
        console.log('datosj: ', dato[4], dato);
        if (dato[4] == '-')
            dato = dato.substr(8, 2) + '.' + dato.substr(5, 2) + '.' + dato.substr(0, 4);
        else
            dato = "Feil";
        console.log('slutt dato: ', dato);
        return dato;
    }

    function hent_art(art) {
        console.log("hent art " + art);
        //    var art = document.getElementById(1).value;

        // console.log('art: |' + art + '|');
        if (art == '')
            console.log('ingen');
        else {
            // console.log('hent_art fortsett');
            //        return new Promise((resolve, reject) => {
            $.ajax({
                //          jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.hentart",
                //arguments url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    art: art
                }),
                cache: true,
                success: function(tekst) {
                    console.log('hentart: ', tekst);
                    obj2 = JSON.parse(tekst);
                    console.log('obj2: ', obj2);
                    // // console.log('hentart id: ' + obj2.id);
                    // // console.log('hentart dato: |' + obj2.dato + '| ' + (obj2.dato == null));
                    // // console.log('hentart debet: ' + obj2.debet);
                    ///    console.log('dato: ', sjekk_dato(obj2.dato));
                    document.getElementById(1).value = obj2.id;
                    //    document.getElementById(2).value = sjekk_dato(obj2.dato);
                    document.getElementById(3).value = obj2.debet;
                    document.getElementById(4).value = obj2.kredit;
                    document.getElementById(5).value = obj2.belop;
                    document.getElementById(6).value = obj2.tekst;

                    finn_kto(2);
                    finn_kkto(2);
                    // hent_kto(obj2.debet, 4);
                    // hent_kkto(obj2.kredit, 4);
                    // // // document.getElementById(id_dato).focus();
                    // //     alert("ferdig  hent_artAA");
                    console.log(' ' + obj2.dato);
                    console.log("BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB ferdig: dato:  " + obj2.dato + " debet: " +
                        obj2.debet + " kredit: " + obj2.kredit + " beløp: " + obj2.belop);
                    // //      document.getElementById("5").focus();
                    //                  if ((obj2.dato == null) || (obj2.dato == '0000-00-00')) document.getElementById(id_dato).focus();
                    if (!obj2.dato) {
                        let ddd = document.getElementById(id_belop).value;
                        console.log("belop i feltet:", document.getElementById(id_belop).value);
                        if (!ddd) console.log("fant ikke dato i feltet");
                        document.getElementById(id_dato).focus();
                        return;
                    } else if (obj2.debet == null) document.getElementById(id_debet).focus();
                    else if (obj2.kredit == null) document.getElementById("4").focus();
                    else if (obj2.belop == null) document.getElementById("5").focus();
                    else document.getElementById("6").focus();

                }
            })
            //    })
        }
        console.log("hent art  2 " + art);

    }

    function hent_art2(art) {
        console.log("hent art2 " + art);
        //    var art = document.getElementById(1).value;

        // console.log('art: |' + art + '|');
        if (art == '')
            console.log('ingen');
        else {
            // console.log('hent_art fortsett');
            // return new Promise((resolve, reject) => {
            $.ajax({
                //          jQuery.ajax({
                type: "POST",
                url: "index.php?option=com_regn&task=registrering.hentart",
                //arguments url: "/components/com_regn/views/Registrering/tmpl/update.php",
                //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
                data: ({
                    mode: "hentart",
                    art: art
                }),
                cache: false,
                success: function(tekst) {
                    console.log('hentart: ', tekst);
                    //     obj2 = JSON.parse(tekst);
                    console.log('obj2: ', obj2);
                    // console.log('hentart id: ' + obj2.id);
                    // console.log('hentart dato: |' + obj2.dato + '| ' + (obj2.dato == null));
                    // console.log('hentart debet: ' + obj2.debet);
                    console.log('dato: ', sjekk_dato(obj2.dato));
                    document.getElementById(1).value = obj2.id;
                    document.getElementById(2).value = sjekk_dato(obj2.dato);
                    document.getElementById(3).value = obj2.debet;
                    document.getElementById(4).value = obj2.kredit;
                    document.getElementById(5).value = obj2.belop;
                    document.getElementById(6).value = obj2.tekst;

                    console.log('velger fokus');
                    hent_kto(obj2.debet, 4);
                    hent_kkto(obj2.kredit, 4);
                    // document.getElementById(id_dato).focus();
                    //     alert("ferdig  hent_artAA");
                    // console.log('dato ' + obj2.dato);
                    // console.log("ferdig: dato:  " + obj2.dato + " debet: " + obj2.debet + " kredit: " + obj2.kredit + " beløp: " + obj2.belop);
                    //      document.getElementById("5").focus();

                    console.log('velger fokus');

                    if (obj2.dato == null) document.getElementById(id_dato).focus();
                    else if (obj2.debet == null) document.getElementById(id_debet).focus();
                    else if (obj2.kredit == null) document.getElementById(id_kredit).focus();
                    else if (obj2.belop == null) document.getElementById(id_belop).focus();
                    else document.getElementById(id_tekst).focus();

                }
            })
            // })
        }
        console.log("hent art  2 " + art);

    }

    function clk() {
        document.getElementById(id_dato).value = '';
        datokonv4(1);
    }

    function dato() {

        console.log("dato");

    }

    function ny_cnt() {
        const cnt = document.getElementById('id_cnt').value;
        console.log("ny_cnt", cnt);
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=registrering.ny_cnt()",
            data: ({
                cnt: cnt
            }),
            cache: false,
            success: function(tekst) {
                console.log("ret:", tekst);
                window.location.reload();
            }
        })

    }

    async function offs_bk(m) {
        const trans = document.getElementById('id_kto').value;
        const per1 = document.getElementById('id_per').value;
        const ar1 = document.getElementById('id_ar').value;
        const sort1 = document.getElementById('id_sort').value;
        const rekke1 = document.getElementById('id_rekke').value;
        const ant1 = document.getElementById('id_tekst').value;
        //  const offset1 = glob_offset;

        const dd1 = await debet_oppdat_bev(kto1, ar1, per1);
        const bel = dd1.ss;
        const cnt = dd1.cnt;
        const dd2 = await kredit_oppdat_bev(kto1, ar1, per1);
        const bel1 = dd2.ss;
        const cnt1 = dd2.cnt;
        console.log('dd1: ', dd1, 'bel:', bel, cnt);
        console.log('dd2: ', dd2, 'bel1:', bel1, cnt1);

        console.log('glob_offset start', glob_offset, m)
        if (m == "next") glob_offset = glob_offset + 25;
        else if (m == "prev") glob_offset = glob_offset - 25;
        console.log('glob_offset', glob_offset, m)

        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=konto.offs1()",
            //     url: "/components/com_regn/views/Bilagsart/tmpl/update.php",
            data: ({
                //         mode: "oppdat_bev",
                kto: kto1,
                ar: ar1,
                per: per1,
                sort: sort1,
                rekke: rekke1,
                ant: ant1,
                offset: glob_offset
            }),
            cache: false,
            success: function(tekst) {
                console.log('tekst oppfset: ', glob_offset);
                //     //   console.log('tekst: ' + tekst);
                //     //    return;
                let obj = JSON.parse(tekst);

                console.log(obj);
                // console.log(obj[1]);
                console.log(" obj.length;" + obj.length);
                // for (let j=0;j<obj.length;j++)
                // console.log('obj '+j+' : '+obj[j]["Dato"]);
                // let msg = "<table><tr><td>ref</td></tr></table";
                // //   let msg1 = "";
                let msg2 = "";
                let j = 0;
                let msg1 =
                    '<form action="" method="get"><table border="0" cellspacing="2" cellpadding="2">  <tr  style="height:15px;"></tr><tr>' +
                    '  <th style="text-align:right;border-width:0px;" width="10" scope="col">Ref</th>' +
                    '  <th style="text-align:right;border-width:0px;" width="3" scope="col">Art</th>' +
                    '  <th style="text-align:right;border-width:0px;" width="10" scope="col">Bilag</th>' +
                    '  <th style="text-align:center;border-width:0px;" width="100" scope="col">Dato</th>' +
                    '  <th style="text-align:right;border-width:0px;"  width="100"scope="col"> Debet</th>' +
                    '  <th style="text-align:right;border-width:0px;" width="100"scope="col">Kredit</th>' +
                    '  <th style="text-align:right;border-width:0px;" align="right" width="100" scope="col">Beløp</th>' +
                    '  <th scope="col"  align="left" width="250" scope="col">Tekst</th>' +
                    '  <th scope="col"  align="left" width="600" scope="col">Kontoinfo</th></tr>';
                if (obj.length > 0) {
                    for (j = 0; j < obj.length; j++) {
                        let info = obj[j]["kontoinfo"];
                        if (obj[j]["kontoinfo"].length > 60)
                            info = obj[j]["kontoinfo"].substring(0, 57) + '...';

                        let tekst = obj[j]["Tekst"];
                        if (obj[j]["Tekst"].length > 25)
                            tekst = obj[j]["Tekst"].substring(0, 22) + '...';

                        let dato = obj[j]["Dato"];
                        dato = dato.substring(8, 10) + '.' + dato.substring(5, 7) + '.' + dato.substring(0,
                            4);

                        msg2 += '<tr>' +
                            ' <td style="text-align:right;border-width:0px;">' + obj[j]["ref"] + '</td>' +
                            ' <td style="text-align:right;border-width:0px;">' + obj[j]["bilagsart"] +
                            '</td>' +
                            ' <td style="text-align:right;border-width:0px;">' + obj[j]["Bilag"] + '</td>' +
                            ' <td style="text-align:center;border-width:0px;">' + dato + '</td>' +
                            ' <td style="text-align:right;border-width:0px;"><input type="text" id="debet' +
                            obj[j]["ref"] + '" onchange="debet1(' + obj[j]["ref"] +
                            ')" style=" width:115px; border-width:0px; direction: rtl;"  value=' + obj[j][
                                "debet"
                            ] + '></td>' +
                            ' <td style="text-align:right;border-width:0px;">' + obj[j]["kredit"] +
                            '</td>' +
                            ' <td style="text-align:right;border-width:0px;">' + obj[j]["belop"] + '</td>' +
                            ' <td style="text-align:left;border-width:0px; padding-left: 10px;">' + tekst +
                            '</td>' +
                            ' <td style="text-align:left;border-width:0px;">' + info + '</td></tr>';
                        //     + ' <tr><td>Sum debet:</td><td>1111</td><td>Sum kredit:</td><td>22222</td></tr></table></form>';
                    };
                    console.log('bel', bel, formatter.format(bel));
                    msg2 +=
                        '<tr><td colspan="10">-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</td></tr>' +
                        // ' <tr><td><td></td></td><td></td><td align ="right">Sum :</td><td ><input  style="border-width:0px;  text-align:right;" type="text" size="8" id="id_sum_debet" value="' + formatter.format(bel).substring(0, formatter.format(bel).length - 3) + '" </td>' +
                        // '<td style="border-width:0px; text-align:right;"><input style="border-width:0px;  text-align:right;" type="text" size="8" id="id_sum_kredit" value="' + formatter.format(bel1).substring(0, formatter.format(bel1).length - 3) + '" ></td><td></td><td>Antall: ' + cnt + '  /  ' + cnt1 + '</td></tr>';
                        ' <tr><td><td></td></td><td></td><td align ="right">Sum :</td><td >' + formatter
                        .format(bel) + ' </td>' +
                        '<td style="border-width:0px; text-align:right;">' + formatter.format(bel1) +
                        '</td><td></td><td>Antall: ' + cnt + '  /  ' + cnt1 + '</td></tr>';

                };
                console.log(formatter.format(dd1));
                document.getElementById("rr2").innerHTML = msg1 + msg2 + '</table></form>';
                document.getElementById("id_sum_debet").value = formatter.format(dd1).substring(0, formatter
                    .format(bel).length - 3);
                document.getElementById("id_sum_kredit").value = formatter.format(dd2).substring(0,
                    formatter.format(dd2).length - 3);
                console.log('glob_offset slutt', glob_offset, m)
            }
        })
        // const p = await sjekk_trans();      


    }
    /*
    var promise1 = new Promise(function(resolve, reject) {
        resolve('foo');
    });
    let myval="a";
    promise1.then(function(value) {
     myval=value;
      console.log(value); // this logs "foo"
    });

    setTimeout(() => console.log(myval), 0); // logs "foo"




    */
</script>