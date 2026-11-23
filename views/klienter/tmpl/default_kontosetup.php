<?php
echo 'kontosetup<br>';;
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\WebAsset\WebAssetManager;
use Joomla\CMS\Router\Route;


// $wa = JFactory::getApplication()
// 	->getDocument()
// 	->getWebAssetManager();
// $wa->useScript('jquery');
// $wa->registerAndUseStyle(
// 	'com_regn.style',
// 	'components/com_regn/css/klienter.css'
// );
// $wa->registerAndUseScript(
// 	'com_regn.script',
// 	'components/com_regn/js/klienter.js',
// 	[],
// 	['defer' => true]
// );
$wa = Factory::getApplication()
    //$wa = $this->document->getWebAssetManager()
    ->getDocument()
    ->getWebAssetManager();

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



global $model;
$model = $this->getModel('klienter');
$konti = $model->hent_kto('');
$rapportlinjer = $model->hent_rapportlinjer('');

$user = JFactory::getUser();
$username = $user->username;


?>
<form action="">
    <table>
        <tr>
            <th style="width: 20px;">Ktonr</th>
            <th>Navn</th>
           <th>Type</th>
            <th>Raplinje</th>
            <th>ResBal</th>
            <th>Saldo</th>
            <th>konfig</th>

        </tr>
        <tr>
            <?php
            foreach ($konti as $konto) {
                if (!$konto->resbal)
                    if ($konto->ktonr > 3000)
                        $konto->resbal = 'R';
                    else
                        $konto->resbal = 'B';

                echo '<tr><td><input type="text" name="" style="width: 60px; text-align: right"value="' . $konto->ktonr . '" id=""></td>'
                    . '<td><input type="text" name="" style="width: 200px;"value="' . $konto->navn . '" id=""></td>'
                   . '<td><input type="text" name="" style="width: 200px;"value="' . $konto->kontotype . '" id=""></td>';

                echo '<td><select style="width: 150px;text-align: right">';
                foreach ($rapportlinjer as $rapport) {

                    echo '<option value=' . $rapport->nr;
                    if ($rapport->nr == $konto->ktonr) echo 'selected';
                    echo '>' . $rapport->nr . ':' . $rapport->tekst . '</option>';
                }

                echo '</select></td>';

                echo    '<td><input type="text" name="" style="width: 30px;text-align: center" value="' . $konto->resbal . '" id=""></td>'
                    . '<td><input type="text" name="" style="width: 100px;text-align: right" value="' . $konto->saldo . '" id=""></td>'
                    . '<td><input type="text" name="" style="width: 200px;"value="' . $konto->konfig . '" id=""></td></tr>';
            }
            ?>

        </tr>
        </tr>
    </table>
</form>
<style>

    input, select, th{
        text-align: left;
       border-color: #e9c5c555;
        

    }
</style>