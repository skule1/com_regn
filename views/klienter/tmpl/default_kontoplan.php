<h3>
    Konto-oppsett
</h3>

<style>
    th {
        background-color: darkorchid;
    }

    input {
        background-color: transparent;
    }

    select {
        background-color: transparent;
        width: 150px;
    }

    .thread {
        background-color: cornflowerblue
    }
</style>

<?php

// $wa = JFactory::getApplication()
//     ->getDocument()
//     ->getWebAssetManager();
// $wa->useScript('jquery');
// $wa->registerAndUseStyle(
//     'com_regn.style',
//     'components/com_regn/css/klienter.css'
// );
// $wa->registerAndUseScript(
//     'com_regn.script',
//     'components/com_regn/js/klienter.js',
//     [],
//     ['defer' => true]
// );


use Joomla\CMS\Factory;

/** @var \Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = Factory::getApplication()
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

$model = $this->getModel('klienter');
$firma = $model->hent_firma();
$regnskapsar = $firma->regnskapsar;
$poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');
$startvariable = $model->startvariable($regnskapsar);
//$saldoer = $model->ny_saldo($regnskapsar, $poster, $startvariable);
$rapport = $model->resmal("resmal");
$kontotyper = $model->kontotyper($poster, '');
$rapmal = $model->resmal("Rapport1");
$datafelts = $model->datafelt("qo7sn_regn_ktomal");
// hente ny kontoplan
$konti = $model->lag_kontoplan($poster);

// foreach ($rapport as $raplinje)
//     echo '<option value="' . $raplinje->nr . '">' . $raplinje->tekst.': '.$raplinje->tekst.'<option>';
// echo '</select>';

// echo '<form><table><tr><td>
// <button>Firmainfo</button>';
echo '<button onclick="red_rapport()" >Rediger rapporter </button>';
echo '<button onclick="lag_konti()" >Lag kontoregister </button>';
// echo '</td></tr></table></form>';
?>
<table class="table table-striped table-bordered table-hover">
    <thead class="thread">
        <tr>
            <th class="thread">Konto</th>
            <th>Kontonavn</th>
            <th>Kontotype</th>
            <th>ResBal</th>
            <th>Rapport1</th>
            <th>Rapport2</th>
            <th>Rapport3</th>
            <th>Saldo</th>
        </tr>
    </thead>
    <tbody>

        <?php

        // foreach ($konti as $konto) 
            
            
            
            
            
            
            
            for($i=0; $i<count($konti); $i++) {
            $konto = $konti[$i];
            
            
            
            echo '<tr><td>' . $konto->ktonr . '</td>';
            // continue;
            echo '<td><input type="text" id=\'' . $konto->ktonr . 'navn\' onchange="velg_ktotype(' . $konto->ktonr . ')" value="' . $konto->navn . '"></td>';

            echo '<td><select class="th1" name="by" id=\'' . $konto->ktonr . 'type\' onchange="velg_ktotype(' . $konto->ktonr . ')">';
            foreach ($kontotyper as $kontotype) {
                $selected = ($kontotype == $konto->kontotype) ? ' selected' : '';
                echo '<option value="' . htmlspecialchars($kontotype) . '"' . $selected . '>'
                    . htmlspecialchars($kontotype)
                    . '</option>';
            }
            echo '<option value=&lt;Ny&gt;</option>';
            echo '</select></td>';

            echo '<td><select  class="th1" style="width:30px" id=\'' . $konto->ktonr . 'resbal\' >
              <option value="B">B</option>
              <option value="R">R</option>
              </select></td>';

            echo '<td><select name="by"  id=\'' . $konto->ktonr . 'rap1\' onchange="velg_ktotype(' . $konto->ktonr . ')">';
            echo '<option value="valg">&lt;Velg&gt;</option>';
            foreach ($rapmal as $rapllinje) {
                // $selected = ($kontotype == $konto->kontotype) ? ' selected' : '';
                echo '<option value="' . $rapllinje->nr  . '"';
                if ($rapllinje->nr == $konto->rapport1)
                    echo " selected ";
                echo '>' . $rapllinje->nr . ':' . $rapllinje->tekst . '</option>';
            }

            echo '<option value="&lt;Ny&gt">&lt;Ny&gt;</option>';
            echo '</select></td>';

            echo '<td><select name="by"  id=\'' . $konto->ktonr . 'rap2\' onchange="velg_ktotype(' . $konto->ktonr . ')">';
            echo '<option value="valg">&lt;Velg&gt;</option>';
            foreach ($rapmal as $rapllinje) {
                // $selected = ($kontotype == $konto->kontotype) ? ' selected' : '';
                echo '<option value="' . $rapllinje->nr  .  '"';
                if ($rapllinje->nr == $konto->rapport2)
                    echo " selected ";
                echo '>' . $rapllinje->nr . ':' . $rapllinje->tekst . '</option>';
            }

            echo '<option value="&lt;Ny&gt">&lt;Ny&gt;</option>';
            echo '</select></td>';

            echo '<td><select name="by"  id=\'' . $konto->ktonr . 'rap3\' onchange="velg_ktotype(' . $konto->ktonr . ')">';
            echo '<option value="valg">&lt;Velg&gt;</option>';
            foreach ($rapmal as $rapllinje) {
                // $selected = ($kontotype == $konto->kontotype) ? ' selected' : '';
                echo '<option value="' . $rapllinje->nr  . '"';
                if ($rapllinje->nr == $konto->rapport3)
                    echo " selected ";
                echo '>' . $rapllinje->nr . ':' . $rapllinje->tekst . '</option>';
            }

            echo '<option value="&lt;Ny&gt">&lt;Ny&gt;</option>';
            echo '</select></td>';

            // echo '<td><input type="text"  style="text-align:right;"     inputmode="decimal"   id="' . $konto->ktonr . 'saldo"  oninput="this.value = this.value.replace(/[^0-9,]/g, \'\').replace(/(,.*),/g, \'$1\')" onchange="velg_ktotype(' . $konto->ktonr . ')"   value="' .  number_format(floatval($konto->saldo), 2, ',', '.')  . '">';   
           echo '<td><input type="text"  style="text-align:right;"     inputmode="decimal"   id="' . $konto->ktonr . 'saldo"  oninput="this.value = this.value.replace(/[^0-9,]/g, \'\').replace(/(,.*),/g, \'$1\')" onchange="velg_ktotype(' . $konto->ktonr . ')"   value="' .  $konto->saldo . '">';   
        }
        echo '</table></form>';



        /*
?>
    <tr>
        <td><?php echo $konto->ktonr ?> </td>
        <td><?php echo $konto->navn ?></td>
        <td><?php echo $konto->kontotype ?> </td>
        <select>

        <td> <?php echo $konto->resbal ?></td>
        <td><select id="select" style="width:100px">

                <?php
                foreach ($rapport as $raplinje) {
                ? >
                    <option value="<?php echo $raplinje->nr ?>"><?php echo  $raplinje->nr . ': ' . $raplinje->tekst ?></option>
                <?php } ?>
            </select></td>
        <td><?php echo $konto->rapport2 ?> </td>
        <td><?php echo $konto->rapport3 ?> </td>
    </tr>
<?php
}
*/
        $firma->kontomal = "Valgt";
        $model->oppdater_firma($firma);





        ?>