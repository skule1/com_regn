<!-- <?php
        echo phpinfo();
        ?> -->



<h1>
    <?php echo $this->msg; ?>
</h1>
<?php

use Joomla\CMS\Factory;

$wa = Factory::getApplication()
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
<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">
    function f_valg_ar() {
        let ar = document.getElementById("id_valg_ar").value;
        console.log("f_valg_ar", ar);
        //  window.location.reload(true);
        document.getElementById("myForm").submit();
    }

    function f_valg_periode() {
        let periode = document.getElementById("id_periode").value;
        console.log("f_valg_periode ", periode);
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=hist.periode",
            data: ({
                periode: periode
            }),
            cache: false,
            success: function(tekst) {
                //                  console.log('updatefield tekst: ' + tekst);
                //   location.reload();
            }
        })
        document.getElementById("myForm").submit();
    }

    function saldovisning() {
        console.log("saldovisning ");
        let saldovisning = document.getElementById("saldov").checked ? "ja" : "nei";
        console.log("saldovisning ", saldovisning);

        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=hist.saldovisning",
            data: ({
                saldovisning: saldovisning
            }),
            cache: false,
            success: function(tekst) {
                console.log('updatefield tekst: ' + tekst);
                //   location.reload();
            }
        })
        document.getElementById("myForm").submit();
    }

    function endre_arA() {
        let ar = document.getElementById("id_valg_ar").value;
        console.log("f_valg_periode ", ar);
        jQuery.ajax({
            type: "POST",
            url: "index.php?option=com_regn&task=hist.ar",
            data: ({
                ar: ar
            }),
            cache: false,
            success: function(tekst) {
                //                  console.log('updatefield tekst: ' + tekst);
                //   location.reload();
            }
        })
        document.getElementById("myForm").submit();
    }
</script>

<?php
$model = $this->getModel('hist');
$desc = "desc";
$sort = "Bilag";

$regnskapsarliste = $model->regnskapsarliste();
$perioder = $model->perioder(0);
$firma = $model->firma();
$konf = $firma->konfig;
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


$regnskapsar = $firma->regnskapsar;
$count = 20;
$periode = $firma->periode;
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

    $sort = $_GET["sort"];
    $desc = $_GET["desc"];
    $count = $_GET["count"];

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
}




$histliste = $model->hist($regnskapsar, $periode, $sort, $desc, $count);

?>
<form action="" method="GET">
    <table>
        <tr>
            <td>
                <!-- <td><input type="submit" id="csvfil" name="csvfil" value="CSV-eksport"></td> -->
                <?php if (($periode == "Januar") || ($periode == "Alle")) { ?>
                    <input type="checkbox" id="saldov" onchange="saldovisning()" <?php if ($saldovisning == "ja") echo 'checked'; ?> />Inkluder saldo</input>
                <?php } else { ?>
                    <input type="label" style=" border: none;"></input>
                <?php } ?>
        </tr>
    </table>
</form>
<form id="myForm" name="myForm" action="" method="GET" style="width:1200px;">
    <table>
        Regnskapsår:


        <select id="id_valg_ar" Name="valg_ar" onchange="endre_ar()">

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


        <
            Periode: <select id="id_periode" Name="periodenavn" Size="Number_of_options" onchange="f_valg_periode()">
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
            <select id="sort" name="sort" onchange="f_valg_ar()" value="<?php echo $sort ?>">

                <option value="dato" <?php if ($sort == "dato")
                                            echo 'selected'; ?>>Dato</option>
                <option value="bilag" <?php if ($sort == "bilag")
                                            echo 'selected'; ?>>Bilag</option>
                <option value="belop" <?php if ($sort == "belop")
                                            echo 'selected'; ?>>Beløp</option>

            </select>

            <label for="desc">Sortert etter:</label>
            <select id="desc" name="desc" onchange="f_valg_ar()" value="<?php echo $desc ?>">
                <option value="incr" <?php if ($desc == "incr")
                                            echo 'selected'; ?>>Økende</option>
                <option value="desc" <?php if ($desc == "desc")
                                            echo 'selected'; ?>>Minkende</option>
            </select>

            <label for="name">Antall:</label>
            <input style="width: 50px;" value="<?php echo $count ?>" type="text" id="count" name="count"
                onchange="f_valg_ar()">
            <button type="button">|<< </button> <button type="button">
                        << </button><button type="button">>></button><button type="button">>|</button>

                            <tr>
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
                            ?>
                                    <tr>
                                        <td>
                                            <input type="text" size="3" value="<?php echo $hist->ref ?>"></input>
                                        </td>

                                        <td>
                                            <input style="width: 30px;" type="text" size="5"
                                                value="<?php echo $hist->Bilagsart ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" size="5" value="<?php echo $hist->Bilag ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" size="10" value="<?php echo $hist->Dato ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" size="8  " value="<?php echo $hist->debet ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" size="8" value="<?php echo $hist->kredit ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" size="12"
                                                value="<?php echo number_format($hist->belop, 2, ',', '.'); ?>"></input>

                                        </td>
                                        <td>
                                            <input type="text" style=" text-align: left;  padding-left: 10px; width:300px"
                                                value="<?php echo $hist->Tekst ?>"></input>
                                        </td>
                                        <td>
                                            <input type="text" style=" text-align: left;  padding-left: 10px; width:300px"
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