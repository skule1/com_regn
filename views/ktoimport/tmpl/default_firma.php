<?php
echo 'firma<br>';
$model = $this->getModel('ktoimport');
$filnavn = $model->hent_filnavn();
$r = 0;
//echo 'filnavn: ' . $filnavn;
if ($filnavn){
    $lines = file($filnavn);
    //$filnavn=$model->hent_filnavn();
// $lines = file("data2.csv");  // henter hele csv-filen som en array
// $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
    $tt=4;
}
