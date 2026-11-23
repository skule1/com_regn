
<?php
echo 'budsjett<br>';

use Joomla\CMS\Factory;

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
$regnskapsar =   $model->ar();
$kontoer = $model->kontoer("alle");
$saldoliste = $model->saldo('alle', $regnskapsar, $kontoer);

$bel = $model->kontomal(1000);
echo '<form method="GET" action=""> <table>';
echo '<tr><th>Kto</th><th>Saldo</th>><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th>';
foreach ($saldoliste as $saldo) {
    if ($saldo->periode == 0)
        echo '</tr><tr><td>' . $saldo->kto . '</td><td><input class="txt" type="text" name="" id="" value="' . $saldo->belop . '"></td>';
    else
        echo '<td><input type="text" name="" id="" class="txt" value="' . $saldo->belop . '"></td>';
 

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

.txt {

    text-align: right;
    border-width: 1px;
    width:100px;

th{
    text-align:center;

}


}

</style>