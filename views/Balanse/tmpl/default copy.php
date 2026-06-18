<!-- <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">

</head> -->

<!-- <style>
    table, th, td {
        border: 1px solid black;
        border-collapse: collapse;
    }

    th, td {
        padding: 5px;
        text-align: left;
    }
</style>     -->
<h1>
    <?php echo $this->msg; ?>
</h1>

<?php
include 'style.css';
$user = JFactory::getUser();
$name = $user->name;
if ($name)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';
//include 'style.css';
$model = $this->getModel('balanse');
$firma = $model->firma();
$kontoer = $model->hentkto();
$mode = 0;

if (isset($_GET['arstall'])) {
    $regnskapsar = $_GET['arstall'];
    $periodenavn = $_GET['periodenavn'];
    // $avvik = $_GET['avvik'];
    // $db = Factory::getDbo();
    // $query = $db->getQuery(true);
    // $query = 'update #__regn_firma set periode="' . $periode . '", regnskapsar="' . $regnskapsar . '", res_sortering="' . $avvik . '";';
    // $db->setQuery((string) $query);
    // $message = $db->execute();
} else {
    $regnskapsar = $firma["regnskapsar"];
    //  $avvik = $firma->res_sortering;
    $periodenavn = $firma["periode"];
}

$periodenr = $model->periodenr($periodenavn);
$regnskapsarliste = $model->regnskapsarliste();
$perioder = $model->perioder($mode);
$saldoliste = $model->saldoliste($mode, $firma["regnskapsar"], $periodenr);
$akkbelop = $model->akkbelop($firma["regnskapsar"], $periodenr);



$r = 3;

//echo 'regnskapsår: ' . $regnskapsar . ' periode: ' . $periodenavn . ' nr: ' . $periodenr . '<br>';


//   foreach ($saldoliste as $linje)
//                     if ($linje->periode == $periodenr and $linje->ar == $regnskapsar) {
//                         echo $linje->kto . ' ' . $linje->navn.'  '. $linje->belop.'<br>';
//                     }



//  echo '<pre>'; print_r($saldoliste); echo '</pre>';
// $transer=$model->hent_transer(1920);
?>

<form id="myForm" method="get" action="<?php echo $_SERVER['PHP_SELF']; ?>">


    Regnskapsår:
    <!--select name="valgt_ar"-->
    <select id="id_valg_ar" Name="arstall" Size="Number_of_options" onchange="f_valg_ar()"
        value="<?php echo $arstall ?>" <?php
           $nr = 0;
           while ($nr < count($regnskapsarliste)): {
                   //echo $mes[$nr++].'<br>';
                   if ($regnskapsarliste[$nr]->regnskapsar == $regnskapsar)
                       echo '<option value=' . $regnskapsarliste[$nr]->regnskapsar . ' selected>' . $regnskapsarliste[$nr++]->regnskapsar . '</option>';
                   else
                       echo '<option value=' . $regnskapsarliste[$nr]->regnskapsar . '>' . $regnskapsarliste[$nr++]->regnskapsar . '</option>';
               }
           endwhile;
           //   $avvik = "budsjett";
           ?> </select>

        Periode: <select style="height: 30px; text-align: center;" id="id_valg_periode" Name="periodenavn"
            Size="Number_of_options" onchange="f_valg_periode()">
            <?php

            $nr = 0;
            while ($nr < count($perioder)): {
                    //echo $mes[$nr++].'<br>';
                    if ($perioder[$nr]->Periodenavn != "Alle perioder")
                        if ($perioder[$nr]->Periodenavn == $periodenavn)
                            echo '<option value=' . $perioder[$nr]->Periodenavn . ' selected>' . $perioder[$nr]->Periodenavn . '</option>';
                        else
                            echo '<option value=' . $perioder[$nr]->Periodenavn . '>' . $perioder[$nr]->Periodenavn . '</option>';
                    $nr++;
                }
            endwhile;
            //   $avvik = "budsjett";
            ?> </select>

        Avvik fra: <select id="id_avvik" style="height: 30px; text-align: center;" Name="avvik" Size="Number_of_options"
            onchange="f_valg()"></select>

        <table>

            <tr>
                <th>Konto</th>
                <th style="text-align: left;">Tekst</th>
                <th>Inng saldo</th>
                <th>Bev</th>
                <th>Saldo per</th>
                <th>Saldo akk</th>
                <th>budsj</th>
                <th>avvik </th>
                <th>% avvik</th>
            </tr><br><br>
            <?
            $forj = "";
            foreach ($akkbelop as $linje) {
                // if (($linje->periode == $periodenr)) // or (($linje->periode == 0) and ($linje->hittil > 0)))
                //     echo $linje->kto . '  |  ', $linje->Navn . '  |  ', $linje->saldo . '  |  ', $linje->belop . '  |  ', $linje->hittil . '  |<br>';

                /*

                                //           if ($forj != $linje->kto and ($linje->hittil != 0)) {
                                //            if ($linje->periode == $periodenr || $linje->hittil > 0) {
                                if ($linje->hittil != 0) {
                                    //   echo $linje->kto.' | '.$linje->Navn.' | '.$linje->saldo.' | '.$linje->belop.' | '.$linje->hittil.' <br> ';

                                    /*
                                                        echo '<tr>'
                                                            ?>
                                                        <td style="width: 50px;"><?  echo $linje->kto ?></td>
                                                        <td style="width: 250px;text-align:left"><?php echo $linje->Navn ?></td>
                                                        </td><?php
                                                        $forj = $linje->kto;
                                    /*

                                                        if ($linje->periode == 0) {
                                                            ?>
                                                            <td style=""><?php echo number_format($linje->belop, 0, ',', thousands_separator: '.') ?>
                                                           <td style="text-align:right"><?php echo number_format($linje->hittil, 0, ',', '.'); ?></td> 

                                                        </td>
                                                            <?php
                                                        } else {
                                                            echo '<td></td>';
                                                        }
                                                        * /
                                                    }

                                                    if ($linje->periode == $periodenr) {
                                                        ?>
                                                  * /
                                    if ($linje->periode == $periodenr) { ?>
                                        <tr>
                                            <td style="width: 50px;"><?php echo $linje->kto ?></td>
                                            <td style="width: 250px;text-align:left"><?php echo $linje->Navn ?></td>
                                            <?php if ($linje->saldo)
                                                echo '<td style="text-align:right">' . number_format($linje->saldo, 0, ',', '.') . '</td>';
                                            else
                                                echo '<td></td>';

                                            echo '<td style="text-align:right">' . number_format($linje->belop, 0, ',', '.') . '</td>'; ?>
                                            <td style="text-align:right"><?php echo number_format($linje->hittil, 0, ',', '.'); ?></td>
                                        </tr> <?php }
                                    /*
                                } 

                                if ($forj != $linje->kto) {
                                    echo '</tr>';
                                    //        $forj = $linje->kto;

                                }
                */
            }
            ?>

        </table>
</form>



<script src="http://code.jquery.com/jquery-3.1.1.min.js"></script>
<script type="text/javascript">


    function f_valg_ar() {
        console.log("f_valg_ar");
        const avvik = document.getElementById("id_valg_ar").value;
        console.log("f_valg_ar :" + avvik);
        // document.forms["myForm"].submit();
        document.getElementById('myForm').submit();
        // location.reload();
        // alert("reload");
    }

    function f_valg_periode() {
        console.log("f_valg_periode");
        const avvik = document.getElementById("id_valg_periode").value;
        console.log("f_valg_periode :" + avvik);
        // document.forms["myForm"].submit();
        document.getElementById('myForm').submit();
        //          location.reload();
        //  alert("reload");
    }

</script>