<h1>
    <?php echo $this->msg; ?>
</h1>

<?php
$user = JFactory::getUser();


$model = $this->getModel('budsjett');
$historikk = $model->getHistorikk(2022, 3);
$ar = 2022;
$periode = 3;
$csvfile = 'e:/a/Book1.csv';
$csvfilesaldo = 'e:/a/Book1.csv';
//$res = $model->export_csv_tHistorikk($ar, $periode, $csvfile);
$saldoliste = $model->export_csv_saldo($ar, $periode, $csvfilesaldo);

// foreach ($historikk as $h) {
//     echo $h->Dato . ' - ' . $h->Tekst . '<br>';
// }
?>

