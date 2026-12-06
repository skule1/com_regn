<head>
    <style>
        .valg {
            background-color: rgb(241, 237, 231);
            border: 1px solid green;
            /*  padding: 20px;*/
            padding: 20px 20px 20px 20px;
        }

        .thh {
            padding: 5px;

        }

        .inp {
            text-align: right;
        }


        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            border: 1px solid #999;
            padding: 5px;
            z-index: 1000;
        }

        .dropdown-content label {
            display: block;
            padding: 5px;
            white-space: nowrap;
        }

        .dropdown-content label:hover {
            background: #eee;
        }




    body { font-family: Arial, sans-serif; background: #f4f6f8; margin: 0; padding: 20px; }

    .container {
        max-width: 700px;
        margin: 0 auto;
        background: #fff;
        padding: 16px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }

    /* The scrollable area */
    .table-wrap {
        max-height: 350px;          /* change height here */
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    table {
        width: 100%;
        border-collapse: separate;  /* keeps borders on sticky header */
        border-spacing: 0;
    }

    th, td {
        padding: 8px 10px;
        text-align: left;
        border-bottom: 1px solid #e3e3e3;
    }

    /* Fixed heading */
    thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #2c3e50;
        color: #fff;
    }

    tbody tr:nth-child(even) { background: #f9f9f9; }
    tbody tr:hover           { background: #eef5ff; }

    input[type="number"] { width: 70px; }

    .actions { margin-top: 12px; text-align: right; }
    button {
        padding: 8px 18px;
        background: #2c3e50;
        color: #fff;
        border: 0;
        border-radius: 4px;
        cursor: pointer;
    }
    button:hover { background: #3d566e; }

    .result { margin-top: 14px; padding: 10px; background: #e8f6ea; border: 1px solid #b7dfbd; 





















        .dropdown1 {
            position: relative;
            display: inline-block;
            width: 250px;
            background-color: rgb(241, 237, 231);
            border: 0.5px solid #a2a3bd73;
        }

        .dropdown1 button {
            /*  width: 100%; */
            padding: 10px;
            border: 1px solid #ccc;
            cursor: pointer;
            /*display: ;  background-color: rgb(76, 29, 138);
            text-align: left;*/
        }

        .dropdown1-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 100%;
            border: 1px solid #ccc;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1;
            background-color: rgb(241, 237, 231);
        }

        .dropdown1-content label {
            display: block;
            padding: 8px;
            cursor: pointer;
            background-color: rgb(5, 3, 1);

        }

        .dropdown-content1 label:hover {
            background: #f1f1f1;
        }

        .show {
            display: block;
        }
    </style>





    <!-- <body><div class="dropdown"><button class="dropdown-button" onclick="toggleDropdown()">Select items </button><div class="dropdown-content" id="dropdownList"><label><input type="checkbox" value="Apple">Apple</label><label><input type="checkbox" value="Banana">Banana</label><label><input type="checkbox" value="Orange">Orange</label><label><input type="checkbox" value="Pear">Pear</label><label><input type="checkbox" value="Grapes">Grapes</label></div></div><p>Selected: <span id="selectedItems"></span></p> -->

    <h1>
        <?php echo $this->msg; ?>
    </h1>

    <?php


    function konverterDato($dato)
    {
        $date = new DateTime($dato);
        return $date->format('d.m.Y');
    }
    /******************
     * 
     * todo:
     * startpunkt for bunt 0
     * default: økende
     * konfig antall, sortering
     * hide buttons which is desabled
     * 
     * 
     * 
     * 
     */

    use Joomla\CMS\Factory;


    $wa = JFactory::getApplication()
        ->getDocument()
        ->getWebAssetManager();
    $wa->useScript('jquery');
    $wa->registerAndUseStyle(
        'com_regn.style',
        'components/com_regn/css/registrering.css'
    );
    $wa->registerAndUseScript(
        'com_regn.script',
        'components/com_regn/js/hist.js',
        [],
        ['defer' => true]
    );


    // $wa = Factory::getApplication()
    //     ->getDocument()
    //     ->getWebAssetManager();
    // $wa->useScript('jquery');
    // $wa->registerAndUseStyle(
    //     'com_regn.style',
    //     'components/com_regn/css/hist.css'
    // );
    // $wa->registerAndUseScript(
    //     'com_regn.script',
    //     'components/com_regn/js/hist.js',
    //     [],
    //     ['defer' => true]
    // );

    $session = Factory::getSession();
    $bnt = $session->get('bnt');
    if (!$bnt) {
        $session->set('bnt', 1);
        $bnt = 1;
    }

    // $wa = Factory::getApplication()
    //     ->getDocument()
    //     ->getWebAssetManager();
    // $wa->useScript('jquery');
    // $wa->registerAndUseStyle(
    //     'com_regn.style',
    //     'components/com_regn/css/hist.css'
    // );
    // $wa->registerAndUseScript(
    //     'com_regn.script',
    //     'components/com_regn/js/hist.js',
    //     [],
    //     ['defer' => true]
    // );







    $user = JFactory::getUser();
    $name = $user->name;
    if ($name)
        echo '<h5>Klient: ' . $user->name . '<br></h5>';
    ?>
    <?php
    $model = $this->getModel('hist');
    $desc = "desc";
    $sort = "Bilag";

    $regnskapsarliste = $model->regnskapsarliste();
    $perioder = $model->perioder(0);
    $firma = $model->firma();
    $konf = $firma->konfig;

    if (strlen($konf) < 25)
        $konf = '{"ar":"2025","periode":"Alle","ant_post":"40","sort":"dato","retn":"desc","saldovisning":"nei"}';
    $kon = json_decode($konf, true);
    if (isset($kon["saldovisning"]))
        $saldovisning = $kon["saldovisning"];
    else {
        $kon["saldovisning"] = "nei";
        $saldovisning = "nei";
    }

    // if (isset($kon["saldovisning"]))
    //     $saldovisning = $kon["saldovisning"];
    // else {
    //     $kon["saldovisning"] = "ja";
    // }

    $sethist = new stdClass();
    $sethist->inngb = false;
    $sethist->buntnr = false;
    $sethist->valuta = false;
    $sethist->rediger = false;

    $firma->konfig = json_encode($kon);
    $konfig = json_decode($firma->konfig);
    $konfig->sethist =  $sethist;
    $model->oppdater_firma($firma);  // oppdaterer konfig
    $saldovisning = $kon["saldovisning"];
    $regnskapsar = $firma->regnskapsar;
    if ($regnskapsar == 'Alle') {
        $firma->regnskapsar = date("Y");
        $model->oppdater_firma($firma);
        // $model->oppdater_regnskapsar($firma->regnskapsar);
        $regnskapsar = $firma->regnskapsar;
    }
    $count = 20;
    $periode = $firma->periode;
    if (!$periode)
        $periode = "Alle";
    $filter = "";
    $perioder = $model->perioder(0);
    $bunter = $model->bunter($regnskapsar, $model->periode($periode)["nr"]);
    if ($model->periode($periode)["nr"] < 10)
        $ddef = $regnskapsar . '-0' . $model->periode($periode)["nr"] . '-01';
    else
        $ddef = $regnskapsar . '-' . $model->periode($periode)["nr"] . '-01';
    // if (isset($_POST["csvfil"])) {
    //     echo 'csvfil<br>';
    // $output = fopen('php://output', 'w');

    // // Write column headers
    // fputcsv($output, array('id', 'name', 'email', 'created_at'));

    // // Write data rows
    // if ($result->num_rows > 0) {
    //     while ($row = $result->fetch_assoc()) {
    //         fputcsv($output, $row);
    //     }
    // }

    // fclose($output);
    // $conn->close();



    // }
    // if (isset($_POST["arstall"])) {

    //     $regnskapsar = $_POST['arstall'];
    //     $periodenavn = $_POST['periodenavn'];
    //     $firma->regnskapsar = $regnskapsar;
    //     $firma->periode = $periodenavn; 
    //     $model->oppdater_firma($firma);

    // }

    $items = [];
    if (isset($_POST["csvfil"])) {
        echo 'csvfile<br>';
        $data = $model->getsaldodata();
        for ($i = 0; $i < count($data); $i++)
            $data[$i]["belop"] = str_replace('.', ',', $data[$i]["belop"]);

        $r = [];
        $r["ar"] = 'ar';
        $r["periode"] = 'periode';
        $r["kto"] = 'kto';
        $r["belop"] = 'belop';
        $r["budsjett"] = 'budsjett';

        array_unshift($data, $r);

        // $data = [
        //     ['Name', 'Email', 'Age'],
        //     ['Alice', 'alice@example.com', 25],
        //     ['Bob', 'bob@example.com', 30],
        //     ['Charlie', 'charlie@example.com', 35]
        // ];

        // Set headers to tell browser to download the file
        // header('Content-Type: text/csv; charset=utf-8');
        // header('Content-Disposition: attachment; filename=data.csv');

        // Open output stream
        $output = fopen('e:\a\data.csv', 'w');

        // Write each row to the CSV
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        // Close the output stream
        fclose($output);
    }
    if (isset($_GET["periodenavn"])) {
        $periode = $_GET["periodenavn"];
    }
    $nr5 = 1;


    if (isset($_GET["valg_ar"])) {


        if (isset($_GET['items']))
            $items = $_GET['items'];

        if ($_GET['valg_ar'])
            $regnskapsar = $_GET['valg_ar'];
        if ($_GET['periodenavn'])
            $periode = $_GET['periodenavn'];
        if ($regnskapsar != 'Alle')
            $firma->regnskapsar = $regnskapsar;
        //  if ($periodenavn != "Alle")
        if ($periode != 'Alle')
            $firma->periode = $periode;
        if (isset($_GET["saldovisning"]))
            $saldovisning = $_GET["saldovisning"];
        $sort = $_GET["sort"];
        $desc = $_GET["desc"];
        $count = $_GET["count"];
        $filter = $_GET["filter"];

        $konfig = json_decode($firma->konfig);
        $konfig->sort = $sort;
        $konfig->retn = $desc;
        $konfig->ant_post = $count;
        if ($regnskapsar != 'Alle')
            $konfig->ar = $regnskapsar;
        if ($periode != 'Alle')
            $konfig->periode = $periode;
        $firma->konfig = json_encode($konfig);

        $model->oppdater_firma($firma);
        if (isset($_GET["bnt10"])) $bnt = $_GET["bnt10"];
        else $bnt = 10;
        $session->set('bnt', $bnt);
    }

    $sort = $kon["sort"];
    $desc = $kon["retn"];
    $count = $kon["ant_post"];
    $maxbnt = 0;
    if (!$count)    $count = "40";

    $antall = $model->antall($regnskapsar, $periode, $sort, $desc, $count, $bnt);

    if (!$antall)
        $antall = 0;
    if ($count)
        $count = 40;

    if ($bnt == -1) {
        $bnt = intdiv($antall, $count);
        $maxbnt = intdiv($antall, $count);
    }
    $bnt = 0; //intdiv($antall, $count)*$count;
    $bunt1 = "Alle";
    if (isset($_GET["bunt1"]))
        $bunt1 = $_GET["bunt1"];
    $histliste = $model->hist($regnskapsar, $periode, $sort, $desc, $count, $bnt, $antall, $filter, $bunt1);

    if ((isset($_GET["datovalg"])) and ($bunt1 == "Alle")) {
        $datovalg = $_GET["datovalg"];
        if ($datovalg == "ja") {
            if (isset($_GET["dato"])) {
                $dato = $_GET["dato"];
                $histliste = $model->dag($dato);
            }
        }
    } else
        $datovalg = "nei";


$tabheight =40;
    ?>
<!-- 
<form id="myForm" name="myForm" action="" id="hovedform">
  <div class="table-container" style="height: <?= $tabheight * 32 ?>px;">
    <table class="mytable" ;"><tr></tr> -->


        <form  id="myForm" method="post" action="">
        <div class="table-wrap">
  


    <!-- <form id="myForm" name="myForm" action="" method="GET"> -->
        <!-- <table class="setting"> -->
            <tr>
                <td colspan="7">
                    Regnskapsår:
                    <select id="id_valg_ar" Name="valg_ar" onchange="f_sort()">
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

                    &nbsp;Periode: <select class="rr" id="id_periode" Name="periodenavn" Size="Number_of_options" onchange="f_sort()">
                        <?php

                        $nr = 0;
                        while ($nr < count($perioder)): {
                                //echo $mes[$nr++].'<br>';
                                //  if ($perioder[$nr]->periodenavn != "Alle perioder")
                                if ($perioder[$nr]->periodenavn == $periode)
                                    echo '<option value=' . $perioder[$nr]->periodenavn . ' selected>' . $perioder[$nr]->periodenavn . '</option>';
                                else
                                    echo '<option value=' . $perioder[$nr]->periodenavn . '>' . $perioder[$nr]->periodenavn . '</option>';
                                $nr++;
                            }
                        endwhile;
                        //   $avvik = "budsjett";
                        ?> </select>

                    <label for="sort">Sortert etter:</label>
                    <select id="sort" class="rr" name="sort" id="sort" onchange="f_sort()" value="<?php echo $sort ?>">

                        <option value="dato" <?php if ($sort == "dato")
                                                    echo 'selected'; ?>>Dato</option>
                        <option value="bilag" <?php if ($sort == "bilag")
                                                    echo 'selected'; ?>>Bilag</option>
                        <option value="belop" <?php if ($sort == "belop")
                                                    echo 'selected'; ?>>Beløp</option>

                    </select>


                    <select id="desc" class="rr" name="desc" id="desc" onchange="f_sort()" value="<?php echo $desc ?>">
                        <option value="incr" <?php if ($desc == "incr")
                                                    echo 'selected'; ?>>Økende</option>
                        <option value="desc" <?php if ($desc == "desc")
                                                    echo 'selected'; ?>>Minkende</option>
                    </select>


                    <!-- 
            <label for="desc">Vise Saldo:</label>
            <select id="desc" name="saldovisning" id="saldo" onchange="f_sort()" value="<?php echo $saldovisning ?>">
                <option value="ja" <?php if ($saldovisning == "ja")
                                        echo 'selected'; ?>>Ja</option>
                <option value="nei" <?php if ($saldovisning == "nei")
                                        echo 'selected'; ?>>Nei</option>
            </select> -->



                    <label for="filter">Filter:</label>
                    <input type="text" name="filter" id="filter" value="<?php echo $filter ?>" onchange="f_sort()">
                    <br>Funksjoner:
                    <div class="dropdown">
                        <button type="button" onclick="toggleDropdown()">
                            <?php

                            if (isset($_GET['items'])) {
                                $selectedItems = $_GET['items'];
                                if (in_array(1, $items))
                                    echo "Inkluder inngående balanse,";

                                if (in_array(2, $items))
                                    echo "Inkluder buntnr,";

                                if (in_array(3, $items))
                                    echo "Valuta";

                                if (in_array(4, $items))
                                    echo "Rediger";
                            } else
                                echo 'Velg funksjoner';
                            ?>
                        </button>

                        <div id="checkboxes" class="dropdown-content">
                            <label>
                                <input type="checkbox" name="items[]" value="1"
                                    <?php if ($items)
                                        if (in_array(1, $items)) echo 'checked'; ?>>
                                Inkluder inngående balanse
                            </label>

                            <label>
                                <input type="checkbox" name="items[]" value="2"
                                    <?php if ($items)
                                        if (in_array(2, $items)) echo 'checked'; ?>>

                                Inkluder buntnr
                            </label>

                            <label>
                                <input type="checkbox" name="items[]" value="3"
                                    <?php if ($items)
                                        if (in_array(3, $items)) echo 'checked'; ?>>
                                Valuta
                            </label>
                            <label>
                                <input type="checkbox" name="items[]" value="3"
                                    <?php if ($items)
                                        if (in_array(4, $items)) echo 'checked'; ?>>
                                Rediger
                            </label>
                        </div>
                    </div>


                    &nbsp;Ant: <labek cloass="rr"><?php echo $antall ?></labek>&nbsp;


                    <label for="name">Antall pr side:</label>
                    <input type="text" class="rr" style="width: 50px;" value="<?php echo $count ?>" id="count" name="count" onchange="f_sort()">

                    <label for="bunt">Velg bunt:</label>
                    <select id="bunt1" class="rr" class="rr" name="bunt1" onchange="f_sort()">
                        <option>Alle</option>
                        <?php
                        // for ($i = 0; $i < count($bunter); $i++) {
                        foreach ($bunter as $bunt) {
                            if ($bunt1 == $bunt->Buntnr)
                                echo '<option value=' . $bunt->Buntnr  . ' selected>' . $bunt->Buntnr . '</option>';
                            else
                                echo '<option value=' . $bunt->Buntnr . '>' . $bunt->Buntnr . ' | ' . $bunt->dato . '|' . $bunt->cnt . '</option>';
                        }
                        ?>
                    </select>
                    <input type="checkbox" class="rr" name="datovalg" id="datovalg" value="datovalg" onclick="f_datovalg()" <?php if ($datovalg == "ja") echo "checked";
                                                                                                                            else echo "unchecked"; ?>> Velg dato
                    <label for="dato" hidden>Velg dato:</label>
                    <!-- <input type="date" name="dato" id="dato" value="<?php echo $regnskapsar . '-' . $model->periode($periode)["nr"] . '-01' ?>"  onchange="f_sort()"> -->
                    <input type="date" name="dato" class="rr" id="dato" value="<?php echo $ddef ?>" onchange="f_sort()" hidden>
                    </div><br>
                </td>
            </tr>
        </table>
        <!-- <div class="outer-wrappperr"> -->
            <div class="table-wrapper">
                <table class="content-table">

                    <thead>

                        <tr>
                            <th style="width: 30px;">Nr</th>
                            <th style="width: 50px;">Ref</th>
                            <th style="width: 20px;">Art</th>
                            <th style="width: 50px;">Bilag</th>
                            <th style="width: 200px;">Dato</th>
                            <th style="width: 20px;">Debet</th>
                            <th style="width: 20px;">Kredit</th>
                            <th style="width: 200px;">Beløp</th>
                            <th style=" text-align: left;padding-left: 10px;">Tekst</th>
                            <th style=" text-align: left;padding-left: 10px;">Kontoinfo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nr1 = 0;

                        foreach ($histliste as $hist) {
                            $year = date("Y", strtotime($hist->dato));
                            //      if ($year == $regnskapsar)
                            // if ($nr1++ < $count)
                            //     if (($hist->Bilag != 0) || (($hist->Bilag == 0) && ($saldovisning == "ja"))) 

                            {

                                $date1  = new DateTime($hist->dato);
                                $date = $date1->format('d.m.Y');
                        ?>
                                <tr>
                                    <td><?php echo $nr5++ ?></td>
                                    <td>
                                        <input type="text" class="inp" style="width: 80px;text-align:right;" value="<?php echo $hist->ref ?>"></input>
                                    </td>

                                    <td>
                                        <input style="width: 30px;" type="text" size="5" class="inp"
                                            value="<?php echo $hist->bilagsart ?>" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>bilagsart"></input>
                                    </td>
                                    <td>
                                        <input type="text" size="5" class="inp" value="<?php echo $hist->bilag ?>"></input>
                                    </td>
                                    <td>
                                        <input type="text" style="text-align: right;" size="8" class="inp" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>date" value="<?php echo $date  ?>"></input>
                                    </td>
                                    <td>
                                        <input type="text" size="8" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>debet" value="<?php echo $hist->debet ?>"></input>
                                    </td>
                                    <td>
                                        <input type="text" size="8" class="inp" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>kredit" value="<?php echo $hist->kredit ?>"></input>
                                    </td>
                                    <td>
                                        <input type="text" size="12" class="inp" style="text-align: right; padding-right: 10px;" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>belop"
                                            value="<?php echo number_format($hist->belop, 2, ',', '.'); ?>"></input>

                                    </td>
                                    <td>
                                        <input type="text" style=" text-align: left;  padding-left: 10px; width:150px" class="inp"
                                            value="<?php echo $hist->tekst ?>"></input>
                                    </td>
                                    <td>
                                        <input type="text" style=" text-align: left;  padding-left: 10px; width: 300px;" class="inp"
                                            value="<?php echo $hist->kontoinfo ?>"></input>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <!-- </div> -->
    </form>



    <?php


    function formatCurrency($amount, $currency = 'NOK', $locale = 'nb_NO')
    {
        $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($amount, $currency);
    }
    ?>

    <script>
        const histantall = <?php echo $antall; ?>;
        const histcount = <?php echo $count; ?>;
        const bnt = <?php echo $bnt; ?>;
        const maxbnt = <?php echo $maxbnt; ?>;








        function f_sortA() {
            console.log("f_sort");
            // const sort = document.getElementById('sort').value;
            // await $.ajax({
            //     type: "POST",
            //     url: "index.php?option=com_regn&task=hist.sort",
            //     data: ({
            //         sort: sort
            //     }),
            //     cache: false,
            //     success: function (tekst) {
            //         console.log('sort tekst: ' + tekst);
            //         //   location.reload();
            //     }
            // })
            // }

        }
    </script>