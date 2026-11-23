<?php
echo 'budsjett<br>';

use Joomla\CMS\Factory;

$model = $this->getModel('klienter');
$regnskapsar =   $model->ar();
$kontoer = $model->kontoer("alle");
$saldoliste = $model->saldo('alle', $regnskapsar, $kontoer);

$bel = $model->kontomal(1000);
echo '<form action=""> <table>';
echo '<tr><th>Kto</th><th>Saldo</th>><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th><th>12</th>';
foreach ($saldoliste as $saldo) {
    if ($saldo->periode == 0)
        echo '</tr><tr><td>' . $saldo->kto . '</td><td>' . $saldo->belop . '</td>';
    else
        echo '<td>' . $saldo->belop . '</td>';
 

}

echo '</tr></table></form>';
