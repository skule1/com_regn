<head>
    <style>
        body {
            background-color: lightblue;
        }


        .dropdown {
            position: relative;
            display: inline-block;
            width: 250px;
        }

        .dropdown-button {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            cursor: pointer;
            background: white;
            text-align: left;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background: white;
            min-width: 100%;
            border: 1px solid #ccc;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1;
        }

        .dropdown-content label {
            display: block;
            padding: 8px;
            cursor: pointer;
        }

        .dropdown-content label:hover {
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


    $wa = JFactory::getApplication()
        ->getDocument()
        ->getWebAssetManager();
    $wa->useScript('jquery');
    $wa->registerAndUseStyle(
        'com_regn.style',
        'components/com_regn/css/hist.css'
    );
    $wa->registerAndUseScript(
        'com_regn.script',
        'components/com_regn/js/hist.js',
        [],
        ['defer' => true]
    );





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



    $firma->konfig = json_encode($kon);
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
        $bnt = $_GET["bnt10"];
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



    ?>





    <form id="myForm" name="myForm" action="" method="GET" style="width:100%;">
        <table>
            <div class="rr">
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
                            //  if ($perioder[$nr]->Periodenavn != "Alle perioder")
                            if ($perioder[$nr]->Periodenavn == $periode)
                                echo '<option value=' . $perioder[$nr]->Periodenavn . ' selected>' . $perioder[$nr]->Periodenavn . '</option>';
                            else
                                echo '<option value=' . $perioder[$nr]->Periodenavn . '>' . $perioder[$nr]->Periodenavn . '</option>';
                            $nr++;
                        }
                    endwhile;
                    //   $avvik = "budsjett";
                    ?> </select>

                <label for="sort">Sortert etter:</label>
                <select id="sort" name="sort" id="sort" onchange="f_sort()" value="<?php echo $sort ?>">

                    <option value="dato" <?php if ($sort == "dato")
                                                echo 'selected'; ?>>Dato</option>
                    <option value="bilag" <?php if ($sort == "bilag")
                                                echo 'selected'; ?>>Bilag</option>
                    <option value="belop" <?php if ($sort == "belop")
                                                echo 'selected'; ?>>Beløp</option>

                </select>

                <label for="desc">Sortert etter:</label>
                <select id="desc" name="desc" id="desc" onchange="f_sort()" value="<?php echo $desc ?>">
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

                <div class="dropdown">
                    <button class="dropdown-button" onclick="toggleDropdown()">
                        Funksjoner:
                    </button>

                    <div class="dropdown-content" id="dropdownList">
                        <label><input type="checkbox" value="Apple"> Inkl saldo</label>
                        <label><input type="checkbox" value="Orange"> Prosjekt</label>
                        <label><input type="checkbox" value="Pear"> Avdeling</label>
                        <label><input type="checkbox" value="Grapes"> Konsern</label>
                    </div>
                </div>












                <label for="filter">Filter:</label>
                <input type="text" style=" border-width:1px; text-align: left;   background-color: rgb(241, 237, 231);" name="filter" id="filter" value="<?php echo $filter ?>" onchange="f_sort()">
                <br>
                <label class="rr" for="name">Antall:</label>
                <input class="rr" style="width: 50px;" value="<?php echo $count ?>" type="text" id="count" name="count" onchange="f_sort()">

                <button class="ttd" type="button" onclick="btn(1)" id="b1">|< </button>&nbsp;
                        <button class="ttd" type="button" onclick="btn(2)" id="b2">
                            << </button>&nbsp;
                                <button class="ttd" type="button" onclick="btn(3)" id="b3">>></button>&nbsp;
                                <button class="ttd" type="button" onclick="btn(4)" id="b4">>|</button>&nbsp;
                                &nbsp;Ant: <?php echo $antall ?>&nbsp;Bunt:
                                <input class="rr" type="text" name="bnt10" style=" width:40px;" id="bnt10" onchange="bntch()" value="<?php echo $bnt ?>" />
                                <?php if ($antall > 0 && $count > 0) { ?>
                                    <button class="ttd" type="button" onclick="btn(5)" id="b5">-</button>&nbsp;
                                    &nbsp;Bunter: <?php echo intdiv($antall, $count); ?>
                                    &nbsp;Rest:<?php echo $antall % $count;
                                            } ?>

                                    <label for="bunt">Velg bunt:</label>
                                    <select id="bunt1" name="bunt1" onchange="f_sort()">
                                        <option>Alle</option>
                                        <?php
                                        // for ($i = 0; $i < count($bunter); $i++) {
                                        foreach ($bunter as $bunt) {
                                            if ($bunt1 == $bunt->Buntnr)
                                                echo '<option value=' . $bunt->Buntnr  . ' selected>' . $bunt->Buntnr . '</option>';
                                            else
                                                echo '<option value=' . $bunt->Buntnr . '>' . $bunt->Buntnr . ' | ' . $bunt->Dato . '|' . $bunt->cnt . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <input type="checkbox" name="datovalg" id="datovalg" value="datovalg" onclick="f_datovalg()" <?php if ($datovalg == "ja") echo "checked";
                                                                                                                                    else echo "unchecked"; ?>> Velg dato
                                    <label for="dato" hidden>Velg dato:</label>
                                    <!-- <input type="date" name="dato" id="dato" value="<?php echo $regnskapsar . '-' . $model->periode($periode)["nr"] . '-01' ?>"  onchange="f_sort()"> -->
                                    <input type="date" name="dato" id="dato" value="<?php echo $ddef ?>" onchange="f_sort()" hidden>
            </div><br>
        </table>
        <table>



            <tr>
                <th style="width: 10px;">Nr</th>
                <th style="width: 20px;">Ref</th>
                <th style="width: 20px;">Art</th>
                <th style="width: 20px;">Bilag</th>
                <th style="width: 20px;">Dato</th>
                <th style="width: 20px;">Debet</th>
                <th style="width: 20px;">Kredit</th>
                <th style="width: 20px;">Beløp</th>
                <th style=" text-align: left;padding-left: 10px;">Tekst</th>
                <th style=" text-align: left;padding-left: 10px;">Kontoinfo</th>
            </tr>

            <?php
            $nr1 = 0;
            foreach ($histliste as $hist) {
                $year = date("Y", strtotime($hist->Dato));
                //      if ($year == $regnskapsar)
                if ($nr1++ < $count)
                    if (($hist->Bilag != 0) || (($hist->Bilag == 0) && ($saldovisning == "ja"))) {

                        $date1  = new DateTime($hist->Dato);
                        $date = $date1->format('d.m.Y');
            ?>
                    <tr>
                        <td><?php echo $nr5++ ?></td>
                        <td>
                            <input type="text" size="3" value="<?php echo $hist->ref ?>"></input>
                        </td>

                        <td>
                            <input style="width: 30px;" type="text" size="5"
                                value="<?php echo $hist->bilagsart ?>" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>bilagsart"></input>
                        </td>
                        <td>
                            <input type="text" size="5" style="border-width: 0px;" value="<?php echo $hist->Bilag ?>"></input>
                        </td>
                        <td>
                            <input type="text" size="10" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>date" value="<?php echo $hist->Dato ?>"></input>
                        </td>
                        <td>
                            <input type="text" size="8" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>debet" value="<?php echo $hist->debet ?>"></input>
                        </td>
                        <td>
                            <input type="text" size="8" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>kredit" value="<?php echo $hist->kredit ?>"></input>
                        </td>
                        <td>
                            <input type="text" size="12" onchange="changepost(<?php echo $hist->ref ?>)" id="<?php echo $hist->ref ?>belop"
                                value="<?php echo number_format($hist->belop, 2, ',', '.'); ?>"></input>

                        </td>
                        <td>
                            <input type="text" style=" text-align: left;  padding-left: 10px; width:250px"
                                value="<?php echo $hist->Tekst ?>"></input>
                        </td>
                        <td>
                            <input type="text" style=" text-align: left;  padding-left: 10px; width:250px"
                                value="<?php echo $hist->kontoinfo ?>"></input>
                        </td>
                    </tr>
            <?php
                    }
            }
            ?>
        </table>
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


        function toggleDropdown() {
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
    </script>