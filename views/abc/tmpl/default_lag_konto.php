



<select name="velg" id="">Velg oppdatering
    <option value="trans">Transaksjonsregister </option>
    <option value="hist">Historikk</option>

</select>
<?php
use Joomla\CMS\Factory;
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


$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;
$model = $this->getModel('abc');
$regnskapsar =   $model->ar(); // date("Y");
$poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');
$model->opprett_trans($poster);
$model->opprett_saldoliste($poster,$regnskapsar);
//$model->lag_kontoplan($poster);
$model->kopier_kto();
$model->lag_ny_kto($poster);
if ($user->authProvider[0]!="r")
    $user->authProvider=substr($user->authProvider,1);
$model->oppdater_user($user);

//går til budsjett
    echo $this->loadTemplate('budsjett');

    return;
?>