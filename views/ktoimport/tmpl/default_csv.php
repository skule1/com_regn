<!-- <html lang="nb"> -->
    <!DOCTYPE html>
<html lang="nb"> <head>
    <meta charset="UTF-8">
    <title>Min Registrering</title>
</head>
<?php
echo 'csv<br>';

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;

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


//echo 'firma';
$model = $this->getModel('ktoimport');
$filnavn = $model->hent_filnavn();
$r = 0;
//echo 'filnavn: ' . $filnavn;
if ($filnavn) {
    $lines = file($filnavn);
    $lines = file(filename: $filnavn);
    $poster = $model->opprett_impkto($lines, 'ktomal');
    //$filnavn=$model->hent_filnavn();
    // $lines = file("data2.csv");  // henter hele csv-filen som en array
    // $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti
    $tt = 4;
    if ($filnavn) {
        $filnavn = './components/com_regn/uploads/' . $filnavn;

        $lines = file($filnavn);
        $lines = file(filename: $filnavn);
        if ($lines)
            $poster = $model->opprett_impkto($lines, 'ktomal');
?>
        <script>
            document.getElementById('myForm').submit();
        </script>
<?PHP
        //   echo $this->loadTemplate('default');
        //$filnavn=$model->hent_filnavn();
        // $lines = file("data2.csv");  // henter hele csv-filen som en array
        // $model->opprett_impkto($lines, 'ktomal'); // oppretter tabell for importerte konti

    }
}
