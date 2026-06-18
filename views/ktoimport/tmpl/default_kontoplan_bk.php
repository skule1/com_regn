<?php
//echo 'firma';
$wa = Factory::getApplication()
    ->getDocument()
    ->getWebAssetManager();
$wa->useScript('jquery');
$wa->registerAndUseStyle(
    'com_regn.style',
    'components/com_regn/css/ktoimport.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/ktoimport.js',
    [],
    ['defer' => true]
);



if (isset($_GET['hent'])) {
    echo 'hent<br>';
}

if (isset($_GET['go'])) {
    echo $this->loadTemplate('firma');
}

if (isset($_GET['kontoplan'])) {
    echo $this->loadTemplate('kontoplan');
}
$klasse = "Alle";
if (isset($_GET["klasse"]))
    $klasse = $_GET["klasse"];

$funksjon = "Alle";
if (isset($_GET["funksjon"]))
    $funksjon = $_GET["funksjon"];



$model = $this->getModel('ktoimport');
//$filnavn=$model->hent_filnavn();
// $lines = file("data2.csv");  // henter hele csv-filen som en array
// $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
$klasse='kontoplan';
$poster = $model->hent_poster('ktomal', $klasse);
$fields = implode(';', array_keys(get_object_vars($poster[0])));
// $firstItem = array_shift($lines);
// $forstitem = trim($firstItem);
$words = explode(";", $fields);
