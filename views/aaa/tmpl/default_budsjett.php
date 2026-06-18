<?php
echo 'budsjett<br>';

use Joomla\CMS\Factory;
use Joomla\CMS\Router\Route;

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

$model = $this->getModel('abc');


$session = Factory::getSession();
$session->set('startpnt', '-1');

$user = Factory::getUser(); // henter fra joomla bruker tabellen
$name = $user->name;
$username = $user->username;

$model = $this->getModel('abc');
if ($name)
    echo '<h5>Klient: ' . $user->name . '<br></h5>';

$regnskapsar =   $model->ar();
//$kontoer = $model->kontoer("alle");
// $saldoliste = $model->saldo('alle', $regnskapsar, $kontoer);
$poster = $model->hent_poster('ktomal', 'Alle', 'Valgte');
$saldoliste = $model->opprett_saldoliste($poster, $regnskapsar);


echo '<form method="GET" action=""> <table>';
echo '<tr><th>Kto</th><th>Navn</th><th>Saldo</th>><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th>';
foreach ($saldoliste as $saldo) {
    if ($saldo->periode == 0)
        echo '</tr><tr><td>' . $saldo->kto . '</td>';
    else
        echo '<td>' . $saldo->belop . '</td>';
}

echo '</tr><tr><td>  <button type="submit" name="go">Oppdater</button></table></form>';
//	echo $this->loadTemplate('budsjett');

// echo $this->loadTemplate('kto');


// $app = \Joomla\CMS\Factory::getApplication();
// $app->setTemplate('kto');
?>
<!-- <script>

if (window.history.replaceState) {
    const cleanUrl = window.location.protocol + "//" + window.location.host + window.location.pathname;
    window.history.replaceState({path: cleanUrl}, '', cleanUrl);
}
</script> -->

<style>
    td{

        text-align: right;
    border-width: 1px;
    }
    .txt {

        text-align: right;
        border-width: 1px;
        width: 100px;

        th {
            text-align: center;

        }


    }
</style>