<!-- <html lang="nb"> -->
<!DOCTYPE html>
<html lang="nb">

<head>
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
    'components/com_regn/css/abc.css'
);
$wa->registerAndUseScript(
    'com_regn.script',
    'components/com_regn/js/abc.js',
    [],
    ['defer' => true]
);

// if (isset($_POST["upload"])) {
//     //  echo $_POST["konto"] . '<br>';
//     $filnavn = $_POST["csv_file"];
// }
if (isset($_POST["csv_file"])) {

    $filnavn = $_POST["csv_file"];
}

//echo 'firma';
//$filnavn = $_POST["csv_file"];
$model = $this->getModel('abc');
// if (!$filnavn)
    $filnavn = $model->hent_filnavn();
if (str_contains($filnavn, "html")) {
    echo $filnavn;
    return;
} else {
  //  $filnavn = $model->hent_filnavn();
    if ($filnavn[0] != ".")
        $filnavn = './components/com_regn/uploads/' . $filnavn;
    $lines = file($filnavn);
    if ($lines)
        $poster = $model->opprett_impkto($lines, 'ktomal');
    echo $this->loadTemplate('kontoplan');
}
?>