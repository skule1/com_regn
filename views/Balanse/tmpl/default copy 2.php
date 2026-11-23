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
    $firma->regnskapsar = $regnskapsar;
    $firma->periode = $periodenavn;
    $model->oppdater_firma($firma);
    // $avvik = $_GET['avvik'];
    // $db = Factory::getDbo();
    // $query = $db->getQuery(true);
    // $query = 'update #__regn_firma set periode="' . $periode . '", regnskapsar="' . $regnskapsar . '", res_sortering="' . $avvik . '";';
    // $db->setQuery((string) $query);
    // $message = $db->execute();
} else {
    $regnskapsar = $firma->regnskapsar;
    //  $avvik = $firma->res_sortering;
    $periodenavn = $firma->periode;
}

$periodenr = $model->periodenr($periodenavn);
$regnskapsarliste = $model->regnskapsarliste();
$perioder = $model->perioder(3, 0);
//$periodenavn = $firma->periode;
//$periodenr = $model->perioder[2][$periodenavn];
$saldoliste = $model->saldoliste(0, $firma->regnskapsar, $periodenr);
$akkbelop = $model->akkbelop($firma->regnskapsar, $periodenr);

foreach ($saldoliste as $saldo)
    //echo $saldo["ar"]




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

    <select id="id_valg_ar" Name="arstall" Size="Number_of_options" onchange="f_valg_ar()"
        value="<?php echo $arstall ?>">
        <?php
        $nr = 0;
        foreach ($regnskapsarliste as $regnskapsar1) {

            // echo $regnskapsar1 . '<br>';
            if ($regnskapsar1 == $regnskapsar)
                echo '<option value=' . $regnskapsar1 . ' selected>' . $regnskapsar1 . '</option>';
            else
                echo '<option value=' . $regnskapsar1 . '>' . $regnskapsar1 . '</option>';
        }
        ?>
    </select>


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

    Avvik fra: <select id="id_avvik" style="height: 30px; text-align: center;" name="avvik" Size="Number_of_options"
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
        <?php
        $t = count($akkbelop);

        // oppdaterer andre kto-poster med saldo og fjerner ren saldopost
        // for ($i = 0; $i < count($akkbelop); $i++) {
        //     if ($akkbelop[$i]->periode == 0) {
        //         $akkbelop[$i]->saldo = $akkbelop[$i]->belop;
        //         $akkbelop[$i]->hittil = $akkbelop[$i]->belop;
        //         $akkbelop[$i]->belop = 0;
        //     }
        // }
        for ($i = 0; $i < count($akkbelop); $i++) {
            $linje = $akkbelop[$i];
            if (($linje->periode == 0) and ($linje->saldo > 0)) {
                $k = 0;
                foreach ($akkbelop as $linje1)
                    if (($linje1->kto == $linje->kto)) {
                        $linje1->saldo = $linje->saldo;
                        $k++;
                    }
                if ($k > 1) {
                    unset($akkbelop[$i]);
                    //      $i--;
                }
            }
        }

        foreach ($akkbelop as $linje) {
            if ($linje->hittil == null)
                $linje->hittil = 0;
            if ($linje->saldo == null)
                $linje->saldo = 0;
            if (($linje->belop != 0) and ($linje->hittil == 0))
                $linje->hittil = $linje->belop;
            $t = 0;
            foreach ($akkbelop as $ln)
                if ($ln->kto == $linje->kto)
                    $t++;
            if (
                (($t == $linje->periode) and ($t <= $periodenr) and ($t > 1))
                or (($t > 1) and ($linje->periode == $periodenr))
                or (($t == 1)) and ($linje->periode <= $periodenr)
                or (($t == 1) and (($linje->hittil != 0) and ($linje->periode <= $periodenr)))
                //       or (($t == 1) and (($linje->hittil != 0) or ($linje->belop!=0)) and ($linje->periode == $periodenr ))
                //        or (($t == 1) and (($linje->hittil != 0) or ($linje->saldo==0)))// and ($linje->periode == $periodenr ))
            ) {
                if ($linje->periode != $periodenr)
                    $linje->belop = 0;
                if ($linje->belop == 0)
                    $linje->belop = null;
        ?>
                <tr>
                    <td style="width: 50px;"><?php echo $linje->kto ?></td>
                    <td style="width: 250px;text-align:left"><?php echo $linje->Navn ?></td>
                    <td style=""><?php echo number_format($linje->saldo, 0, ',', thousands_separator: '.') ?></td>
                    <td style=""><?php echo number_format($linje->belop, 0, ',', thousands_separator: '.') ?></td>
                    <td style="text-align:right"><?php echo number_format($linje->hittil, 0, ',', '.'); ?></td>
                    <td><?php echo $linje->periode; ?></td>
                    </tr?><?php
                        }
                    }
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
*/
                            ?>

    </table>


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